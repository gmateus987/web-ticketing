<?php
declare(strict_types=1);
namespace App;

use App\Compartilhado\Infraestrutura\Container;
use App\Compartilhado\Infraestrutura\Router;
use App\Kernel;
use Throwable;

class Bootstrap
{

    private static function getRoutes(): void {
        require_once dirname(__DIR__) . '/config/routes.php';
    }

    public static function run(Request $request, Container $container): void {
        self::getRoutes();
        $version = getenv('APP_VERSION') ?? 'dev';
        $kernel = new Kernel(
            $container,
            fn(Throwable $exception) => self::logError($exception),
            $version
        );

        

        (new Response())->handle(
            $kernel->handle(
                (new Router())->dispatch(
                    $request->getPath(),
                    $request->getMethod()
                )
            )
        )->send();
        
    }
    
    private static function logError(Throwable $exception): void
    {
        $errorLogFolder = getenv('ERROR_FOLDER') ?? '/var/log/error';
        $logFileName = date('Y-m-d') . '-errors.log';
        error_log($exception->getMessage() . PHP_EOL, 3, "{$errorLogFolder}/{$logFileName}");
    }
}
