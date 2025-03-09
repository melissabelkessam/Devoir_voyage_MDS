<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    /*
     * Définit la classe de route par défaut
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Route vers la page d'accueil
         */
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        /*
         * Routes pour l'authentification (login, register, logout)
         */
        $builder->connect('/users/login', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/users/register', ['controller' => 'Users', 'action' => 'register']); 
        $builder->connect('/users/logout', ['controller' => 'Users', 'action' => 'logout']); // 
        
                /*
         * Route pour afficher les voyages planifiés (Trips)
         */
        $builder->connect('/trips', ['controller' => 'Trips', 'action' => 'index']);
        /*
         * Routes pour les pages CakePHP
         */
        $builder->connect('/pages/*', ['controller' => 'Pages', 'action' => 'display']); 

        /*
         * Routes automatiques pour tous les contrôleurs
         */
        $builder->fallbacks();
    });

    /*
     * Autres groupes de routes (ex: API) si nécessaire
     */
};
