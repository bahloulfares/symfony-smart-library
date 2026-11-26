# Bibliothèqute MiniProjet

## Module
Atelier Framework Web Avancé : ISET Sfax, MP DSIR, S1 2026/2027

## Stack
- PHP 8.3+, Symfony 7.x (dernière version stable LTS)
- Doctrine ORM, MySQL/PostgreSQL
- Twig, Bootstrap 5
- Symfony Security, Mailer, Scheduler
- `symfony/ai-bundle` + Ollama (modèle local)
- PHPUnit, PHPStan, php-cs-fixer

## Installation

```bash
# 1. Cloner le projet
git clone <repository-url>
cd biblio

# 2. Installer les dépendances
composer install

# 3. Configurer l'environnement
cp .env .env.local
# Modifier les variables suivantes dans .env.local :
# - DATABASE_URL (MySQL: mysql://root:@127.0.0.1:3306/biblio?serverVersion=8.0&charset=utf8mb4)
# - MAILER_DSN (smtp://mailpit:1025 pour le développement)
# - OLLAMA_HOST_URL=http://localhost:11434
# - AI_MODEL=llama3.2

# 4. Démarrer XAMPP et MySQL
# - Démarrer XAMPP Control Panel
# - Démarrer le service MySQL

# 5. Créer la base de données
D:\xampp\mysql\bin\mysql -u root -e "CREATE DATABASE IF NOT EXISTS biblio;"

# 6. Charger les fixtures/données de démonstration
php bin/console doctrine:migrations:migrate --no-interaction
# Les données de démo sont insérées via le script scripts/insert_all.php

# 7. Générer le hash du mot de passe pour l'agent
# php bin/console security:hash-password secret123
# Utiliser le hash résultant dans l'insertion des utilisateurs

# 8. Lancer le serveur de développement
symfony serve -d
```

## Configuration

### Variables d'environnement (.env)
- `DATABASE_URL=mysql://root:@127.0.0.1:3306/biblio?serverVersion=8.0&charset=utf8mb4`
- `MAILER_DSN=smtp://mailpit:1025`
- `OLLAMA_HOST_URL=http://localhost:11434`
- `AI_MODEL=llama3.2`

### Ollama
Le modèle `llama3.2` doit être tiré depuis Ollama :
```bash
ollama pull llama3.2
ollama serve
```

### Mailpit
Pour le développement, Mailpit capture les e-mails à l'adresse http://127.0.0.1:1025. Aucun compte de messagerie n'est requis.

## Comptes de test

### Agent (ROLE_AGENT)
- Email: `agent@biblio.tn`
- Mot de passe: `secret123`
- Droits: CRUD complet sur le catalogue, gestion des emprunts, relances IA

### Étudiants (ROLE_ETUDIANT)
- `etudiant1@biblio.tn` / `secret123`
- `etudiant2@biblio.tn` / `secret123`
- `etudiant3@biblio.tn` / `secret123`
- `etudiant4@biblio.tn` / `secret123`
- `etudiant5@biblio.tn` / `secret123`
- Droits: Consulter les livres, rechercher, réserver

## Fonctionnalités implémentées

### Phase 1 : Socle
- Authentification avec rôles `ROLE_AGENT` > `ROLE_ETUDIANT` > `ROLE_USER`
- Hiérarchie des rôles : `ROLE_AGENT` hérite de `ROLE_ETUDIANT` et `ROLE_USER`
- Accès contrôlé : `/admin` réservé à `ROLE_AGENT`, `/etudiant` à `ROLE_ETUDIANT`
- Layout Twig avec deux zones : `/admin/*` et `/etudiant/*`

### Phase 2 : Catalogue
- CRUD Catégories, Éditeurs, Auteurs, Livres
- Recherche paginée et filtres (catégorie, auteur, éditeur)
- Calcul de disponibilité : `quantité - réservations ACTIVE - emprunts non retournés`

### Phase 3 : Réservation, Emprunt, Retour
- **Réservation :** Uniquement si le livre a des exemplaires dispo et pas de réservation ACTIVE existante
- **Emprunt :** Uniquement si réservation ACTIVE valide ; limite de 3 emprunts simultanés par étudiant
- **Retour :** Renseigne `dateRetour`, rend le livre disponible
- **Expiration des réservations :** Commande `app:reservations:expirer` (toutes les 10 min) expire les réservations de plus de 24h

### Phase 4 : Agent IA (en cours)
- Outils en lecture seule :
  - `lister_emprunts_en_retard` : SQL query pour détecter les retards
  - `details_lecteur` : Infos contact par ID
  - `details_livre` : Infos livre par ID
- `RelanceAgent` avec prompt système de `docs/06-agent-ia.md`
- Entité `RelanceBrouillon` avec statut `EN_ATTENTE`, `VALIDEE`, `REJETEE`, `ENVOYEE`
- Validation humaine avant envoi (seul un brouillon validé est envoyé via Symfony Mailer)
- Mode dégradé : gabarit Twig si le LLM est indisponible

## Commandes utiles

```bash
# Expirer les réservations de plus de 24h
symfony console app:reservations:expirer

# Voir les routes disponibles
symfony console debug:router

# Vérifier la sécurité
symfony console debug:security

# Lister les entities
symfony console doctrine:schema:validate
```

## Tests

```bash
php bin/phpunit
```

## Qualité du code

- `declare(strict_types=1);` partout
- PSR-12
- Enums PHP pour les statuts
- Aucun `|raw` dans les templates Twig
- Sécurité : CSRF sur tous les formulaires, voters pour l'accès objet
- Pas de secrets dans Git (utiliser Symfony Secrets)

## Agent IA

L'agent IA de suivi des emprunts et de relance fonctionne selon le flux suivant :

1. Agent clique "Analyser les retards"
2. `RelanceAgent` → outil `lister_emprunts_en_retard` (SQL)
3. LLM rédige un e-mail par lecteur
4. `RelanceBrouillon : statut EN_ATTENTE`
5. Agent relit/modifie/valide ou rejette
6. Validé → Symfony Mailer envoie → statut `ENVOYEE`

L'agent n'a **aucun outil d'écriture ni d'envoi**. Les données issues de la base sont traitées comme du texte brut (protection contre la prompt injection).

Mode dégradé : si le LLM est indisponible, utiliser un gabarit Twig `relance.txt.twig` avec les mêmes variables.

## Structure du projet

```
biblio/
├── config/           # Configuration Symfony
├── src/              # Code source
│   ├── Command/      # Commandes console
│   ├── Controller/   # Contrôleurs (admin, etudiant, security)
│   ├── Entity/       # Entités Doctrine
│   ├── Service/      # Services métier
│   └── Ai/Tool/      # Outils IA en lecture seule
├── templates/        # Templates Twig
│   ├── admin/        # Templates interface agent
│   └── etudiant/     # Templates interface étudiant
├── migrations/       # Migrations Doctrine
├── fixtures/         # Données de démonstration
└── var/              # Cache, logs, proxies
```