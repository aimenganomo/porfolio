# AimeNganomo Services — Guide de mise en ligne (InfinityFree)

## 1. Créer la base de données
1. Panneau InfinityFree > **MySQL Databases** > crée une base (ex: `aimenganomo`).
2. Note les 4 identifiants fournis : hôte (`sqlXXX.infinityfree.com`), nom de la base
   (`if0_XXXXXXX_aimenganomo`), utilisateur (`if0_XXXXXXX`), mot de passe.
3. Ouvre **phpMyAdmin** depuis le panneau, sélectionne ta base, onglet **Importer**,
   choisis le fichier `install.sql` fourni ici, puis valide.

## 2. Configurer `config.php`
Ouvre `config.php` à la racine et remplace les 4 valeurs `DB_HOST`, `DB_NAME`,
`DB_USER`, `DB_PASS` par celles obtenues à l'étape 1.

Renseigne aussi :
- `ORANGE_MONEY_NUMBER` et `MTN_MOMO_NUMBER` : tes vrais numéros marchands.
- `SMTP_USER` / `SMTP_PASS` si tu veux des emails de notification fiables (voir §5).

## 3. Uploader les fichiers
Envoie **tout le contenu de ce dossier** (via le gestionnaire de fichiers InfinityFree
ou un client FTP comme FileZilla) dans `htdocs/` à la racine de ton compte.

## 4. Se connecter à l'espace privé
Va sur `https://ton-domaine/admin/login.php`
- Identifiant : `aime`
- Mot de passe : `ChangeMoi123!`

**⚠️ Va immédiatement dans "Mot de passe" et change-le.** Ne laisse jamais ce mot de
passe par défaut en ligne, même quelques heures.

## 5. Emails fiables (recommandé)
L'hébergement gratuit InfinityFree envoie mal les emails via la fonction native
`mail()` (souvent classés en spam, parfois bloqués). Pour un envoi fiable :
1. Crée une adresse Gmail dédiée (ou utilise la tienne).
2. Active la validation en deux étapes puis génère un **mot de passe d'application**
   (Compte Google > Sécurité > Mots de passe des applications).
3. Dans `config.php` : `SMTP_ENABLED = true`, `SMTP_USER` = ton adresse Gmail,
   `SMTP_PASS` = le mot de passe d'application généré.

## 6. À propos des paiements Mobile Money
Ce site **ne traite aucun paiement automatiquement** — et c'est volontaire. Voici
pourquoi et comment ça marche à la place :

- Un client clique "Payer un acompte", voit tes numéros Orange Money / MTN MoMo,
  effectue le transfert lui-même depuis son téléphone, puis déclare son paiement
  dans le formulaire (nom, numéro, opérateur, note).
- Cette déclaration arrive dans ton tableau de bord (`/admin/dashboard.php`) avec une
  référence unique. **Tu vérifies toi-même la réception réelle** sur ton compte Mobile
  Money avant de cliquer "Confirmer".

Je n'ai pas branché d'API de paiement automatique (Orange Money API / MTN MoMo API)
volontairement : ça demande un vrai contrat marchand avec l'opérateur, et surtout ça
implique de stocker des identifiants d'API sensibles sur un hébergement mutualisé
gratuit — exactement le genre de configuration qui a mené à l'incident "antonkill"
que tu as documenté. Le système de déclaration + vérification manuelle est plus
simple, ne stocke aucun secret sensible, et reste largement suffisant pour un volume
de commandes freelance. Si un jour tu passes sur un hébergement payant avec accès
SSH/HTTPS strict, on pourra brancher une vraie API.

## 7. Espace "documents expérimentaux"
Depuis `/admin/dashboard.php` > "+ Nouveau document" :
- Éditeur de texte riche (titres, listes, gras, liens...).
- Upload PDF optionnel (max 8 Mo) — affiché ensuite avec un lecteur page par page,
  zoom avant/arrière, et bouton de téléchargement.
- Statut **Brouillon** = visible seulement par toi. **Publié** = visible sur
  `/documents.php`.

Un premier document est déjà présent : un retour d'expérience sur l'incident de
sécurité que tu as documenté, rédigé à un niveau volontairement général (sans détail
technique d'exploitation) et orienté "leçons apprises" — cohérent avec le service de
cybersécurité que tu proposes. Tu peux le modifier ou le dépublier à tout moment.

## 8. Limites à connaître (hébergement gratuit)
- Pas de tâches planifiées (cron) — tout est traité en temps réel, ce qui convient ici.
- Stockage et bande passante limités — évite les PDF trop lourds.
- Le certificat SSL gratuit d'InfinityFree peut prendre quelques heures à s'activer
  après la création du sous-domaine.

## Structure des fichiers
```
index.html              → page d'accueil publique
documents.php            → liste des documents publiés
document.php             → vue d'un document + lecteur PDF
config.php                → identifiants base de données + réglages (À COMPLÉTER)
mailer.php                 → envoi d'email (SMTP ou natif)
contact_handler.php       → réception du formulaire de contact
payment_handler.php        → réception des déclarations de paiement
install.sql                 → schéma de base de données à importer
admin/                        → espace privé (protégé par mot de passe)
  login.php, dashboard.php, document_edit.php, change_password.php...
uploads/pdf/                  → PDF uploadés depuis l'admin
vendor/phpmailer/            → bibliothèque d'envoi d'email (open-source)
```
