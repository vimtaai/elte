<?php

const ROOT = __DIR__ . "/..";

include(ROOT . "/model/post.php");
include(ROOT . "/model/user.php");
include(ROOT . "/utils/database.php");
include(ROOT . "/utils/helpers.php");

session_start();

// Input and message variables
$inputs = [];
$errors = $_SESSION["errors"] ?? [];
$messages = $_SESSION["messages"] ?? [];
$_SESSION["errors"] = [];
$_SESSION["messages"] = [];

$page = basename($_SERVER["SCRIPT_FILENAME"]);
