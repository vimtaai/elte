<?php
include("model/user.php");
include("model/course.php");
include("includes/helpers.php");

$database = new PDO("sqlite:./data/database.sqlite");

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