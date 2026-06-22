<?php
namespace App;
use App\database;
class myApp
{
    private static database $db;
    public function __construct(protected router $Routers, protected array $method, protected Config $config)
    {
        static::$db = new database($config->db);
    }

    public static function DB()
    {
        return self::$db;

    }

    public function run()
    {
        try {
            echo $this->Routers->resolve(
                $this->method['uri'],
                strtolower(
                    $this->method['req']
                )
            );
        } catch (RouteNotFoundException) {
            //header("HTTP/1.0 404 Not Found");
            http_response_code(404);
            echo View::make('Errors/404')->render();
        }

    }
}