<?php

require_once "../core/functions.php";

$name    = $_POST["name"];
$phone   = $_POST["phone"];
$address = $_POST["address"];

if (empty($_SESSION["cart"])) {
    setMessage("danger", "Your cart is empty!");
    header("Location: ../views/cart.php");
    exit;
}

$total = 0;
foreach ($_SESSION["cart"] as $item) {
    $total += $item["price"];
}

$order = [
    "id"      => time(),
    "name"    => $name,
    "phone"   => $phone,
    "address" => $address,
    "total"   => $total,
    "items"   => $_SESSION["cart"],
    "date"    => date("Y-m-d H:i:s")
];

$orders = readData("../data/orders.json");
$orders[] = $order;

writeData("../data/orders.json", $orders);

// clear cart
unset($_SESSION["cart"]);

setMessage("success", "Order completed!");
header("Location: ../views/index.php");
exit;
