# Déployer Danxomè sur Render et Neon

Le dépôt contient un Blueprint Render (`render.yaml`) pour construire l’image Docker et contrôler `/up` sur le plan gratuit. Les migrations sont appliquées au démarrage via l’URL directe Neon. Ce mode convient à une prévisualisation sans carte bancaire ; Render peut mettre le service en veille et son système de fichiers est éphémère. Les fichiers téléversés doivent donc être stockés dans un service externe avant un usage public.

## 1. Préparer Neon

1. Créer un projet PostgreSQL Neon, de préférence dans la région Europe centrale si elle est proposée.
2. Dans **Connect**, copier deux URL PostgreSQL pour la même branche, base et rôle :
   - URL **poolée** pour `DATABASE_URL` (l’hôte contient `-pooler`).
   - URL **directe** pour `DB_MIGRATION_URL` (sans `-pooler`).
3. Conserver `sslmode=require` dans les deux URL. Ne pas ajouter ces URL au dépôt ni les envoyer dans une conversation.

Utiliser une base vide pour le premier déploiement. Les migrations sont lancées automatiquement avant le démarrage du service. Ne pas lancer de seeder de démonstration en production.

## 2. Préparer les secrets

Générer une clé Laravel localement avec `php artisan key:generate --show`, puis la saisir comme valeur Render `APP_KEY`. Ne jamais la committer. Cette clé doit rester stable après le déploiement : elle protège les sessions et les secrets chiffrés déjà stockés.

Avant le premier lancement, ouvrir les paramètres du service Render et renseigner les variables marquées `sync: false` dans `render.yaml` :

- `APP_KEY` et `APP_URL` (l’URL HTTPS Render, ou le domaine personnalisé).
- `DATABASE_URL` (poolée) et `DB_MIGRATION_URL` (directe) depuis Neon.
- `EMAIL_APPS_SCRIPT_URL` et `EMAIL_API_SECRET` pour le relais d’e-mails Google Apps Script, ainsi que `MAIL_FROM_ADDRESS` (adresse du compte Google qui exécute le script).
- Les clés **Sandbox** FedaPay. Le Blueprint garde `FEDAPAY_ENVIRONMENT=sandbox`.

Configure d’abord le relais Apps Script en suivant [`google-apps-script-email-relay.md`](google-apps-script-email-relay.md). Ne réutilise pas de mot de passe Google ou de secret partagé dans une conversation.

## 3. Créer le service Render

1. Pousser le projet vers un dépôt Git privé et connecter ce dépôt à Render.
2. Choisir **New > Blueprint**, sélectionner le dépôt puis appliquer `render.yaml`.
3. Compléter les variables secrètes, puis lancer le premier déploiement.
4. Vérifier dans les logs que `php artisan migrate --force` termine au démarrage, puis que le contrôle `/up` répond.
5. Le Blueprint choisit `MAIL_MAILER=apps_script`. Après avoir renseigné l’URL `/exec` et le même secret dans Render et les propriétés privées Apps Script, teste la vérification d’e-mail et les notifications.

Le plan gratuit met le service en veille après une période d’inactivité, perd les fichiers téléversés lors des redémarrages/redéploiements, ne fournit pas de shell et ne permet pas les commandes de pré-déploiement. Le relais Apps Script passe par HTTPS; ses envois restent soumis aux quotas Google. Les fichiers utilisateurs doivent être transférés vers un stockage externe avant d’ouvrir les téléversements en production.

## 4. Transférer les données locales

Les données métier locales ont été importées dans Neon par `scripts/import-local-data-to-neon.php`. Le script conserve l’historique des migrations Neon, rapproche les langues de référence et adapte leurs identifiants, convertit les anciennes catégories de médias en formats et transfère les enregistrements dans une transaction.

Les fichiers sont séparés de la base PostgreSQL :

- Les images éditoriales et territoriales sous `public/images` sont suivies par Git et intégrées à l’image Docker au déploiement.
- Les fichiers téléversés dans `storage/app/public` ne persistent pas sur le plan gratuit Render. Utiliser un stockage objet externe pour conserver les avatars et médias téléversés.
- Les vidéos présentes comme URL YouTube dans `medias.chemin` restent des vidéos hébergées par YouTube ; aucun fichier vidéo local n’est à transférer.

Pour archiver les téléversements locaux sans ajouter de fichier personnel au dépôt Git (à conserver jusqu’à la configuration du stockage externe) :

```bash
tar -czf /tmp/danxome-render-uploads.tar.gz --exclude=.gitignore -C storage/app/public .
```

Les images éditoriales déjà suivies par Git restent incluses dans l’image Docker. L’archive locale des téléversements n’est pas transférée automatiquement par le plan gratuit ; importer ces fichiers dans le stockage externe choisi.

## Sources officielles

- [Render : Blueprint YAML](https://render.com/docs/blueprint-spec)
- [Render : disques persistants et limites](https://render.com/docs/disks)
- [Render : pré-déploiement et migrations](https://render.com/docs/deploys)
- [Neon : chaînes de connexion et pooler](https://neon.tech/docs/connect/connect-from-any-app)
- [Neon : connection pooling](https://neon.tech/docs/connect/connection-pooling)
