<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's route middleware.
     *
     * @var array
     * @deprecated Register middleware in bootstrap/app.php for Laravel 11+
     */
    protected $routeMiddleware = [];

    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\DomainVerify::class,
        ],
    ];

}
