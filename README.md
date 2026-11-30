# BiblioSmart — Mini-projet Symfony : gestion de bibliothèque et agent IA

Module : **Atelier Framework Web Avancé**, ISET Sfax — MP DSIR, S1 2026/2027.

Application Symfony de démonstration avec deux profils :

- **Agent bibliothèque** (`ROLE_AGENT`) : catalogue, emprunts, retards, utilisateurs et relances IA ;
- **Étudiant** (`ROLE_ETUDIANT`) : catalogue, recherche et réservation d’un livre pour 24 h.

L’agent IA intégré est un **agent de suivi des emprunts et de relance** : il détecte les retards, propose un e-mail personnalisé, puis un agent humain valide ou rejette le brouillon avant envoi.

## Stack réellement utilisée

- PHP 8.3+, Symfony 7.4
- Doctrine ORM + migrations, SQLite par défaut (MySQL possible via `.env.local`)
- Twig, Bootstrap 5, Bootstrap Icons
- Symfony Security, CSRF, formulaires, validateur
- **`symfony/ai-bundle` (PHP 8.3 min) + `symfony/ai-agent` + `symfony/ai-ollama-platform`** installés ; agent IA `App\Ai\RelanceAgent` + agent **natif `symfony/ai-bundle`** (`ai.agent.relance`, outils `#[AsTool]` lecture seule, `App\Ai\SymfonyAiRelanceLlmClient`) ; **gabarit local par défaut (offline), Ollama optionnel**, repli `TemplateLlmClient`
- Envoi des relances **hors ligne** dans `var/mail` (fichiers `.eml`, aucun SMTP requis)
- Vérification fonctionnelle avec un script PHP autonome (aucun PHPUnit requis)

## Installation locale

```bash
cd biblio
composer install
php bin/console doctrine:migrations:migrate --no-interaction
php bin/console app:demo:load --no-interaction
symfony serve -d
# ou, sans Symfony CLI :
php -S 127.0.0.1:8000 -t public public/index.php
```

La base SQLite est créée automatiquement dans `var/data.db` par la migration.

### Configuration

Les valeurs par défaut sont dans `.env` :

```dotenv
DATABASE_URL="sqlite:///%kernel.project_dir%/var/data.db"
OLLAMA_HOST_URL=http://localhost:11434
AI_MODEL=llama3.2
```

Pour utiliser MySQL à la place, créer `.env.local` avec :

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/biblio?serverVersion=8.0&charset=utf8mb4"
```

 puis exécuter `php bin/console doctrine:database:create` et la migration.

## Comptes de démonstration

Le chargement des données crée les comptes suivants (mot de passe : `secret123`) :

| Rôle | Email |
|---|---|
| Agent | `agent@biblio.tn` |
| Étudiant | `etudiant1@biblio.tn` … `etudiant5@biblio.tn` |

Le jeu de démonstration contient 5 catégories, 4 éditeurs, 10 auteurs, 13 livres, des réservations, des emprunts en cours, un emprunt en retard et un brouillon de relance.

## Parcours fonctionnel

1. Un étudiant recherche un livre et le réserve (validation CSRF, expiration automatique après 24 h).
2. L’agent bibliothèque valide le prêt physique : un emprunt de 14 jours est créé uniquement à partir d’une réservation active.
3. L’agent enregistre le retour d’un livre et consulte les emprunts en retard.
4. Depuis `/admin/relances`, l’agent lance l’analyse IA, relit/modifie le brouillon, puis le valide ou le rejette.
5. Après validation, le bouton **Envoyer** écrit un fichier `.eml` dans `var/mail` et passe le brouillon au statut `ENVOYEE`.

## Règles métier

- Réservation : uniquement si un exemplaire est disponible ; pas de doublon actif pour le même couple livre/étudiant.
- Expiration : une réservation active de plus de 24 h passe en `ANNULEE` (commande `app:reservations:expirer`).
- Emprunt : réservation active obligatoire, non expirée ; limite de 3 emprunts simultanés par étudiant.
- Retour : `dateRetour` renseignée et statut `RENDU`.
- Relance IA : outils en lecture seule, anti-spam d’une relance par emprunt tous les 3 jours, validation humaine obligatoire avant envoi.

## Agent IA

Le flux est :

```text
Analyse des retards → EmpruntsEnRetardTool (lecture seule)
→ LlmClientInterface (gabarit local ou Ollama)
→ RelanceBrouillon EN_ATTENTE
→ relecture/validation humaine
→ RelanceMailer (fichier .eml dans var/mail)
→ statut ENVOYEE
```

Par défaut, `App\Ai\TemplateLlmClient` est utilisé : l’application fonctionne donc **sans serveur LLM**, sans clé API et sans réseau.

Pour brancher Ollama :

```bash
ollama pull llama3.2
ollama serve
```

Puis remplacer dans `config/services.yaml` :

```yaml
App\Ai\LlmClientInterface: '@App\Ai\OllamaLlmClient'
```

Si Ollama est indisponible ou renvoie une réponse invalide, le gabarit local prend automatiquement le relais.

## Commandes utiles

```bash
# Charger/réinitialiser les données de démonstration
php bin/console app:demo:load

# Expirer les réservations de plus de 24 h
php bin/console app:reservations:expirer

# Valider le schéma Doctrine
php bin/console doctrine:schema:validate

# Voir les routes
php bin/console debug:router
```

## Vérification

Aucun PHPUnit n’est nécessaire dans cette installation hors ligne :

```bash
php scripts/verify_project.php
```

Le script crée une base SQLite temporaire (`var/verify.db`) et vérifie les règles de réservation, d’emprunt, de retour, d’expiration, l’agent IA et l’écriture des messages dans `var/mail`.

Un test HTTP rapide peut être effectué avec le serveur intégré et la page `/admin/relances` : connexion agent → analyses des retards → validation → envoi.

## Sécurité

- Toutes les actions de modification utilisent des jetons CSRF.
- Les routes `/admin/*` exigent `ROLE_AGENT` et `/etudiant/*` exigent `ROLE_ETUDIANT`.
- Les outils IA ne peuvent ni écrire en base ni envoyer de message.
- Les données de la base sont transmises au LLM comme du texte brut (pas d’interprétation comme instructions).
- Twig échappe automatiquement le contenu ; aucun `|raw` n’est utilisé pour les données utilisateur.

## Structure simplifiée

```text
biblio/
├── config/                  # configuration Symfony, sécurité, services IA
├── migrations/              # schéma initial
├── scripts/verify_project.php
├── src/
│   ├── Ai/                  # RelanceAgent, clients LLM, outils en lecture seule
│   ├── Command/             # app:demo:load, app:reservations:expirer
│   ├── Controller/          # Admin, Etudiant, Security
│   ├── Entity/
│   ├── Repository/
│   └── Service/             # métier + RelanceMailer
├── templates/               # interface Twig
└── var/mail/                # relances envoyées (.eml)
```
