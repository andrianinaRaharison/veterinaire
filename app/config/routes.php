<?php

use app\controllers\ApiExampleController;
use app\controllers\AdminController;
use app\controllers\AnimalController;
use app\controllers\AuthenticationController;
use app\controllers\ClientController;
use app\controllers\ContactUrgenceController;
use app\controllers\PersonneController;
use app\controllers\ProprietaireAnimalController;
use app\controllers\ProprietaireController;
use app\controllers\RaceController;
use app\controllers\ReceptionnisteController;
use app\controllers\RendezvousController;
use app\middlewares\AuthenticationMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\controllers\VeterinaireController;
use app\controllers\UserPreferencesController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */
 
// This wraps all routes in the group with the SecurityHeadersMiddleware
$router->group('', function(Router $router) use ($app) {

	$router->get('/', [ AnimalController::class, 'pageIndex' ]);
	$router->get('/animaux', [ AnimalController::class, 'pageIndex' ]);
	$router->get('/animaux/@id:[0-9]+', [ AnimalController::class, 'pageShow' ]);
	$router->get('/connexion', [ AuthenticationController::class, 'pageLogin' ]);
	$router->post('/connexion', [ AuthenticationController::class, 'login' ]);
	$router->post('/deconnexion', [ AuthenticationController::class, 'logout' ]);

	$router->group('/espace-client', function(Router $router) {
		$router->get('', [ ClientController::class, 'index' ]);
		$router->get('/parametres', [ ClientController::class, 'settings' ]);
		$router->post('/parametres/profil', [ ClientController::class, 'updateProfile' ]);
		$router->post('/parametres/mot-de-passe', [ ClientController::class, 'changePassword' ]);
	}, [
		AuthenticationMiddleware::class,
		new RoleMiddleware($app, ['Visiteur']),
	]);

	$router->group('/preferences', function(Router $router) {
		$router->get('', [ UserPreferencesController::class, 'index' ]);
		$router->post('', [ UserPreferencesController::class, 'update' ]);
	}, [
		AuthenticationMiddleware::class,
	]);

	$router->group('/veterinaire', function(Router $router) {
		$router->get('/rendezvous', [ RendezvousController::class, 'index' ]);
		$router->post('/rendezvous', [ RendezvousController::class, 'index' ]);
		$router->post('/rendezvous/add', [ RendezvousController::class, 'add' ]);
		$router->post('/rendezvous/update', [ RendezvousController::class, 'update' ]);
		$router->post('/rendezvous/delete', [ RendezvousController::class, 'delete' ]);
		$router->post('/rendezvous/migrer', [ RendezvousController::class, 'migrer' ]);
	}, [
		AuthenticationMiddleware::class,
		new RoleMiddleware($app, ['Veterinaire']),
	]);

	$router->group('/receptionniste', function(Router $router) {
		$router->get('/inscription', [ ReceptionnisteController::class, 'index' ]);
		$router->post('/inscription', [ ReceptionnisteController::class, 'store' ]);
	}, [
		AuthenticationMiddleware::class,
		new RoleMiddleware($app, ['Receptionniste']),
	]);
	$router->group('/admin', function(Router $router) {
		$router->get('/dashboard', [ AdminController::class, 'dashboard' ]);
		$router->get('/rendezvous', [ AdminController::class, 'rendezvous' ]);
		$router->get('/rendezvous/retard', [ AdminController::class, 'rendezvousEnRetard' ]);
		$router->get('/statut', [ AdminController::class, 'statuts' ]);
		$router->post('/rendezvous/update_statut', [ AdminController::class, 'updateStatut' ]);
		$router->post('/rendezvous/delete', [ AdminController::class, 'deleteRendezvous' ]);
		$router->get('/employes', [ AdminController::class, 'employes' ]);
		$router->post('/employes/add', [ AdminController::class, 'addEmploye' ]);
		$router->post('/employes/update', [ AdminController::class, 'updateEmploye' ]);
		$router->post('/employes/delete', [ AdminController::class, 'deleteEmploye' ]);
		$router->get('/corbeille', [ AdminController::class, 'corbeille' ]);
		$router->post('/corbeille/restaurer', [ AdminController::class, 'restoreTrashItem' ]);
		$router->post('/corbeille/supprimer', [ AdminController::class, 'permanentlyDeleteTrashItem' ]);
	}, [
		AuthenticationMiddleware::class,
		new RoleMiddleware($app, ['admin']),
	]);

	$router->group('/api', function(Router $router) {
		$router->get('/users', [ ApiExampleController::class, 'getUsers' ]);
		$router->get('/animaux', [ AnimalController::class, 'index' ]);
		$router->post('/animaux', [ AnimalController::class, 'store' ]);
		$router->get('/animaux/@id:[0-9]+', [ AnimalController::class, 'show' ]);
		$router->put('/animaux/@id:[0-9]+', [ AnimalController::class, 'update' ]);

		$entities = [
			'/personnes' => PersonneController::class,
			'/races' => RaceController::class,
			'/proprietaires' => ProprietaireController::class,
			'/proprietaire-animaux' => ProprietaireAnimalController::class,
			'/contacts-urgence' => ContactUrgenceController::class,
			'/veterinaires' => VeterinaireController::class,
		];

		foreach ($entities as $path => $controller) {
			$router->get($path, [ $controller, 'index' ]);
			$router->post($path, [ $controller, 'store' ]);
			$router->get($path . '/@id:[0-9]+', [ $controller, 'show' ]);
			$router->put($path . '/@id:[0-9]+', [ $controller, 'update' ]);
		}
	});

	$router->group('/api', function(Router $router) {
		$router->delete('/animaux/@id:[0-9]+', [ AnimalController::class, 'destroy' ]);

		$entities = [
			'/personnes' => PersonneController::class,
			'/races' => RaceController::class,
			'/proprietaires' => ProprietaireController::class,
			'/proprietaire-animaux' => ProprietaireAnimalController::class,
			'/contacts-urgence' => ContactUrgenceController::class,
			'/veterinaires' => VeterinaireController::class,
		];
		foreach ($entities as $path => $controller) {
			$router->delete($path . '/@id:[0-9]+', [ $controller, 'destroy' ]);
		}
	}, [
		AuthenticationMiddleware::class,
		new RoleMiddleware($app, ['admin']),
	]);
	
}, [ SecurityHeadersMiddleware::class ]);