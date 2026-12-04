<?php
include("model/user.php");
include("model/course.php");

$database = new PDO("sqlite:./data/database.sqlite");

session_start();

$inputs = [];
$errors = [];
$messages = [];
