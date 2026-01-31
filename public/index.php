
<?php
// This file is the FRONT CONTROLLER.
// Every request comes here first.

require '../vendor/autoload.php';
require '../app/config/db.php';
// Load MVC files
require '../app/models/Product.php';
require '../app/controllers/ProductController.php';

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
// Create ProductController and inject model + view
$controller = new ProductController($model, $view);

// Get page name from URL
$page=$_GET['page'] ?? 'index';

switch ($page) {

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
