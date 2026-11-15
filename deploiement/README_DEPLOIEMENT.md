# Déploiement Docker — SAE 3.01

Ce document explique comment lancer l'environnement conteneurisé du projet (serveur web PHP, base de données MariaDB et interface phpMyAdmin) via **Docker** et **Docker Compose**.

## Architecture des conteneurs

L'infrastructure définie dans `deploiement/docker-compose.yml` déploie trois services isolés sur le réseau interne `drone_net` :

| Service        | Conteneur   | Image / Build                               | Port local       | Rôle                                                    |
| :------------- | :---------- | :------------------------------------------ | :--------------- | :------------------------------------------------------ |
| **web**        | `drone_web` | PHP 8.3 + Apache (`deploiement/Dockerfile`) | `8080`           | Hébergement de l'application web                        |
| **db**         | `drone_db`  | `mariadb:10.11`                             | `3306` (interne) | Base de données avec volume persistant (`mariadb_data`) |
| **phpmyadmin** | `drone_pma` | `phpmyadmin:latest`                         | `8081`           | Interface d'administration de la base de données        |

---

## Prérequis

- **Docker Engine** et **Docker Compose** installés sur la machine hôte (Linux / WSL2 / Debian).
- **Docker Desktop** lancé (sous Windows/macOS) ou le service Docker démarré (`sudo service docker start` sous Linux/WSL).

---

## 1. Configuration des variables d'environnement

À la racine du dépôt, créez votre fichier `.env` à partir du modèle `.env.example` :

```bash
cp .env.example .env
```

Vérifiez que les variables de connexion à la base de données sont configurées comme suit (l'hôte doit impérativement correspondre au nom du service Docker `db`) :

```env
DB_SGBD=mysql
DB_HOST=db
DB_NAME=nom_bdd
DB_USER=username
DB_PASS=password
DB_ROOT_PASSWORD=root_password
```

---

## 2. Construction et lancement des conteneurs

Depuis la racine du projet, exécutez :

```bash
docker compose --env-file .env -f deploiement/docker-compose.yml up -d --build
```

_Au premier démarrage, MariaDB crée automatiquement la base de données et l'utilisateur définis dans votre fichier `.env`, puis importe les scripts SQL situés dans le dossier `sql/`._

---

## 3. Vérification et accès aux services

1. **Vérifier l'état des conteneurs :**

   ```bash
   docker ps
   ```

   Les trois conteneurs (`drone_web`, `drone_db`, `drone_pma`) doivent afficher le statut `Up` (avec `healthy` pour `drone_db`).

2. **Accéder aux interfaces depuis le navigateur :**
   - **Application web :** `http://localhost:8080`
   - **phpMyAdmin :** `http://localhost:8081` (avec l'utilisateur et le mot de passe définis dans votre .env)

---

## 4. Commandes utiles

- **Arrêter les conteneurs** (les données de la base sont conservées dans le volume `mariadb_data`) :
  ```bash
  docker compose -f deploiement/docker-compose.yml down
  ```
- **Redémarrer après une modification du `Dockerfile` :**
  ```bash
  docker compose --env-file .env -f deploiement/docker-compose.yml up -d --build
  ```
- **Réinitialiser la base de données** (supprime le volume persistant et réexécute les scripts du dossier `sql/`) :
  ```bash
  docker compose -f deploiement/docker-compose.yml down -v
  docker compose --env-file .env -f deploiement/docker-compose.yml up -d
  ```
