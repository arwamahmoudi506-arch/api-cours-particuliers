# api-cours-particuliers

## Description

API REST pour publier et trouver des cours particuliers. Un professeur se connecte, reçoit un jeton et publie ses leçons : matière, prix par heure, durée, nombre de places, date de début, en ligne ou en présentiel, et niveaux visés (primaire, collège, lycée…). Tout le monde peut consulter les leçons et les filtrer par matière ; seul le professeur qui a publié une leçon peut la modifier ou la supprimer.

Projet réalisé avec Laravel 13, Sanctum et Pest, sur SQLite.

## Les quatre rôles

| Rôle | Équivalent Mini-CMS | Modèle de ce projet |
|---|---|---|
| Propriétaire | auteur (`User`) | professeur (`User`) |
| Ressource principale | `Post` | `Lecon` (table `lecons`) |
| Ressource parente | `Category` | `Matiere` (table `matieres`) : mathématiques, physique-chimie, anglais, programmation |
| Étiquette | `Tag` | `Niveau` (table `niveaux`) : primaire, collège, lycée, université, adulte |

Colonnes métier d'une leçon : `titre`, `description`, `prix_heure` (décimal, `min:0`), `duree_minutes` (entier, `min:15`), `places` (entier, `min:1`), `date_debut` (date, déclarée dans `casts()`), `en_ligne` (booléen, déclaré dans `casts()`). Les leçons et les niveaux sont reliés par la table pivot `lecon_niveau`.

## Installation

Prérequis : PHP 8.3 ou plus, Composer 2 et Git. Le projet n'a pas de pages : npm n'est pas nécessaire.

### Bash

```bash
git clone https://github.com/arwamahmoudi506-arch/api-cours-particuliers.git
cd api-cours-particuliers
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

### PowerShell

```powershell
git clone https://github.com/arwamahmoudi506-arch/api-cours-particuliers.git
cd api-cours-particuliers
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate:fresh --seed
php artisan test
php artisan serve
```

Si Artisan demande de créer le fichier `database/database.sqlite`, répondez `yes`. L'API répond ensuite sur `http://localhost:8000/api`.

## Comptes de test

Créés par le seeder (`php artisan migrate:fresh --seed`), avec 4 matières, 5 niveaux et 24 leçons :

| Professeur | E-mail | Mot de passe |
|---|---|---|
| Leila Ben Salah | `leila@example.com` | `password` |
| Karim Trabelsi | `karim@example.com` | `password` |

## Endpoints

Toutes les requêtes envoient l'en-tête `Accept: application/json`.

| # | Méthode | URI | Accès | Codes |
|---|---|---|---|---|
| 1 | POST | `/api/login` | public, renvoie un jeton | 201, 422 |
| 2 | POST | `/api/logout` | jeton | 204, 401 |
| 3 | GET | `/api/lecons` | public, paginé (`?per_page=1..50`), filtre `?matiere=<slug>` | 200, 422 |
| 4 | GET | `/api/lecons/{id}` | public | 200, 404 |
| 5 | POST | `/api/lecons` | jeton ; le professeur connecté devient propriétaire ; `niveaux` = tableau d'identifiants | 201, 401, 422 |
| 6 | PUT | `/api/lecons/{id}` | jeton + `LeconPolicy` (propriétaire uniquement) | 200, 401, 403, 404, 422 |
| 7 | DELETE | `/api/lecons/{id}` | jeton + `LeconPolicy` (propriétaire uniquement) | 204, 401, 403, 404 |
| 8 | GET | `/api/matieres` | public, avec `lecons_count` | 200 |
| 9 | GET | `/api/matieres/{id}` | public, avec `lecons_count` | 200, 404 |

Exemple de corps pour créer une leçon :

```json
{
  "matiere_id": 1,
  "titre": "Révisions du brevet",
  "description": "Exercices corrigés sur les fractions.",
  "prix_heure": 25,
  "duree_minutes": 60,
  "places": 4,
  "date_debut": "2026-12-20 14:00:00",
  "en_ligne": true,
  "niveaux": [2, 3]
}
```

## Authentification par jeton

1. `POST /api/login` avec `{"email": "leila@example.com", "password": "password"}`.
2. La réponse (201) contient `token` et `token_type: "Bearer"`.
3. Chaque requête protégée envoie l'en-tête `Authorization: Bearer <token>`.
4. `POST /api/logout` révoque ce jeton : il ne fonctionne plus ensuite (401).

## Codes d'erreur

| Code | Quand |
|---|---|
| 401 Unauthorized | requête protégée sans jeton, ou avec un jeton révoqué |
| 403 Forbidden | modification ou suppression de la leçon d'un autre professeur |
| 404 Not Found | leçon ou matière inexistante |
| 422 Unprocessable Content | données invalides (messages en français dans `errors`), identifiants de connexion incorrects, ou matière inconnue dans `?matiere=` |

## Exemple curl.exe

Dans PowerShell, utilisez `curl.exe` (et non l'alias `curl`) :

```powershell
curl.exe -X POST http://localhost:8000/api/login -H "Accept: application/json" -H "Content-Type: application/json" -d "{\"email\":\"leila@example.com\",\"password\":\"password\"}"

curl.exe -X POST http://localhost:8000/api/lecons -H "Accept: application/json" -H "Content-Type: application/json" -H "Authorization: Bearer <token>" -d "{\"matiere_id\":1,\"titre\":\"Revisions du brevet\",\"description\":\"Exercices corriges.\",\"prix_heure\":25,\"duree_minutes\":60,\"places\":4,\"date_debut\":\"2026-12-20 14:00\",\"niveaux\":[2,3]}"

curl.exe -H "Accept: application/json" "http://localhost:8000/api/lecons?matiere=mathematiques"
```

## Collection Postman

Fichier : [`docs/postman/api-cours-particuliers.postman_collection.json`](docs/postman/api-cours-particuliers.postman_collection.json) (Collection v2.1).

- Variables de collection : `{{base_url}}` (`http://localhost:8000`), `{{token}}` (vide dans le fichier exporté) et `{{lecon_id}}`.
- L'authentification Bearer `{{token}}` est définie sur la collection et héritée par les requêtes protégées.
- Les requêtes de connexion enregistrent le jeton toutes seules (`pm.collectionVariables.set`), et « Créer une leçon » enregistre `lecon_id`.
- Après `php artisan migrate:fresh --seed`, la collection s'exécute de bout en bout dans le Collection Runner : chaque requête vérifie son code (200, 201, 204, 401, 403, 404, 422).

## Choix d'architecture

### Pourquoi la ressource principale appartient-elle à l'utilisateur, et que protège la Policy ?

La leçon est ce que le professeur crée et dont il est responsable : son prix, ses horaires et le nombre de places sont des engagements qu'il prend auprès des élèves. C'est donc elle qui porte `user_id`. `LeconPolicy` empêche un professeur de modifier ou de supprimer la leçon d'un collègue : sans elle, n'importe quel compte connecté pourrait baisser le prix d'un concurrent, changer sa date ou annuler son cours. La modification est vérifiée dans `authorize()` de `UpdateLeconRequest`, donc un professeur refusé reçoit 403 avant toute validation ; la suppression commence par `Gate::authorize('delete', $lecon)`.

### À quel besoin réel d'un utilisateur de l'API répond le filtre ?

Un élève ou un parent cherche presque toujours un cours dans une matière précise : « quels cours de mathématiques sont proposés ? ». `GET /api/lecons?matiere=mathematiques` répond directement à cette question au lieu de parcourir toutes les pages de la liste. Le slug est comparé exactement et validé avec `exists:matieres,slug` : une matière inconnue renvoie 422 avec un message clair plutôt qu'une liste vide trompeuse.

### Quelle requête produirait un problème N+1 sans with(), et comment l'avez-vous évité ?

`GET /api/lecons` : pour chaque leçon de la page, `LeconResource` affiche le nom du professeur, la matière et les niveaux. Sans chargement anticipé, une page de 10 leçons lancerait 1 requête pour la liste plus 3 requêtes par leçon (31 requêtes). `LeconController::index` utilise `Lecon::with('user', 'matiere', 'niveaux')`, ce qui fait 4 requêtes quelle que soit la taille de la page, et `MatiereController::index` compte les leçons avec `withCount('lecons')` dans la même requête. `Model::preventLazyLoading(! app()->isProduction())` dans `AppServiceProvider` lève une erreur en développement et dans les tests si une relation est lue sans avoir été chargée.
