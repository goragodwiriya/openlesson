<?php

use App\Application;
use App\Cache\FileCache;
use App\Docs\DocumentRepository;
use App\Http\Request;
use App\Rendering\MarkdownRenderer;
use App\Support\View;

autoload();

$request = Request::fromGlobals();
$cache = new FileCache();
$renderer = new MarkdownRenderer();
$documents = new DocumentRepository($cache, $renderer);
$view = new View(__DIR__.'/templates');
$app = new Application($documents, $view);
$response = $app->handle($request);
$response->send();

function autoload()
{
    $autoloadPath = __DIR__.'/vendor/autoload.php';
    if (!is_file($autoloadPath)) {
        http_response_code(500);
        echo 'Dependencies missing. Please run composer install.';
        exit;
    }

    require $autoloadPath;
}
