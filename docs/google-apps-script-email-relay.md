# Relais d’e-mails Google Apps Script

Danxomè peut envoyer ses courriels via une Web App Google Apps Script. Laravel appelle l’URL HTTPS avec un secret partagé; `MailApp` expédie ensuite le message depuis le compte Google qui a autorisé le script. Le secret n’est jamais placé dans l’URL ni dans le dépôt.

## 1. Créer le relais Google

1. Dans `script.google.com`, crée un projet et colle `scripts/google-apps-script-email-relay/Code.gs` dans `Code.gs`.
2. Dans **Paramètres du projet → Propriétés du script**, ajoute `EMAIL_API_SECRET` avec une valeur aléatoire longue (au moins 32 octets). Ne la mets pas dans le code source.
3. Exécute `authorizeMailApp` depuis l’éditeur et autorise l’envoi de courriels avec le compte qui doit être l’expéditeur.
4. **Déployer → Nouveau déploiement → Application Web**. Choisis **Exécuter en tant que : Moi** et l’accès permettant les appels anonymes à l’URL. Le secret du corps JSON protège l’endpoint. Copie l’URL terminant par `/exec`.
5. Si le code change plus tard, crée une nouvelle version du déploiement ou mets à jour le déploiement existant.

Google Apps Script doit être autorisé à envoyer les e-mails depuis le compte sélectionné. Les quotas `MailApp` et les politiques Google Workspace s’appliquent.

## 2. Configurer Render

Dans l’environnement du service Render `culture-benin`, configure :

```text
MAIL_MAILER=apps_script
MAIL_FROM_ADDRESS=adresse-du-compte-google-autorise@gmail.com
MAIL_FROM_NAME=Danxomè
EMAIL_APPS_SCRIPT_URL=https://script.google.com/macros/s/ID_DU_DEPLOIEMENT/exec
EMAIL_API_SECRET=la-meme-valeur-que-dans-les-proprietes-du-script
```

Utilise l’adresse du compte Google qui exécute le script comme `MAIL_FROM_ADDRESS`; Apps Script choisit le compte expéditeur. Garde `EMAIL_API_SECRET` uniquement dans les variables secrètes Render et les propriétés du script. Après configuration, redéploie le service.

En local, laisse `MAIL_MAILER=log` tant que l’URL et le secret ne sont pas configurés. Pour un essai réel local, configure les mêmes variables dans `.env` sans les commiter.

## Fonctionnement et limites

- Le transport Laravel standard reste disponible; seul `MAIL_MAILER=apps_script` choisit le relais.
- Le transport transmet destinataires, sujet, texte/HTML, nom d’expéditeur, réponse et pièces jointes ordinaires.
- Le script vérifie le secret, valide les destinataires, limite la taille et le nombre de pièces jointes, puis vérifie le quota journalier avant l’envoi.
- Apps Script ne fournit pas un service transactionnel garanti : quotas, autorisations et disponibilité Google peuvent retarder ou empêcher un envoi. L’application affichera un échec si le relais répond qu’il n’a pas envoyé le message.
- Ne journalise jamais le secret, le corps du message ni les codes de vérification.
