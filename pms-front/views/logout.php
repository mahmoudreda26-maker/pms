<?php
require_once "../core/functions.php";

session_destroy();

header("Location: ../index.php");
exit;
