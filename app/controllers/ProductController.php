<?php
class ProductController{ //controller class

    private $product; //product model, database helper
    private $view; //view engine, html page maker

    function __construct($product,$view){ //constructor 
        $this->product=$product; //receives Product model object (DB handler)
        $this->view=$view; //receives View object (HTML renderer)
    } 

    function index(){ //READ (R)
        $products=$this->product->all(); //controller asks model to give it ALL products from DB and store in $products
        echo $this->view->make('products.index',['products'=>$products]); //sends $products to view for display
    }

    public function search() //SEARCH
    {
        $keyword = $_GET['q'] ?? ''; //reads searched word
        $results = $this->product->search($keyword); // controller asks model to search products
        echo $this->view->make( // sends search results to view
            'products.search_results',
            ['results' => $results]
        );
    }

    function create(){ //CREATE FORM
        echo $this->view->make('products.create'); //when user clicks add product, loads add product HTML form
    }

    function store(){ //CREATE (C)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { // ensure form is submitted using POST method
            return;
        }
        $this->product->create( //sends data to model, model inserts data into DB
            $_POST['name'] ?? '',
            $_POST['category'] ?? '',
            $_POST['price'] ?? 0,
            $_POST['quantity'] ?? 0,
            $_POST['description'] ?? ''
        );
        header("Location: index.php"); //redirect user back to product list
        exit;
    }

    function edit($id){ //EDIT FORM
        $product = $this->product->find($id); //controller makes model to get product by ID
        echo $this->view->make('products.edit', ['product' => $product]); //send product data to edit form view
    }

    function update($id){ //UPDATE (U)
        if ($_SERVER['REQUEST_METHOD']!== 'POST'){ //ensue fom is submited using POST method
            return;
        }
        $this->product->update( //controller sends updated data to model
            $id,
            $_POST['name'] ?? '',
            $_POST['category'] ?? '',
            $_POST['price'] ?? 0,
            $_POST['quantity'] ?? 0,
            $_POST['description'] ?? ''
        );
        header("Location: index.php");
        exit;
    }

    public function delete(){ //DELETE (D)
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { // delete only allowed via POST request
            $id = $_POST['id']; //get product id from form
            $this->product->delete($id); //controller aks model to delete prodct
            header("Location: index.php"); 
            exit;
        }
    }
}
?>
