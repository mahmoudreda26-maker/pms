<?php

require_once "../core/functions.php";
require_once "../core/validations.php";

$name     = $_POST["name"] ?? "";
$email    = $_POST["email"] ?? "";
$password = $_POST["password"] ?? "";
$confirm  = $_POST["confirm_password"] ?? "";

$errors = [];

if($msg = validateRequired($name, "Name")) $errors[] = $msg;
if($msg = validateRequired($email, "Email")) $errors[] = $msg;
if($msg = validateEmail($email)) $errors[] = $msg;
if($msg = validateRequired($password, "Password")) $errors[] = $msg;
if($msg = validatePasswordMatch($password, $confirm)) $errors[] = $msg;

if(!empty($errors)) {
    setMessage("danger", implode("<br>", $errors));
    header("Location: ../views/register.php");
    exit;
}

$users = readData("../data/users.json");

$users[] = [
    "id" => time(),
    "name" => $name,
    "email" => $email,
    "password" => password_hash($password, PASSWORD_DEFAULT)
];

writeData("../data/users.json", $users);

setMessage("success", "Account created successfully!");
header("Location: ../views/login.php");
exit;
