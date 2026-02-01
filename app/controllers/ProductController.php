<?php
class ProductController {

    private $product;
    private $view;

    function __construct($product, $view){
        $this->product = $product;
        $this->view = $view;
    }

    function index(){
        $products = $this->product->all();
        echo $this->view->make('products.index', ['products' => $products]);
    }

    public function search(){
        $keyword = $_GET['q'] ?? '';
        $results = $this->product->search($keyword);
        echo $this->view->make('products.search_results', ['results' => $results]);
    }

    function create(){
        echo $this->view->make('products.create');
    }

    function store(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            die('Invalid CSRF token');
        }

        $name = ValidationHelper::validateName($_POST['name'] ?? '');
        $category = ValidationHelper::validateName($_POST['category'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $quantity = trim($_POST['quantity'] ?? '');
        $description = ValidationHelper::validateName($_POST['description'] ?? '');

        $errors = [];

        if ($name === '') {
            $errors[] = "Product name is required";
        }
        if (strlen($name) > 100) {
            $errors[] = "Product name cannot exceed 100 characters";
        }

        if ($category === '') {
            $errors[] = "Category is required";
        }
        if (!preg_match("/^[a-zA-Z0-9\s\-]+$/", $category)) {
            $errors[] = "Category may only contain letters, numbers, spaces, and hyphens.";
        }

        if (!is_numeric($price) || $price < 0) {
            $errors[] = "Price must be a positive number";
        }

        if (!ctype_digit((string)$quantity) || $quantity < 0) {
            $errors[] = "Quantity must be a positive integer";
        }

        if (strlen($description) > 500) {
            $errors[] = "Description cannot exceed 500 characters.";
        }

        if (!empty($errors)) {
            echo $this->view->make('products.create', ['errors' => $errors]);
            return;
        }

        $price = (float)$price;
        $quantity = (int)$quantity;

        $this->product->create($name, $category, $price, $quantity, $description);

        header("Location: index.php");
        exit;
    }

    function edit($id){
        $product = $this->product->find($id);
        echo $this->view->make('products.edit', ['product' => $product]);
    }

    function update($id){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST'){
            return;
        }

        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')){
            die('Invalid CSRF token');
        }

        if (!ctype_digit((string)$id)){
            header("Location:index.php");
            exit;
        }

        $name = ValidationHelper::validateName($_POST['name'] ?? '');
        $category = ValidationHelper::validateName($_POST['category'] ?? '');
        $price = trim($_POST['price'] ?? '');
        $quantity = $_POST['quantity'] ?? '';
        $description = ValidationHelper::validateName($_POST['description'] ?? '');

        $errors = [];

        if ($name === '') {
            $errors[] = "Product name is required";
        }
        if (strlen($name) > 100) {
            $errors[] = "Product name cannot exceed 100 characters";
        }

        if ($category === '') {
            $errors[] = "Category is required";
        }
        if (!preg_match("/^[a-zA-Z0-9\s\-]+$/", $category)) {
            $errors[] = "Category may only contain letters, numbers, spaces, and hyphens.";
        }

        if (!is_numeric($price) || $price < 0) {
            $errors[] = "Price must be a positive number";
        }


        if (!ctype_digit((string)$quantity) || $quantity < 0) {
            $errors[] = "Quantity must be a positive integer";
        }

        if (strlen($description) > 500) {
            $errors[] = "Description cannot exceed 500 characters.";
        }

        if (!empty($errors)) {
            $product = $this->product->find($id);
            echo $this->view->make('products.edit', [
                'product' => $product,
                'errors' => $errors
            ]);
            return;
        }

        $price = (float)$price;
        $quantity = (int)$quantity;

        $this->product->update($id, $name, $category, $price, $quantity, $description);
        header("Location: index.php");
        exit;
    }

    public function delete(){
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
            die('Invalid CSRF token');
        }

        $id = $_POST['id'] ?? '';

        if (!ctype_digit((string)$id)) {
            header("Location: index.php");
            exit;
        }

        $this->product->delete($id);
        header("Location: index.php");
        exit;
    }

}
?>
