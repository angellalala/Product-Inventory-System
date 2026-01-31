<?php

class Product {

    private $conn; //stored database cnonection

    function __construct($db){ //constructer
        $this->conn = $db;
    }

    function all(){ //READ ALL RECORDS
        $stmt = $this->conn->prepare("SELECT * FROM products"); 
        $stmt->execute();
        return $stmt->get_result(); //returns result set, multiple rows
    }

    public function search($keyword) //SEARCH products by name or category
    {
        $sql = "SELECT * FROM products 
                WHERE name LIKE ? OR category LIKE ?";
        $stmt = $this->conn->prepare($sql);

        $search = "%$keyword%";
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();

        return $stmt->get_result(); //returns matched product
    }

    function find($id){ //READ one record
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $id); //i=integer
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc(); //gets single row
    }

    function create($name, $category, $price, $quantity, $description){ //CREATE, add a new product
        $stmt = $this->conn->prepare(
            "INSERT INTO products (name, category, price, quantity, description) VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssdis", $name, $category, $price, $quantity, $description);
        return $stmt->execute(); //returns true or false
    }

    function update($id, $name, $category, $price, $quantity, $description){ //UPDATE
        $stmt = $this->conn->prepare(
            "UPDATE products SET name=?, category=?, price=?, quantity=?, description=? WHERE id=?"
        );
        $stmt->bind_param("ssdisi", $name, $category, $price, $quantity, $description, $id);
        return $stmt->execute();
    }

    function delete($id){ //DELETE
        $stmt = $this->conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}

