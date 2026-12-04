<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\DB;

require dirname(__DIR__) . '/vendor/autoload.php';

$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

$apply = in_array('--apply', $argv, true);
$unknownOptions = array_values(array_filter(array_slice($argv, 1), static fn (string $arg): bool => $arg !== '--apply'));
if ($unknownOptions !== []) {
    fwrite(STDERR, "Option inconnue. Utilise --apply pour lancer l’import après le précontrôle.\n");
    exit(2);
}

function quotedIdentifier(string $name): string
{
    return '"' . str_replace('"', '""', $name) . '"';
}

function tableNames(PDO $pdo): array
{
    $rows = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' AND table_type = 'BASE TABLE' ORDER BY table_name")
        ->fetchAll(PDO::FETCH_COLUMN);

    return array_fill_keys($rows, true);
}

function columns(PDO $pdo, string $table): array
{
    $statement = $pdo->prepare("SELECT column_name, data_type, is_nullable, column_default, is_identity, identity_generation, is_generated, ordinal_position FROM information_schema.columns WHERE table_schema = 'public' AND table_name = :table ORDER BY ordinal_position");
    $statement->execute(['table' => $table]);

    $columns = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $column) {
        $columns[$column['column_name']] = $column;
    }

    return $columns;
}

function normalizeTargetValue(mixed $value, array $column, string $table, string $columnName): mixed
{
    if ($value === null || ($column['data_type'] ?? null) !== 'boolean') {
        return $value;
    }

    if (is_bool($value)) {
        // PDO_PGSQL can serialize a PHP false in execute([...]) as an empty
        // string; explicit PostgreSQL literals avoid binding "" to boolean.
        return $value ? 'true' : 'false';
    }

    $normalized = strtolower(trim((string) $value));
    if (in_array($normalized, ['1', 't', 'true', 'yes', 'y', 'on'], true)) {
        return 'true';
    }
    if (in_array($normalized, ['0', 'f', 'false', 'no', 'n', 'off', ''], true)) {
        // Legacy forms sometimes stored an unchecked boolean as an empty string.
        return 'false';
    }

    throw new RuntimeException("Valeur booléenne invalide dans {$table}.{$columnName}; l’import a été annulé.");
}

function countRows(PDO $pdo, string $table): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM ' . quotedIdentifier($table))->fetchColumn();
}

function hiddenInput(string $prompt): string
{
    fwrite(STDERR, $prompt);
    $terminalState = function_exists('shell_exec') ? @shell_exec('stty -g 2>/dev/null') : null;
    if (is_string($terminalState) && trim($terminalState) !== '') {
        @shell_exec('stty -echo 2>/dev/null');
    }

    $value = trim((string) fgets(STDIN));

    if (is_string($terminalState) && trim($terminalState) !== '') {
        @shell_exec('stty ' . escapeshellarg(trim($terminalState)) . ' 2>/dev/null');
    }
    fwrite(STDERR, "\n");

    return $value;
}

function formatForMedia(array $row, array $mediaTypes): string
{
    $path = parse_url((string) ($row['chemin'] ?? ''), PHP_URL_PATH) ?: (string) ($row['chemin'] ?? '');
    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if ($extension !== '') {
        return $extension;
    }

    $type = mb_strtolower((string) ($mediaTypes[(string) ($row['id_type_media'] ?? '')] ?? ''));

    return match ($type) {
        'image', 'photo', 'photographie' => 'image',
        'vidéo', 'video' => 'video',
        'audio', 'son' => 'audio',
        'pdf', 'document' => 'pdf',
        default => 'file',
    };
}

function languageKey(array $row): string
{
    $code = strtoupper(trim((string) ($row['code_langue'] ?? '')));
    if ($code !== '') {
        return 'code:' . $code;
    }

    return 'name:' . mb_strtolower(trim((string) ($row['nom_langue'] ?? '')));
}

try {
    $sourceConnection = DB::connection();
    if ($sourceConnection->getDriverName() !== 'pgsql') {
        throw new RuntimeException('La base source configurée dans .env n’est pas PostgreSQL.');
    }
    $source = $sourceConnection->getPdo();
    $sourceTables = tableNames($source);

    $uri = hiddenInput('URL directe Neon (saisie masquée) : ');
    $parts = parse_url($uri);
    if (!is_array($parts) || !in_array($parts['scheme'] ?? '', ['postgres', 'postgresql'], true)) {
        throw new RuntimeException('URL PostgreSQL invalide.');
    }
    $host = (string) ($parts['host'] ?? '');
    if (!str_ends_with($host, '.neon.tech') || str_contains($host, '-pooler')) {
        throw new RuntimeException('Utilise l’URL directe Neon (hôte .neon.tech sans -pooler).');
    }
    parse_str((string) ($parts['query'] ?? ''), $query);
    if (($query['sslmode'] ?? null) !== 'require') {
        throw new RuntimeException('L’URL Neon doit contenir sslmode=require.');
    }

    $dsn = 'pgsql:host=' . $host
        . ';port=' . (int) ($parts['port'] ?? 5432)
        . ';dbname=' . rawurldecode(ltrim((string) ($parts['path'] ?? ''), '/'))
        . ';sslmode=require';
    $target = new PDO($dsn, rawurldecode((string) ($parts['user'] ?? '')), rawurldecode((string) ($parts['pass'] ?? '')), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    $targetTables = tableNames($target);
    $languageIdMap = [];
    $targetLanguagesByKey = [];
    if (isset($sourceTables['langues'], $targetTables['langues'])) {
        foreach ($target->query('SELECT id_langue, code_langue, nom_langue FROM "langues"')->fetchAll(PDO::FETCH_ASSOC) as $language) {
            $key = languageKey($language);
            if (isset($targetLanguagesByKey[$key])) {
                throw new RuntimeException('Neon contient plusieurs langues avec le même code ou nom : ' . $key . '.');
            }
            $targetLanguagesByKey[$key] = $language;
        }
        $sourceLanguageKeys = [];
        foreach ($source->query('SELECT id_langue, code_langue, nom_langue FROM "langues"')->fetchAll(PDO::FETCH_ASSOC) as $language) {
            $key = languageKey($language);
            if (isset($sourceLanguageKeys[$key])) {
                throw new RuntimeException('La base locale contient plusieurs langues avec le même code ou nom : ' . $key . '.');
            }
            $sourceLanguageKeys[$key] = true;
            if (isset($targetLanguagesByKey[$key])) {
                $languageIdMap[(string) $language['id_langue']] = (string) $targetLanguagesByKey[$key]['id_langue'];
            }
        }
    }
    $ignoredTables = array_fill_keys([
        'migrations', 'sessions', 'cache', 'cache_locks', 'jobs', 'job_batches',
        'failed_jobs', 'email_verification_codes', 'password_reset_tokens',
    ], true);
    $knownLegacyTables = array_fill_keys(['type_medias', 'contenu_medias'], true);

    $plans = [];
    $sourceOnlyWithData = [];
    $emptyTargetProblems = [];
    $requiredColumnProblems = [];
    $sourceCounts = [];

    foreach (array_keys($sourceTables) as $table) {
        if (isset($ignoredTables[$table])) {
            continue;
        }

        $sourceCounts[$table] = countRows($source, $table);
        if (!isset($targetTables[$table])) {
            if ($sourceCounts[$table] > 0 && !isset($knownLegacyTables[$table])) {
                $sourceOnlyWithData[$table] = $sourceCounts[$table];
            }
            continue;
        }

        if (isset($ignoredTables[$table])) {
            continue;
        }

        $targetCount = countRows($target, $table);
        if ($targetCount > 0 && $table !== 'langues') {
            $emptyTargetProblems[$table] = $targetCount;
        }

        $sourceColumns = columns($source, $table);
        $targetColumns = columns($target, $table);
        $commonColumns = [];
        foreach ($sourceColumns as $name => $_column) {
            if (isset($targetColumns[$name]) && $targetColumns[$name]['is_generated'] !== 'ALWAYS') {
                $commonColumns[] = $name;
            }
        }

        $specialColumns = [];
        if ($table === 'medias' && isset($targetColumns['format']) && !in_array('format', $commonColumns, true)) {
            $specialColumns[] = 'format';
        }

        foreach ($targetColumns as $name => $column) {
            if (in_array($name, $commonColumns, true) || in_array($name, $specialColumns, true)) {
                continue;
            }
            $hasDefault = $column['column_default'] !== null || $column['is_identity'] === 'YES' || $column['is_generated'] === 'ALWAYS';
            if ($column['is_nullable'] === 'NO' && !$hasDefault) {
                $requiredColumnProblems[$table][] = $name;
            }
        }

        $plans[$table] = [
            'columns' => $commonColumns,
            'special_columns' => $specialColumns,
            'source_columns' => $sourceColumns,
            'target_columns' => $targetColumns,
            'rows' => $sourceCounts[$table],
        ];
    }

    foreach ($knownLegacyTables as $table => $_) {
        if (isset($sourceTables[$table]) && $sourceCounts[$table] > 0 && $table !== 'type_medias') {
            $sourceOnlyWithData[$table] = $sourceCounts[$table];
        }
    }

    $mediaTypes = [];
    if (isset($sourceTables['type_medias'])) {
        foreach ($source->query('SELECT id_type_media, nom_media FROM type_medias')->fetchAll(PDO::FETCH_ASSOC) as $type) {
            $mediaTypes[(string) $type['id_type_media']] = (string) $type['nom_media'];
        }
    }

    $foreignKeys = $target->query("SELECT tc.table_name AS child, kcu.column_name AS child_column, ccu.table_name AS parent FROM information_schema.table_constraints tc JOIN information_schema.key_column_usage kcu ON tc.constraint_name = kcu.constraint_name AND tc.constraint_schema = kcu.constraint_schema JOIN information_schema.constraint_column_usage ccu ON ccu.constraint_name = tc.constraint_name AND ccu.constraint_schema = tc.constraint_schema WHERE tc.constraint_type = 'FOREIGN KEY' AND tc.table_schema = 'public'")
        ->fetchAll(PDO::FETCH_ASSOC);
    $parents = [];
    $deferredSelfReferences = [];
    foreach ($foreignKeys as $foreignKey) {
        // Contenus may point to another content through nullable parent_id.
        // Import rows first with that link empty, then restore it after every
        // content row exists. This preserves FK enforcement throughout.
        if ($foreignKey['child'] === $foreignKey['parent'] && isset($plans[$foreignKey['child']])) {
            $column = $foreignKey['child_column'];
            $targetColumn = $plans[$foreignKey['child']]['target_columns'][$column] ?? null;
            if ($targetColumn === null || $targetColumn['is_nullable'] !== 'YES') {
                throw new RuntimeException("La référence circulaire {$foreignKey['child']}.{$column} n’est pas nullable et ne peut pas être importée sans désactiver les contraintes.");
            }
            $deferredSelfReferences[$foreignKey['child']][$column] = true;
            continue;
        }
        $parents[$foreignKey['child']][$foreignKey['parent']] = true;
    }

    $order = [];
    $remaining = array_fill_keys(array_keys($plans), true);
    while ($remaining !== []) {
        $progress = false;
        foreach (array_keys($remaining) as $table) {
            $ready = true;
            foreach (array_keys($parents[$table] ?? []) as $parent) {
                if (isset($remaining[$parent])) {
                    $ready = false;
                    break;
                }
            }
            if ($ready) {
                $order[] = $table;
                unset($remaining[$table]);
                $progress = true;
            }
        }
        if (!$progress) {
            $cycleDetails = [];
            foreach (array_keys($remaining) as $child) {
                foreach (array_keys($parents[$child] ?? []) as $parent) {
                    if (isset($remaining[$parent])) {
                        $cycleDetails[] = $child . ' → ' . $parent;
                    }
                }
            }
            throw new RuntimeException('Le schéma Neon contient un cycle de clés étrangères entre tables (' . implode(', ', $cycleDetails) . ') ; aucun import n’a été effectué.');
        }
    }

    fwrite(STDOUT, "\nPrécontrôle de transfert (aucune écriture effectuée)\n");
    fwrite(STDOUT, 'Tables source : ' . count($sourceTables) . ' ; tables de données communes : ' . count($plans) . "\n");
    fwrite(STDOUT, 'Lignes métier locales à transférer : ' . array_sum(array_column($plans, 'rows')) . "\n");
    if (isset($plans['langues']) && $targetLanguagesByKey !== []) {
        fwrite(STDOUT, 'Langues déjà présentes dans Neon : ' . count($targetLanguagesByKey) . ' ; correspondances locales : ' . count($languageIdMap) . "; les identifiants liés seront adaptés.\n");
    }
    fwrite(STDOUT, "Tables ignorées car temporaires/sécurité : " . implode(', ', array_keys($ignoredTables)) . "\n");
    if (isset($sourceCounts['type_medias'])) {
        fwrite(STDOUT, 'type_medias : ' . $sourceCounts['type_medias'] . " ligne(s), converties en format de média lors de l’import.\n");
    }
    if (isset($sourceCounts['contenu_medias'])) {
        fwrite(STDOUT, 'contenu_medias : ' . $sourceCounts['contenu_medias'] . " ligne(s) dans la table historique.\n");
    }
    foreach ($plans as $table => $plan) {
        if ($plan['rows'] > 0) {
            fwrite(STDOUT, '  ' . $table . ': ' . $plan['rows'] . " ligne(s)\n");
        }
    }

    $problems = [];
    if ($emptyTargetProblems !== []) {
        $problems[] = 'Neon contient déjà des données dans : ' . implode(', ', array_keys($emptyTargetProblems));
    }
    if ($sourceOnlyWithData !== []) {
        $problems[] = 'Tables locales non représentées dans Neon avec des données : ' . implode(', ', array_keys($sourceOnlyWithData));
    }
    if ($requiredColumnProblems !== []) {
        $descriptions = [];
        foreach ($requiredColumnProblems as $table => $columnNames) {
            $descriptions[] = $table . ' (' . implode(', ', $columnNames) . ')';
        }
        $problems[] = 'Colonnes obligatoires sans valeur source ni défaut : ' . implode('; ', $descriptions);
    }

    if ($problems !== []) {
        fwrite(STDERR, "\nPrécontrôle bloqué :\n - " . implode("\n - ", $problems) . "\nAucune donnée n’a été écrite.\n");
        exit(1);
    }

    if (!$apply) {
        fwrite(STDOUT, "\nPrécontrôle réussi. Relance avec --apply pour effectuer l’import transactionnel.\n");
        exit(0);
    }

    fwrite(STDOUT, "\nNeon est vide (hors table migrations). L’historique de migrations Neon sera conservé.\n");
    $confirmation = trim((string) readline('Pour importer les données, tape exactement IMPORTER : '));
    if ($confirmation !== 'IMPORTER') {
        fwrite(STDOUT, "Import annulé ; aucune donnée écrite.\n");
        exit(0);
    }

    $target->beginTransaction();
    $inserted = [];
    foreach ($order as $table) {
        $plan = $plans[$table];
        if ($plan['rows'] === 0) {
            continue;
        }

        $insertColumns = $plan['columns'];
        foreach ($plan['special_columns'] as $name) {
            $insertColumns[] = $name;
        }
        if ($insertColumns === []) {
            throw new RuntimeException("Aucune colonne commune exploitable pour la table {$table}.");
        }

        if ($table === 'langues') {
            $selectLanguages = $source->query('SELECT * FROM ' . quotedIdentifier($table));
            $languageColumns = array_values(array_filter($plan['columns'], static fn (string $column): bool => $column !== 'id_langue'));
            if ($languageColumns === []) {
                throw new RuntimeException('Aucune colonne de langue transférable autre que la clé primaire.');
            }
            $quotedLanguageColumns = implode(', ', array_map('quotedIdentifier', $languageColumns));
            $languagePlaceholders = implode(', ', array_fill(0, count($languageColumns), '?'));
            $insertLanguage = $target->prepare('INSERT INTO "langues" (' . $quotedLanguageColumns . ') VALUES (' . $languagePlaceholders . ') RETURNING "id_langue"');
            $updateColumns = $languageColumns;
            while ($row = $selectLanguages->fetch(PDO::FETCH_ASSOC)) {
                $sourceId = (string) $row['id_langue'];
                $key = languageKey($row);
                if (isset($targetLanguagesByKey[$key])) {
                    $targetId = (string) $targetLanguagesByKey[$key]['id_langue'];
                    $languageIdMap[$sourceId] = $targetId;
                    if ($updateColumns !== []) {
                        $assignments = implode(', ', array_map(static fn (string $column): string => quotedIdentifier($column) . ' = ?', $updateColumns));
                        $updateLanguage = $target->prepare('UPDATE "langues" SET ' . $assignments . ' WHERE "id_langue" = ?');
                        $updateValues = array_map(static fn (string $column): mixed => $row[$column], $updateColumns);
                        $updateLanguage->execute([...$updateValues, $targetId]);
                    }
                    continue;
                }

                $insertLanguage->execute(array_map(static fn (string $column): mixed => $row[$column], $languageColumns));
                $languageIdMap[$sourceId] = (string) $insertLanguage->fetchColumn();
                $targetLanguagesByKey[$key] = ['id_langue' => $languageIdMap[$sourceId]];
            }
            $inserted[$table] = $plan['rows'];
            continue;
        }

        $select = $source->query('SELECT * FROM ' . quotedIdentifier($table));
        $placeholders = implode(', ', array_fill(0, count($insertColumns), '?'));
        $quotedColumns = implode(', ', array_map('quotedIdentifier', $insertColumns));
        $hasAlwaysIdentity = false;
        foreach ($insertColumns as $columnName) {
            if (($plan['target_columns'][$columnName]['is_identity'] ?? 'NO') === 'YES'
                && ($plan['target_columns'][$columnName]['identity_generation'] ?? 'BY DEFAULT') === 'ALWAYS') {
                $hasAlwaysIdentity = true;
            }
        }
        $override = $hasAlwaysIdentity ? ' OVERRIDING SYSTEM VALUE' : '';
        $insert = $target->prepare('INSERT INTO ' . quotedIdentifier($table) . ' (' . $quotedColumns . ')' . $override . ' VALUES (' . $placeholders . ')');

        $count = 0;
        while ($row = $select->fetch(PDO::FETCH_ASSOC)) {
            $values = [];
            foreach ($plan['columns'] as $columnName) {
                if (isset($deferredSelfReferences[$table][$columnName])) {
                    $values[] = null;
                } elseif ($columnName === 'id_langue' && isset($languageIdMap[(string) $row[$columnName]])) {
                    $values[] = $languageIdMap[(string) $row[$columnName]];
                } else {
                    $values[] = normalizeTargetValue($row[$columnName], $plan['target_columns'][$columnName], $table, $columnName);
                }
            }
            foreach ($plan['special_columns'] as $columnName) {
                $values[] = $table === 'medias' && $columnName === 'format'
                    ? formatForMedia($row, $mediaTypes)
                    : null;
            }
            try {
                $insert->execute($values);
            } catch (Throwable $exception) {
                throw new RuntimeException("Échec d’insertion dans {$table} (ligne source " . ($row['id_' . rtrim($table, 's')] ?? $count + 1) . ') : ' . $exception->getMessage(), 0, $exception);
            }
            $count++;
        }
        $inserted[$table] = $count;
    }

    foreach ($deferredSelfReferences as $table => $columnsToRestore) {
        if (($inserted[$table] ?? 0) === 0) {
            continue;
        }
        $primaryKeyQuery = $target->prepare("SELECT kcu.column_name FROM information_schema.table_constraints tc JOIN information_schema.key_column_usage kcu ON tc.constraint_name = kcu.constraint_name AND tc.constraint_schema = kcu.constraint_schema WHERE tc.constraint_type = 'PRIMARY KEY' AND tc.table_schema = 'public' AND tc.table_name = :table ORDER BY kcu.ordinal_position");
        $primaryKeyQuery->execute(['table' => $table]);
        $primaryKeys = $primaryKeyQuery->fetchAll(PDO::FETCH_COLUMN);
        if (count($primaryKeys) !== 1) {
            throw new RuntimeException("Impossible de restaurer les références circulaires de {$table} : clé primaire simple attendue.");
        }
        $primaryKey = $primaryKeys[0];
        foreach (array_keys($columnsToRestore) as $columnName) {
            $restoreRows = $source->query('SELECT ' . quotedIdentifier($primaryKey) . ', ' . quotedIdentifier($columnName) . ' FROM ' . quotedIdentifier($table) . ' WHERE ' . quotedIdentifier($columnName) . ' IS NOT NULL');
            $restore = $target->prepare('UPDATE ' . quotedIdentifier($table) . ' SET ' . quotedIdentifier($columnName) . ' = ? WHERE ' . quotedIdentifier($primaryKey) . ' = ?');
            while ($row = $restoreRows->fetch(PDO::FETCH_NUM)) {
                $restore->execute([$row[1], $row[0]]);
            }
        }
    }

    foreach ($plans as $table => $plan) {
        if (($inserted[$table] ?? 0) === 0) {
            continue;
        }
        foreach ($plan['target_columns'] as $columnName => $column) {
            if ($column['column_default'] === null && $column['is_identity'] !== 'YES') {
                continue;
            }
            $sequenceQuery = $target->prepare('SELECT pg_get_serial_sequence(:table_name, :column_name)');
            $tableReference = 'public.' . quotedIdentifier($table);
            $sequenceQuery->execute(['table_name' => $tableReference, 'column_name' => $columnName]);
            $sequence = $sequenceQuery->fetchColumn();
            if (!$sequence) {
                continue;
            }
            $max = $target->query('SELECT MAX(' . quotedIdentifier($columnName) . ') FROM ' . quotedIdentifier($table))->fetchColumn();
            if ($max !== false && $max !== null) {
                $setSequence = $target->prepare('SELECT setval(CAST(:sequence_name AS regclass), :last_value, true)');
                $setSequence->execute(['sequence_name' => $sequence, 'last_value' => (int) $max]);
            }
        }
    }

    $target->commit();
    fwrite(STDOUT, "\nImport terminé. Lignes écrites par table :\n");
    foreach ($inserted as $table => $count) {
        fwrite(STDOUT, '  ' . $table . ': ' . $count . "\n");
    }
    fwrite(STDOUT, "L’historique de migrations Neon n’a pas été modifié.\n");
} catch (Throwable $exception) {
    if (isset($target) && $target instanceof PDO && $target->inTransaction()) {
        $target->rollBack();
    }
    fwrite(STDERR, "\nErreur : " . $exception->getMessage() . "\n");
    fwrite(STDERR, "Aucun import partiel n’est conservé si une transaction avait commencé.\n");
    exit(1);
}
