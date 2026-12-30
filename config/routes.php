<?php
/**
 * Routes configuration for Punjabi Gharana.
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    // Admin panel routes
    $routes->prefix('Admin', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Dashboard', 'action' => 'index']);
        $builder->connect('/login', ['controller' => 'Auth', 'action' => 'login']);
        $builder->connect('/logout', ['controller' => 'Auth', 'action' => 'logout']);
        $builder->connect('/account', ['controller' => 'Auth', 'action' => 'account']);
        $builder->fallbacks(DashedRoute::class);
    });

    // Public frontend routes
    $routes->scope('/', function (RouteBuilder $builder): void {
        $builder->connect('/', ['controller' => 'Pages', 'action' => 'home']);
        $builder->connect('/index.html', ['controller' => 'Pages', 'action' => 'home']);

        $builder->connect('/about-us', ['controller' => 'Pages', 'action' => 'about']);
        $builder->connect('/about-us.html', ['controller' => 'Pages', 'action' => 'about']);
        $builder->connect('/contact-us', ['controller' => 'Pages', 'action' => 'contact']);
        $builder->connect('/contact-us.html', ['controller' => 'Pages', 'action' => 'contact']);

        $builder->connect('/enquiry', ['controller' => 'Enquiries', 'action' => 'submit']);
        $builder->connect('/enquiry.php', ['controller' => 'Enquiries', 'action' => 'submit']);

        // Dynamic collection & legacy slug routes (supports both /slug and /slug.html)
        $builder->connect('/{slug}', ['controller' => 'Collections', 'action' => 'view'])
            ->setPass(['slug'])
            ->setPatterns(['slug' => '[a-z0-9-]+(?:\.html)?']);

        $builder->fallbacks();
    });
};
