<?php

declare(strict_types=1);

use App\Controller\ArticleController;
use App\Controller\CategoryController;
use App\Controller\HomeController;
use App\Database;
use App\NotFoundException;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;
use App\Router;
use Smarty\Smarty;

require __DIR__ . '/../vendor/autoload.php';

$smarty = null;

try {
    $smarty = new Smarty();
    $smarty->setTemplateDir(__DIR__ . '/../templates');
    $smarty->setCompileDir(sys_get_temp_dir());

    $pdo = Database::connect(require __DIR__ . '/../config/database.php');
    $categories = new CategoryRepository($pdo);
    $articles = new ArticleRepository($pdo);

    $home = new HomeController($categories, $smarty);
    $category = new CategoryController($categories, $articles, $smarty);
    $article = new ArticleController($articles, $smarty);

    $router = new Router();
    $router->get('#^/$#', static fn () => $home->index());
    $router->get('#^/categories/0*(?<id>[1-9][0-9]*)/?$#', static fn (string $id) => $category->show($id));
    $router->get('#^/articles/0*(?<id>[1-9][0-9]*)/?$#', static fn (string $id) => $article->show($id));

    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', is_string($path) ? $path : '/');
} catch (NotFoundException $exception) {
    renderError(404, $exception->getMessage(), $smarty);
} catch (InvalidArgumentException $exception) {
    renderError(400, $exception->getMessage(), $smarty);
} catch (Throwable $exception) {
    error_log((string) $exception);
    renderError(500, 'Внутренняя ошибка сервера', $smarty);
}

function renderError(int $status, string $message, ?Smarty $smarty): void
{
    http_response_code($status);

    if ($smarty === null) {
        header('Content-Type: text/plain; charset=UTF-8');
        echo $message;
        return;
    }

    try {
        $smarty->assign([
            'title' => 'Ошибка ' . $status . ' — Блог',
            'status' => $status,
            'message' => $message,
        ]);
        $smarty->display('error.tpl');
    } catch (Throwable $exception) {
        error_log((string) $exception);
        header('Content-Type: text/plain; charset=UTF-8');
        echo 'Ошибка ' . $status;
    }
}
