
<?php
// This file is the FRONT CONTROLLER.
// Every request comes here first.

session_start();

// Prevent browser caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

//  CSRF TOKEN (GENERATED ONCE PER SESSION)
if (!isset($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32)); 
}

require '../vendor/autoload.php';
require '../app/config/db.php';
// Load MVC files
require '../app/models/Product.php';
require '../app/controllers/ProductController.php';
require '../app/models/User.php';
require '../app/controllers/AuthController.php';
require '../app/helpers/ValidationHelper.php';

use Illuminate\View\Factory;
use Illuminate\View\FileViewFinder;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Events\Dispatcher;
use Illuminate\View\Engines\EngineResolver;
use Illuminate\View\Engines\CompilerEngine;
use Illuminate\View\Compilers\BladeCompiler;

// Paths
$viewsPath = [__DIR__ . '/../app/views'];
$cachePath = __DIR__ . '/../cache/views';

$filesystem = new Filesystem();
$bladeCompiler = new BladeCompiler($filesystem, $cachePath);
$resolver = new EngineResolver();
$resolver->register('blade', function () use ($bladeCompiler) {
    return new CompilerEngine($bladeCompiler);
});
$finder = new FileViewFinder($filesystem, $viewsPath);
$view = new Factory($resolver, $finder, new Dispatcher());


//Create model and controllers
// Create Product model and inject DB connection
$model = new Product($conn);
$userModel = new User($conn);

// Create ProductController and inject model + view
$controller = new ProductController($model, $view);
$authController = new AuthController($userModel, $view);

// Get page name from URL
$page=$_GET['page'] ?? 'index';

// Auth Guard
$publicPages = ['login', 'register', 'auth_login', 'auth_register'];

// If user is not logged in and tries to access a protected page, redirect to login
if (!isset($_SESSION['user_id']) && !in_array($page, $publicPages)) {
    header('Location: index.php?page=login');
    exit;
}

// If user is logged in and tries to access login or register page, redirect to index
if (isset($_SESSION['user_id']) && in_array($page, ['login', 'register'])) {
    header('Location: index.php?page=index');
    exit;
}

switch ($page) {

    // Auth Routes
    case 'login':
        echo $authController->loginForm();
        break;

    case 'register':
        echo $authController->registerForm();
        break;

    case 'auth_login':
        echo $authController->login($_POST);
        break;

    case 'auth_register':
        echo $authController->register($_POST);
        break;

    case 'logout':
        $authController->logout();
        break;

    case 'create':
        //show add product form
        $controller->create();
        break;

    case 'store':
        //handle add product form submission
        $controller->store();
        break;

    case 'edit':
        // Show edit form (only if ID exists)
        $id = $_GET['id'] ?? null;
        if ($id !== null) {
            $controller->edit($id);
        } else {
            $controller->index();
        }
        break;

    case 'update':
        // Handle edit form submission
        $id = $_GET['id'] ?? null;
        if ($id !== null) {
            $controller->update($id);
        } else {
            $controller->index();
        }
        break;

    case 'delete':
        // Handle delete (POST only, validated in controller)
        $controller->delete();
        break;

    case 'search':
        //product search
        $controller->search();
        break;

    default:
    //shows product lsti
        $controller->index();
}
?>
