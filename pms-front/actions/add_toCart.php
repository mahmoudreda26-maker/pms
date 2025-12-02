<?php

require_once "../core/functions.php";

$id = $_GET["id"] ?? "";

$products = readData("../data/products.json");

foreach ($products as $p) {
    if ($p["id"] == $id) {
        $_SESSION["cart"][] = $p;
        break;
    }
}

setMessage("success", "Added to cart");
header("Location: ../index.php");
exit;
