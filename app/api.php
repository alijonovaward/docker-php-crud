<?php
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'GET') {
    $result = $conn->query("SELECT * FROM products");
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
}

if ($method == 'POST') {
    $name = $_POST['name'];
    $conn->query("INSERT INTO products (name) VALUES ('$name')");
    echo "Created";
}

if ($method == 'DELETE') {
    $id = $_GET['id'];
    $conn->query("DELETE FROM products WHERE id=$id");
    echo "Deleted";
}