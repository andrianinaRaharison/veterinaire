# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | andrianinaRaharison |
| ETU 1 (numéro étudiant du membre 1) | 3950 |
| Membre 2 (nom, prénom) | toky10112005 |
| ETU 2 (numéro étudiant du membre 2) | 4307 |
| Contexte choisi (gargote, papeterie, autre) | veterinaire |
| Nom du projet | veterinaire |
| Adresse du dépôt Git | https://github.com/andrianinaRaharison/veterinaire |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | À faire | 07/12/2026 |
| 2 | Environnement installé | À faire | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | À faire | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 08/12/2026 |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** en charge par le membre 1 

**Difficultés rencontrées :** aucune

---

## Étape 2 : Environnement

- [x] PHP installé (version :php 8.3)
- [x] Composer installé (version : composer 2.7)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** aucune

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : minimal / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
1. Le navigateur envoie une requête HTTP vers le serveur.
2. Flight intercepte la requête et la route vers la fonction appropriée.
3. La fonction renvoie une réponse qui est affichée dans le navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Receptionniste | Veterinaire | admin |
|---|---|---|---|---|
| Voir les pages et API non protégées | Oui (accès public) | Oui (accès public) | Oui (accès public) | Oui (accès public) |
| Se connecter et se déconnecter | Oui (avec un compte) | Oui (avec un compte) | Oui | Oui |
| Consulter, créer, modifier et supprimer ses rendez-vous attribués | Non | Non | Oui | Non |
| Réattribuer un rendez-vous qui lui est attribué | Non | Non | Oui | Non |

Les autres pages et API ne sont pas encore limitées par rôle. Les rôles `Receptionniste` et `admin` existent dans les données, mais leurs droits spécifiques ne sont pas implémentés.

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Middleware et contrôle des rôles | Le middleware d’authentification lit l’utilisateur en session et refuse l’accès sans session (401).<br>Le middleware de rôle vérifie la présence d’un rôle autorisé et refuse l’accès sinon (403).<br>Le groupe des rendez-vous applique les deux contrôles, puis vérifie aussi l’affectation du rendez-vous. | `app/middlewares/AuthenticationMiddleware.php`, `app/middlewares/RoleMiddleware.php`, `app/config/routes.php` |
| Mots de passe et sessions | Les mots de passe sont hachés avec `password_hash` et vérifiés avec `password_verify`.<br>La session utilise des cookies HttpOnly et SameSite, et son identifiant est renouvelé à la connexion.<br>Les formulaires de déconnexion et de rendez-vous vérifient un jeton CSRF. | `app/models/PersonneModel.php`, `app/utils/AuthSession.php`, `app/controllers/AuthenticationController.php` |
| Rendez-vous et clés étrangères SQLite | Un rendez-vous référence un vétérinaire, un animal et un statut par leurs identifiants.<br>Le modèle joint la table `statut` pour afficher son libellé et valide l’identifiant reçu.<br>La migration conserve les rendez-vous et leurs statuts lors de la normalisation de l’ancienne table. | `database/rendezvous.sql`, `database/migrations/20261208_normalize_rendezvous_status.sql`, `app/models/RendezvousModel.php` |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

Vérification des contrôles d'accès : sans connexion, l'accès aux rendez-vous vétérinaires est refusé (HTTP 401) ; avec une session d'un rôle autre que « Veterinaire », il est refusé (HTTP 403). La connexion vérifie le mot de passe haché et renouvelle l'identifiant de session ; la déconnexion exige un jeton CSRF valide.

Limite constatée : les routes `/api/...` ne sont pas protégées par les middlewares d'authentification et de rôle. Changer l'identifiant d'un animal sur ces routes n'est donc pas bloqué par l'authentification actuelle ; le contrôle des droits sur ces ressources reste à mettre en place.

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
