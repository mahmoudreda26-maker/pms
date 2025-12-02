<?php

session_start();

function readData($file) {
    if(!file_exists($file)) return [];
    $data = file_get_contents($file);
    return json_decode($data, true) ?? [];
}

function writeData($file, $data) {
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

function setMessage($type, $msg) {
    $_SESSION['message'] = [
        "type" => $type,
        "msg"  => $msg
    ];
}

function showMessage() {
    if(isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $msg  = $_SESSION['message']['msg'];

        echo "<div class='alert alert-$type'>$msg</div>";

        unset($_SESSION['message']);
    }
}

function isLogged() {
    return isset($_SESSION['user']);
}

function requireLogin() {
    if(!isLogged()) {
        header("Location: /views/login.php");
        exit;
    }
}
