# Sécurité et vérification des comptes

## Activation des nouveaux comptes

Une inscription crée un compte lecteur inactif et envoie un code de six chiffres à l’adresse fournie. Le code expire après dix minutes, est conservé haché en base et ne peut être essayé que cinq fois. Le compte n’ouvre une session qu’après validation. Les connexions 2FA restent ensuite soumises au code TOTP.

La migration marque les comptes déjà présents comme vérifiés et actifs. Les comptes créés ensuite doivent valider leur adresse. La migration active donc aussi les comptes hérités qui avaient le statut `inactif`; après son exécution, les désactivations faites par l’administration restent appliquées normalement.

## Migrations

La migration d’origine `0001_create_users_table` échoue sur cette base parce que sa table `users` existe déjà alors que son historique de migration n’est pas aligné. Quand PostgreSQL est démarré, appliquer uniquement les deux nouvelles migrations pour éviter de rejouer cette migration historique :

```bash
php artisan migrate --path=database/migrations/2026_12_04_090000_add_email_verification_to_utilisateurs.php
php artisan migrate --path=database/migrations/2026_12_04_090100_encrypt_existing_two_factor_secrets.php
```

La seconde migration chiffre les secrets 2FA déjà enregistrés. Garder la même `APP_KEY` après son exécution : Laravel en a besoin pour les déchiffrer.

## E-mail

En production, l’application peut utiliser le relais HTTPS Google Apps Script : voir `docs/google-apps-script-email-relay.md`. Le secret `EMAIL_API_SECRET` doit exister uniquement dans les propriétés privées du script et dans les variables secrètes Render. L’URL du relais doit être HTTPS. Apps Script envoie depuis le compte Google autorisé et reste soumis à ses quotas. Ne jamais commiter `.env`, le secret du relais ou un mot de passe Google.

## Webhook FedaPay

Le webhook de paiement exige l’en-tête signé `X-FEDAPAY-SIGNATURE`; l’application vérifie la signature avec la bibliothèque FedaPay, puis relit la transaction auprès de l’API et compare son statut, son montant et sa devise avec la commande locale. Configurer le secret du webhook correspondant à l’environnement : `FEDAPAY_SANDBOX_WEBHOOK_SECRET` pour sandbox et `FEDAPAY_LIVE_WEBHOOK_SECRET` pour live. Les deux secrets sont distincts. L’ancien nom `FEDAPAY_WEBHOOK_SECRET` reste accepté en fallback sandbox.

## Déploiement

- Définir `APP_DEBUG=false` en production.
- Définir `TRUSTED_PROXIES` avec les adresses/CIDR réelles du reverse proxy de l’hébergeur, séparées par des virgules. La valeur par défaut n’approuve que la machine locale.
- Utiliser HTTPS en production; HSTS n’est ajouté que pour les requêtes HTTPS.
