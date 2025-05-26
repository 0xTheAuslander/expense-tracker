<?php

declare(strict_types = 1);

namespace App\Core;

use App\Exceptions\RouteNotFoundException;


class App
{
    private static DB $db;

    public function __construct(protected Router $router, protected array $request, protected Config $config)
    {
        static::$db = new DB($config->db ?? []);
    }

    public static function db(): DB
    {
        return static::$db;
    }

    // run() calls the router to resolve the route for the incoming request.
    public function run()
    {
        try {
            // Resolve route → call controller → get string output
            echo $this->router->resolve(
                $this->request['uri'], 
                strtolower($this->request['method'])
            );
        } catch (RouteNotFoundException) {
            http_response_code(404);

            echo View::make('error/404');
        }
    }
}
