I- rendez-vous
Dans views:
- Créer veterinaire/index.php
- Dans veterinaire/index.php:
    - Afficher la liste des rendez-vous du vétérinaire concerné avec les informations suivantes : nom de l'animal, race, poids, nom du propriétaire, date et heure du rendez-vous.

Base:
- Créer la table 'rendezvous' avec les colonnes suivantes : id_rendezvous (clé primaire), id_veterinaire (clé étrangère vers la table 'veterinaires'), id_animal (clé étrangère vers la table 'animaux'), date_heure (datetime), et statut (texte).
- créer database/rendezvous.sql pour créer la table et insérer des données de test.

méthodes:
- créer le models RendezvousModel.php avec les méthodes suivantes :
    - getRendezvousByVeterinaire($id_veterinaire) : retourne la liste des rendez-vous pour un vétérinaire donné.
    - addRendezvous($id_veterinaire, $id_animal, $date_heure, $statut) : ajoute un nouveau rendez-vous.
    - updateRendezvous($id_rendezvous, $date_heure, $statut) : met à jour un rendez-vous existant.
    - deleteRendezvous($id_rendezvous) : supprime un rendez-vous.
    - juste au cas où on crée aussi la méthode migrerRendezvous($id_rendezvous, $nouveau_id_veterinaire) : change le vétérinaire assigné à un rendez-vous.

routes:
- créer un groupe de routes protégé pour les vétérinaires avec le préfixe '/veterinaire' et les routes suivantes :
    - GET '/rendezvous' : affiche la liste des rendez-vous du vétérinaire connecté.
    - POST '/rendezvous/add' : ajoute un nouveau rendez-vous.
    - POST '/rendezvous/update' : met à jour un rendez-vous existant.
    - POST '/rendezvous/delete' : supprime un rendez-vous.
    - POST '/rendezvous/migrer' : change le vétérinaire assigné à un rendez-vous.

 rendez-vous 2:
- Créer une table statut dans rendezvous.sql avec les colonnes suivantes : id_statut (clé primaire), nom_statut (texte).
- liée la table 'rendezvous' à la table 'statut' avec une clé étrangère id_statut.


rendez-vous 3.2: A faire
- dans  partials/sidebar.php enlevé la section <?php if ($isVeterinarian): ?> Pour éviter les erreurs futurs et sécurité.On va tout de suite dirigé les vétérinaire vers veterinaire/index.php
- dans veterinaire/index.php, ajouter un formulaire pour filtrer les rendez-vous par date.



