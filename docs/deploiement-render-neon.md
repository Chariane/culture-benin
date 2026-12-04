# Déployer Danxomè sur Render et Neon

Le dépôt contient un Blueprint Render (`render.yaml`) pour construire l’image Docker, contrôler `/up`, appliquer les migrations et conserver les fichiers téléversés. Le service utilise une instance Render payante avec disque persistant : les médias, photos de profil et couvertures sont stockés sur le disque `storage/app/public`.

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
- `DATABASE_URL` et `DB_MIGRATION_URL` depuis Neon.
- `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` pour l’envoi des codes et notifications.
- Les clés **Sandbox** FedaPay. Le Blueprint garde `FEDAPAY_ENVIRONMENT=sandbox`.

Ne réutilise pas un secret SMTP qui a été partagé dans une conversation : révoque-le et crée un nouveau mot de passe d’application avant de le saisir dans Render.

## 3. Créer le service Render

1. Pousser le projet vers un dépôt Git privé et connecter ce dépôt à Render.
2. Choisir **New > Blueprint**, sélectionner le dépôt puis appliquer `render.yaml`.
3. Compléter les variables secrètes, puis lancer le premier déploiement.
4. Vérifier que le contrôle `/up` répond, que le déploiement passe et que `php artisan migrate --force` termine avant le démarrage d’Apache.
5. Dans les logs Render, vérifier aussi l’envoi d’un courriel de vérification et l’accès à un média téléversé.

Le disque persistant impose une seule instance web et quelques secondes d’indisponibilité lors des redéploiements. C’est nécessaire tant que les fichiers utilisateurs restent sur le disque local de Laravel. Une évolution vers un stockage objet permettra ensuite de multiplier les instances.

## 4. Transférer les données locales

Les données métier locales ont été importées dans Neon par `scripts/import-local-data-to-neon.php`. Le script conserve l’historique des migrations Neon, rapproche les langues de référence et adapte leurs identifiants, convertit les anciennes catégories de médias en formats et transfère les enregistrements dans une transaction.

Les fichiers sont séparés de la base PostgreSQL :

- Les images éditoriales et territoriales sous `public/images` sont suivies par Git et intégrées à l’image Docker au déploiement.
- Les fichiers téléversés dans `storage/app/public` doivent être copiés sur le disque persistant Render, monté dans `/var/www/html/storage/app/public`.
- Les vidéos présentes comme URL YouTube dans `medias.chemin` restent des vidéos hébergées par YouTube ; aucun fichier vidéo local n’est à transférer.

Pour archiver les téléversements locaux sans ajouter de fichier personnel au dépôt Git :

```bash
tar -czf /tmp/danxome-render-uploads.tar.gz --exclude=.gitignore -C storage/app/public .
```

Après le premier déploiement réussi, activer SSH pour le service Render et suivre son nom d’hôte/identifiant affiché dans **Settings > SSH**. Copier l’archive vers le disque persistant (la région Frankfurt utilise l’hôte `ssh.frankfurt.render.com`) :

```bash
scp -s /tmp/danxome-render-uploads.tar.gz SERVICE@ssh.frankfurt.render.com:/var/www/html/storage/app/public/danxome-render-uploads.tar.gz
```

Puis ouvrir le Shell du service Render et extraire l’archive sur le disque :

```bash
tar -xzf /var/www/html/storage/app/public/danxome-render-uploads.tar.gz -C /var/www/html/storage/app/public
rm /var/www/html/storage/app/public/danxome-render-uploads.tar.gz
```

Le disque Render ne peut pas être monté pendant le build ni pendant les commandes de pré-déploiement ; effectuer le transfert après que le service soit en ligne. La documentation Render décrit aussi le transfert avec SCP/SFTP et les limites du disque [persistent](https://render.com/docs/disks).

## Sources officielles

- [Render : Blueprint YAML](https://render.com/docs/blueprint-spec)
- [Render : disques persistants et limites](https://render.com/docs/disks)
- [Render : pré-déploiement et migrations](https://render.com/docs/deploys)
- [Neon : chaînes de connexion et pooler](https://neon.tech/docs/connect/connect-from-any-app)
- [Neon : connection pooling](https://neon.tech/docs/connect/connection-pooling)
