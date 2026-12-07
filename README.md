# veterinaire
gestion veterinaire pour un tp sur les besoins fondamentaux d'une application

## Entités et routes

L'application fournit une API CRUD pour les entités du schéma PostgreSQL :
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
