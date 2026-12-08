<?php

ini_set("display_errors", "on");
error_reporting(E_ALL);

const ROOT = __DIR__ . "/..";

include(ROOT . "/model/user.php");
include(ROOT . "/model/creditcard.php");
include(ROOT . "/model/transaction.php");
include(ROOT . "/utils/helpers.php");
include(ROOT . "/utils/database.php");

session_start();

// Input and message variables
$inputs = [];
$errors = $_SESSION["errors"] ?? [];
$messages = $_SESSION["messages"] ?? [];

unset($_SESSION["errors"]);
unset($_SESSION["messages"]);

$page = basename($_SERVER["SCRIPT_FILENAME"]);