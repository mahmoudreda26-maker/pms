<?php

require_once "../core/functions.php";

$email    = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";

$users = readData("../data/users.json");

$found = false;

foreach($users as $user) {
    if($user["email"] === $email && password_verify($password, $user["password"])) {
        $_SESSION["user"] = [
            "id" => $user["id"],
            "name" => $user["name"],
            "email" => $user["email"]
        ];
        $found = true;
        break;
    }
}

if(!$found) {
    setMessage("danger", "Invalid email or password");
    header("Location: ../views/login.php");
    exit;
}

setMessage("success", "Logged in successfully!");
header("Location: ../about.php");
exit;
