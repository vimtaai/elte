<?php

const ROOT = __DIR__ . "/..";

include(ROOT . "/model/post.php");
include(ROOT . "/model/user.php");
include(ROOT . "/utils/database.php");
include(ROOT . "/utils/helpers.php");

// Input and message variables
$inputs = [];
$errors = [];
$messages = [];

$page = basename($_SERVER["SCRIPT_FILENAME"]);
