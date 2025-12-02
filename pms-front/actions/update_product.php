<?php

require_once "../core/functions.php";

$id          = $_POST["id"] ?? "";
$name        = $_POST["name"] ?? "";
$price       = $_POST["price"] ?? "";
$quantity    = $_POST["quantity"] ?? "";
$description = $_POST["description"] ?? "";
$image       = $_POST["image"] ?? "";

$products = readData("../data/products.json");

foreach ($products as &$product) {
    if ($product["id"] == $id) {
        $product["name"] = $name;
        $product["price"] = $price;
        $product["quantity"] = $quantity;
        $product["description"] = $description;
        $product["image"] = $image;
        break;
    }
}

writeData("../data/products.json", $products);

setMessage("success", "Product updated successfully");
header("Location: ../views/index.php");
exit;
