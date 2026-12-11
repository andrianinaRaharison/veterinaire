version 1:
 Dans views:
- Créer admin/index.php
- Dans admin/index.php:
    - Afficher la liste des rendez-vous à venir(avec le statut modifiable dans les méthodes)avec les informations suivantes : nom de l'animal, race, poids, nom du propriétaire, date et heure du rendez-vous, nom du vétérinaire, statut du rendez-vous.
    - Insert employé(Receptionniste ou vétérinaire)
    - Afficher la liste des employés avec les informations suivantes : nom, prénom, rôle (réceptionniste ou vétérinaire), email.
    
Ne pas utiliser partials/sidebar.php pour afficher les liens vers les pages admin, mais plutôt créer un menu spécifique pour l'admin dans admin/index.php par exemple. créeer partials/admin_sidebar.php pour le menu admin et l'inclure dans admin/index.php.

- C'est dans le sidebar de l'admin qu'on va mettre les liens vers les pages admin, pas dans le sidebar général.(On verra les liens vers les pages(admin/employes, admin/rendezvous, admin/statut) dans le sidebar de l'admin.)

Base:
- Créer le fichier database/admin.sql pour créer les tables nécessaires à l'administration, notamment la table 'employes' avec les colonnes suivantes : id_employe (clé primaire), nom (texte), prenom (texte), role (texte), email (texte), mot_de_passe (texte).
- Créer la table statut_admin dans admin.sql avec les colonnes suivantes : id_statut_admin (clé primaire), libelle (texte).

Méthodes:
- créer le models AdminModel.php avec les méthodes suivantes :
    - getRendezvous() : retourne la liste des rendez-vous à venir avec les informations nécessaires.
    - addEmploye($nom, $prenom, $role, $email, $mot_de_passe) : ajoute un nouvel employé.
    - updateEmploye($id_employe, $nom, $prenom, $role, $email, $mot_de_passe) : met à jour un employé existant.
    - deleteEmploye($id_employe) : supprime un employé.
    - getEmployes() : retourne la liste des employés avec les informations nécessaires.
    - getStatuts() : retourne la liste des statuts disponibles.
    - updateRendezvousStatut($id_rendezvous, $id_statut) : met à jour le statut d'un rendez-vous existant.
- créer un groupe de routes protégé pour l'administration avec le préfixe '/admin' et les routes suivantes :
    - GET '/rendezvous' : affiche la liste des rendez-vous à venir.
    - POST '/rendezvous/update_statut' : met à jour le statut d'un rendez-vous existant.
    - GET '/employes' : affiche la liste des employés.
    - POST '/employes/add' : ajoute un nouvel employé.
    - POST '/employes/update' : met à jour un employé existant.
    - POST '/employes/delete' : supprime un employé.

Vesrion 1.2:
- pour les bouttons de suppression ajouter un pop-up de validation en JS.Donc créer un fichier public/js/suppression.js et l'inclure dans les pages admin/employes.php et admin/rendezvous.php. Le pop-up doit demander à l'utilisateur de confirmer la suppression avant de soumettre le formulaire.
- dans la liste des rendez-vous ajouter un boutton de suppression pour chaque rendez-vous, qui envoie une requête POST à la route '/admin/rendezvous/delete' avec l'id du rendez-vous à supprimer. Le boutton doit être placé à côté du boutton de modification du statut.ne pas oublier la validation js pour la suppression.
