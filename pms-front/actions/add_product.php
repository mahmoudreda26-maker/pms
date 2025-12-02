<?php

require_once "../core/functions.php";

$name        = $_POST["name"] ?? "";
$price       = $_POST["price"] ?? "";
$quantity    = $_POST["quantity"] ?? "";
$description = $_POST["description"] ?? "";
$image       = $_POST["image"] ?? "";

if (empty($name) || empty($price) || empty($quantity)) {
    setMessage("danger", "Please fill all required fields");
    header("Location: ../views/add_product.php");
    exit;
}

$products = readData("../data/products.json");

$products[] = [
    "id"          => time(),
    "name"        => $name,
    "price"       => (float)$price,
    "quantity"    => (int)$quantity,
    "description" => $description,
    "image"       => $image
];

writeData("../data/products.json", $products);

setMessage("success", "Product added successfully");
header("Location: ../views/index.php");
exit;
