# Zahira-Nour

Zahira-Nour est une application web de vente en ligne construite avec Laravel. Elle comprend une interface publique, un espace client et une interface d'administration.

| Composant | Technologie |
|---|---|
| Framework | Laravel 13 |
| Langage côté serveur | PHP 8.4 |
| Base de données | MySQL 8.4 |
| Environnement de développement | Docker Compose |
| Gestion des dépendances PHP | Composer |

Le projet comprend notamment un catalogue de produits, la gestion des commandes, des paiements, des messages et des témoignages.

## Prérequis

- [Git](https://git-scm.com/downloads)
- Docker :
  - **Windows** : [Docker Desktop](https://www.docker.com/products/docker-desktop/) ; [instructions d'installation](https://docs.docker.com/desktop/setup/install/windows-install/). Docker Desktop utilise WSL 2 sur les configurations compatibles ; consultez [installer WSL](https://learn.microsoft.com/windows/wsl/install) si nécessaire. Démarrez Docker Desktop avant d'utiliser le projet.
  - **macOS** : [Docker Desktop](https://www.docker.com/products/docker-desktop/) ; [instructions d'installation](https://docs.docker.com/desktop/setup/install/mac-install/).
  - **Linux** : [Docker Engine](https://docs.docker.com/engine/install/) et le [plugin Docker Compose](https://docs.docker.com/compose/install/linux/).
- Un navigateur web récent.

Vérifiez que Docker est démarré, puis contrôlez les versions installées :

```powershell
docker --version
docker compose version
```

Les mêmes commandes fonctionnent dans un terminal Linux ou macOS.

## Récupérer le projet

L'adresse vérifiée du dépôt GitHub est `David2002-k/Zahira_Nour` (avec un underscore) :

```powershell
git clone https://github.com/David2002-k/Zahira_Nour.git
Set-Location Zahira_Nour
```

Sous Linux ou macOS :

```sh
git clone https://github.com/David2002-k/Zahira_Nour.git
cd Zahira_Nour
```

Le fichier Compose du dépôt s'appelle `compose.yaml`. Docker Compose le détecte automatiquement avec les commandes `docker compose` présentées ci-dessous.

## Configurer l'environnement

Créez le fichier local `.env` à partir du modèle :

```powershell
Copy-Item .env.example .env
notepad .env
```

Sous Linux ou macOS :

```sh
cp .env.example .env
${EDITOR:-nano} .env
```

Dans `.env`, configurez les valeurs locales suivantes. Remplacez les exemples de mots de passe par des valeurs fortes propres à votre environnement ; ne les publiez pas.

```dotenv
APP_NAME="Zahira-Nour"
APP_ENV=local
APP_DEBUG=false
APP_URL=http://localhost:8000
APP_KEY=

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=zahira_nour_db
DB_USERNAME=zahira_user
DB_PASSWORD=remplacer_par_un_mot_de_passe_local
DB_ROOT_PASSWORD=remplacer_par_un_mot_de_passe_root_local

SESSION_DRIVER=file
```

| Variable | Rôle et valeur locale recommandée |
|---|---|
| `APP_NAME` | Nom de l'application, par exemple `Zahira-Nour`. |
| `APP_ENV` | Utilisez `local` pour le développement. |
| `APP_DEBUG` | Le modèle est désactivé par défaut. Activez `true` uniquement pour un besoin de diagnostic local ; gardez toujours `false` en production. |
| `APP_URL` | Adresse locale de l'application, `http://localhost:8000`. |
| `APP_KEY` | Clé Laravel à générer après le démarrage des conteneurs ; voir [Initialiser Laravel](#initialiser-laravel). |
| `DB_CONNECTION` | `mysql`. |
| `DB_HOST` | `db`, nom du service MySQL dans le réseau Docker. N'utilisez pas `localhost` depuis le conteneur `app`. |
| `DB_PORT` | `3306` entre les conteneurs. Le port exposé sur l'hôte est `3308`. |
| `DB_DATABASE` | `zahira_nour_db`, conformément à `compose.yaml`. |
| `DB_USERNAME` | `zahira_user`, conformément à `compose.yaml`. |
| `DB_PASSWORD` | Mot de passe local utilisé par l'application et le service MySQL. |
| `DB_ROOT_PASSWORD` | Mot de passe root local utilisé à l'initialisation du service MySQL. |
| `SESSION_DRIVER` | Utilisez `file` pour cette configuration : le dépôt ne contient pas de migration créant la table `sessions`. |
| `SESSION_SECURE_COOKIE` | En production, Laravel active le cookie sécurisé par défaut lorsque `APP_ENV=production`. En local HTTP, laissez la variable vide ou explicitement à `false`. |

Compose transmet les variables de `.env` aux conteneurs et définit aussi les paramètres de connexion MySQL de l'application. Les identifiants doivent rester cohérents avec ceux utilisés par le service `db`. `DB_ROOT_PASSWORD` sert à Compose/MySQL, pas à la connexion normale de Laravel.

Le fichier `.env` est local et ne doit pas être ajouté à Git. Le volume MySQL conserve les données et les comptes après l'arrêt des conteneurs : modifier les mots de passe dans `.env` ne modifie pas automatiquement les identifiants d'une base déjà initialisée.

## Construire et démarrer Docker

Depuis la racine du projet, construisez l'image et démarrez les conteneurs :

```powershell
docker compose up -d --build
```

Les services définis dans `compose.yaml` sont :

| Service | Rôle |
|---|---|
| `app` | Application Laravel et serveur HTTP, accessible sur le port `8000`. L'image inclut PHP, Composer et Node.js. |
| `db` | Base de données MySQL 8.4. Le port `3306` est exposé sur l'hôte en `127.0.0.1:3308`. Les données sont conservées dans le volume `zahira_mysql_data`. |
| `phpmyadmin` | Interface d'administration de MySQL, accessible sur le port `8081`. Elle se connecte au service `db` sur le réseau Docker. |

Cette configuration Compose et le serveur `php artisan serve` sont prévus pour le développement local : l'application est liée à `127.0.0.1`. Ne déployez pas ce service directement sur Internet. Aucun serveur web de production, terminaison TLS ou configuration de certificats n'est fourni par ce dépôt.

Vérifiez l'état des services :

```powershell
docker compose ps
```

Consultez les journaux :

```powershell
docker compose logs -f
```

Pour suivre uniquement les journaux de l'application et de MySQL :

```powershell
docker compose logs -f app db
```

## Initialiser Laravel

Exécutez les commandes Artisan depuis le conteneur `app`.

### Générer et enregistrer la clé Laravel

Le fichier `.env` de l'hôte est utilisé par Compose pour transmettre les variables, mais il n'est pas monté dans le conteneur. La commande `key:generate` sans option ne peut donc pas enregistrer durablement la clé dans le `.env` de l'hôte.

Après le démarrage des conteneurs, générez une clé et affichez-la :

```powershell
docker compose exec app php artisan key:generate --show
```

Copiez la valeur affichée dans le fichier `.env` de l'hôte, après `APP_KEY=`, puis recréez le conteneur `app` pour qu'il recharge la valeur :

```powershell
docker compose up -d --force-recreate app
```

### Installer les dépendances JavaScript et compiler les ressources

Le Dockerfile installe Node.js, mais ne lance pas l'installation npm ni la compilation Vite. Effectuez-les dans le conteneur :

```powershell
docker compose exec app npm install --ignore-scripts
docker compose exec app npm run build
```

Il n'est pas nécessaire d'installer Node.js sur l'hôte. Après une modification de dépendances JavaScript, relancez `npm install` ; après une modification des ressources front-end, relancez `npm run build`.

### Appliquer les migrations et les données de test

Appliquez le schéma de la base :

```powershell
docker compose exec app php artisan migrate
```

Un `DatabaseSeeder` est présent. Sur une base neuve, il est possible d'appliquer les migrations et de créer les données de test en une commande :

```powershell
docker compose exec app php artisan migrate --seed
```

Le seeder crée un utilisateur client de développement `test@example.com` avec le mot de passe `password`. Ces identifiants sont réservés au développement local. Aucun compte administrateur n'est créé par le seeder. Le seeder ne s'exécute que lorsque `APP_ENV` vaut `local` ou `testing` et refuse tout autre environnement, y compris avec `--force`. Il utilise une adresse fixe ; évitez de le relancer sur une base où cette adresse existe déjà.

Le lien `public/storage` est créé lors de la construction de l'image par le Dockerfile. Si ce lien est absent, recréez-le avec :

```powershell
docker compose exec app php artisan storage:link
```

Le Dockerfile exécute déjà `composer install` pendant la construction de l'image. Si les dépendances PHP changent, reconstruisez l'image plutôt que de compter sur une installation effectuée dans un conteneur éphémère :

```powershell
docker compose up -d --build app
```

## Accéder à l'application

| Outil | Adresse |
|---|---|
| Application Laravel | [http://localhost:8000](http://localhost:8000) |
| phpMyAdmin | [http://localhost:8081](http://localhost:8081) |

Dans phpMyAdmin, le serveur MySQL est `db`. Connectez-vous avec l'utilisateur `zahira_user` et le mot de passe défini par `DB_PASSWORD`. Pour les opérations locales nécessitant les privilèges root, utilisez `root` avec `DB_ROOT_PASSWORD`. Ne réutilisez pas ces comptes en production.

Le port hôte `3308` peut également être utilisé par un outil SQL exécuté directement sur votre ordinateur ; à l'intérieur du réseau Docker, l'application utilise toujours `db:3306`.

## Gestion quotidienne

Démarrer des conteneurs déjà créés :

```powershell
docker compose start
```

Arrêter les conteneurs sans les supprimer :

```powershell
docker compose stop
```

Redémarrer les conteneurs :

```powershell
docker compose restart
```

Arrêter et supprimer les conteneurs et le réseau, tout en conservant le volume de données :

```powershell
docker compose down
```

Supprimer également les volumes :

```powershell
docker compose down -v
```

> **Attention :** `docker compose down -v` supprime le volume MySQL `zahira_mysql_data` et peut entraîner la perte définitive de la base locale. Sauvegardez les données avant de l'utiliser.

Pour synchroniser les modifications du projet en mode développement, Compose Watch est également configuré :

```powershell
docker compose watch
```

Laissez cette commande active dans un terminal. Après une modification des ressources JavaScript ou CSS, reconstruisez-les dans le conteneur avec `docker compose exec app npm run build`.

## Commandes Laravel utiles

Les commandes Artisan doivent être exécutées dans le conteneur `app` :

```powershell
# État des migrations
docker compose exec app php artisan migrate:status

# Exécuter les migrations
docker compose exec app php artisan migrate

# Vider les caches Laravel
docker compose exec app php artisan optimize:clear

# Consulter les routes
docker compose exec app php artisan route:list

# Ouvrir Tinker
docker compose exec app php artisan tinker

# Consulter le fichier de journal Laravel
docker compose exec app sh -lc "tail -f storage/logs/laravel.log"
```

Les journaux Docker restent accessibles avec `docker compose logs -f app`.

## Architecture Docker

```text
Utilisateur
    |
    v
Navigateur -- http://localhost:8000 --> app (Laravel)
                                          |
                                          | db:3306
                                          v
                                      db (MySQL 8.4)

Administrateur -- http://localhost:8081 --> phpMyAdmin
                                               |
                                               +----> db (MySQL 8.4)

Outil SQL sur l'hôte -- 127.0.0.1:3308 --------> db:3306
```

phpMyAdmin fournit une interface web pour administrer la base ; il ne remplace pas le serveur MySQL, qui est le service `db`.

## Résolution des problèmes courants

### Docker Desktop ou le moteur Docker n'est pas démarré

Démarrez Docker Desktop sous Windows ou macOS, ou le service Docker sous Linux, puis vérifiez la connexion :

```powershell
docker info
docker compose ps
```

### Un port est déjà utilisé

Les ports hôte utilisés par défaut sont `8000` (application), `8081` (phpMyAdmin) et `3308` (MySQL). Si l'un d'eux est occupé, modifiez uniquement la partie gauche du mappage de port correspondant dans `compose.yaml`, puis relancez `docker compose up -d`. Par exemple, utilisez `8001` pour l'application ou `8082` pour phpMyAdmin et adaptez l'adresse d'accès. Le port interne MySQL reste `3306` ; l'application doit toujours utiliser `DB_HOST=db` et `DB_PORT=3306`.

### Laravel ne se connecte pas à MySQL

Vérifiez que `db` est démarré et sain avec `docker compose ps`, puis consultez `docker compose logs db`. Dans le conteneur Laravel, l'hôte doit être `db` et le port `3306`, pas `localhost` ni le port hôte `3308`. Vérifiez aussi que `DB_PASSWORD` correspond au mot de passe initialisé pour la base. Pour un volume déjà initialisé, changer les variables de `.env` ne change pas les mots de passe MySQL existants.

### MySQL ne devient pas « healthy »

Consultez les journaux avec `docker compose logs db`. Vérifiez que `DB_PASSWORD` et `DB_ROOT_PASSWORD` sont définis et non vides dans `.env`. Si le volume `zahira_mysql_data` contient déjà une base, MySQL ne réinitialise pas ses comptes à partir des nouvelles variables d'environnement. Ne supprimez pas le volume avant d'avoir sauvegardé les données.

### Le fichier `.env` est absent

À la racine du dépôt, recréez-le avec `Copy-Item .env.example .env` sous PowerShell ou `cp .env.example .env` sous Linux/macOS, puis renseignez les variables Docker décrites dans [Configurer l'environnement](#configurer-lenvironnement).

### L'application signale que `APP_KEY` est manquante

Exécutez `docker compose exec app php artisan key:generate --show`, copiez la valeur retournée dans `APP_KEY=` du `.env` de l'hôte, puis lancez `docker compose up -d --force-recreate app`.

### Erreur de permissions sur `storage` ou `bootstrap/cache`

Sur Linux, vérifiez les droits des dossiers montés. Pour corriger les permissions d'écriture dans l'environnement de développement :

```powershell
docker compose exec --user root app sh -lc "chmod -R ug+rwX storage bootstrap/cache"
```

Évitez `chmod 777`. Sous Windows ou macOS, vérifiez également les permissions d'accès aux fichiers accordées à Docker Desktop.

### Une migration a déjà été exécutée

Consultez l'état avec `docker compose exec app php artisan migrate:status`. Si Laravel indique qu'il n'y a rien à migrer, le schéma est à jour. N'utilisez pas `migrate:fresh` sur une base contenant des données à conserver : cette commande supprime les tables.

### L'application est inaccessible ou affiche une erreur Vite

Vérifiez `docker compose ps` et consultez `docker compose logs -f app`. Confirmez que les conteneurs sont démarrés, que le port `8000` est disponible, que `APP_KEY` est renseignée et que les migrations ont été exécutées. Si l'erreur mentionne le manifeste Vite, lancez `docker compose exec app npm install --ignore-scripts`, puis `docker compose exec app npm run build`.

## Sécurité et bonnes pratiques

- Ne publiez jamais le fichier `.env` ni de véritables mots de passe.
- N'utilisez jamais `APP_DEBUG=true` en production.
- Ne supprimez pas les volumes Docker contenant des données sans sauvegarde vérifiée.
- N'utilisez pas les comptes ou données de test de développement en production.
- Le seeder ne crée aucun compte administrateur ; ne supposez pas l'existence d'identifiants administrateur par défaut.
- Utilisez des secrets distincts et robustes pour chaque environnement.
