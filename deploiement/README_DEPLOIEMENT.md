# Déploiement Docker — SAE 3.01

Ce document explique comment lancer l'environnement conteneurisé du projet (interface web PHP, API Node.js/TypeScript et base de données MariaDB) via **Docker** et **Docker Compose**.

## Architecture des conteneurs

L'infrastructure définie dans `deploiement/docker-compose.yml` déploie trois services isolés sur le réseau interne `drone_net` :

| Service      | Conteneur   | Image / Build                             | Port local       | Rôle                                                    |
| :----------- | :---------- | :---------------------------------------- | :--------------- | :------------------------------------------------------ |
| **frontend** | `drone_web` | PHP 8.3 + Apache (`frontend/Dockerfile`)  | `8080`           | Interface web de l'application                          |
| **backend**  | `drone_api` | Node.js + TypeScript (`backend/Dockerfile`) | `3000`         | API REST de l'application                               |
| **db**       | `drone_db`  | `mariadb:10.11`                           | `3306` (interne) | Base de données avec volume persistant (`mariadb_data`) |

---

## Prérequis

- **Docker Engine** et **Docker Compose** installés sur la machine hôte (Linux / WSL2 / Debian).
- **Docker Desktop** lancé (sous Windows/macOS) ou le service Docker démarré (`sudo service docker start` sous Linux/WSL).

---

## 1. Configuration des variables d'environnement

Le projet utilise **trois fichiers `.env`** (ignorés par Git). Depuis la racine du dépôt, créez-les à partir de leurs modèles respectifs :

```bash
cp .env.example .env
cp frontend/.env.example frontend/.env
cp backend/.env.example backend/.env