<?php

require_once "../inc/functions.php";

$id = $_GET["id"] ?? "";

$products = readData("../data/products.json");

$products = array_filter($products, function($p) use ($id) {
    return $p["id"] != $id;
});

writeData("../data/products.json", $products);

setMessage("success", "Product deleted successfully");
header("Location: ../views/index.php");
exit;
