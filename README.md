# veterinaire
gestion veterinaire pour un tp sur les besoins fondamentaux d'une application

## Entités et routes

L'application fournit une API CRUD pour les entités du schéma SQLite :
`personnes`, `races`, `animaux`, `proprietaires`, `proprietaire-animaux`,
`contacts-urgence` et `veterinaires`.

Pour chaque collection sous `/api`, les routes disponibles sont `GET` et `POST`.
Les routes `/api/{collection}/{id}` acceptent `GET`, `PUT` et `DELETE`.
Les corps de requête de création et de modification sont des objets JSON.
Les mots de passe des personnes sont hachés avant stockage et ne sont jamais
retournés par l'API.

La liste HTML des animaux est disponible à `/` et `/animaux`. Elle affiche la
race, les poids, les propriétaires et les contacts d'urgence lorsqu'ils sont
renseignés.

La page de connexion est disponible à `/connexion` (GET pour afficher le
formulaire, POST pour se connecter). Les mots de passe sont vérifiés avec
`password_verify`. Chaque personne référence un rôle de la table `role` via
`id_role`; la page d'accueil affiche le rôle de la session connectée.
Pour les données de démonstration, le compte `veterinarian@veto.mg` utilise le
mot de passe `password`.

## Middlewares

Flight applique `SecurityHeadersMiddleware` à toutes les routes. Les
middlewares d'authentification et de rôle sont disponibles, mais ne sont pas
encore attachés aux routes :

- `AuthenticationMiddleware` lit l'utilisateur dans
  `$_SESSION['auth']['user']`, exige un `id_personne` positif et le rend
  disponible via `$app->get('auth.user')`.
- `RoleMiddleware` vérifie que l'utilisateur courant possède au moins un des
  rôles autorisés passés à son constructeur. Les libellés de rôles sont
  comparés strictement.

La session doit contenir l'identifiant et la liste des rôles de l'utilisateur,
par exemple `['id_personne' => 1, 'roles' => ['admin']]`.
`AuthenticationMiddleware` devra précéder `RoleMiddleware` lorsqu'une route
devra être protégée.

## Base de données

L'application utilise SQLite avec le fichier `database/veterinaire.sqlite`.
Pour initialiser une nouvelle base, exécutez à la racine du projet :

```bash
sqlite3 database/veterinaire.sqlite < database/schema.sql
sqlite3 database/veterinaire.sqlite < database/data.sql
```

Pour une base existante créée avant l'ajout du lien personne-rôle, appliquez
une seule fois la migration :

```bash
sqlite3 database/veterinaire.sqlite < database/migrations/20261208_add_personne_role.sql
```

Cette migration attribue le rôle `Veterinaire` aux personnes présentes dans la
table `veterinaire` et `Visiteur` aux autres comptes existants.
Le schéma et les données de démonstration sont conservés dans `database/`.
L'extension PHP `pdo_sqlite` est requise.
