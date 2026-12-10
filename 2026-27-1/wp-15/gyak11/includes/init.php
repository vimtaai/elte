<?php
include("model/user.php");
include("model/course.php");
include("includes/helpers.php");

$database = new PDO("sqlite:./data/database.sqlite");
$database->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

session_start();

$inputs = [];
$errors = $_SESSION["errors"] ?? [];
$messages = $_SESSION["messages"] ?? [];

if (!isset($_SESSION["errors"])) {
  $_SESSION["errors"] = [];
}

if (!isset($_SESSION["messages"])) {
  $_SESSION["messages"] = [];
}