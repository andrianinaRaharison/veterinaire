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
use app\api\v1\RendezvousController as ApiRendezvousController;
use app\middlewares\AuthenticationMiddleware;
use app\middlewares\RoleMiddleware;
use app\middlewares\SecurityHeadersMiddleware;
use app\controllers\VeterinaireController;
use flight\Engine;
use flight\net\Router;

/** 
 * @var Router $router 
 * @var Engine $app
 */
$router->group('', function(Router $router) use ($app) {

    $router->group('/api/v1', function(Router $router) {
        $router->get('/rendezvous', [ ApiRendezvousController::class, 'index' ]);
        $router->post('/rendezvous', [ ApiRendezvousController::class, 'store' ]);
        $router->get('/rendezvous/@id:[0-9]+', [ ApiRendezvousController::class, 'show' ]);
        $router->put('/rendezvous/@id:[0-9]+', [ ApiRendezvousController::class, 'update' ]);
        $router->delete('/rendezvous/@id:[0-9]+', [ ApiRendezvousController::class, 'destroy' ]);
	});
    
    Flight::map('notFound', function () {
    if (str_starts_with(Flight::request()->url, '/api')) {
        Reponse::erreur('Route introuvable', 404);
    } else {
        // page 404 HTML existante
    }
    });



});