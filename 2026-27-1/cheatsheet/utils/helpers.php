<?php

// Array utils
function keys_exist($array, $keys) {
  foreach ($keys as $key) {
    if (!isset($array[$key])) {
      return FALSE;
    }
  }
  return TRUE;
}

function redirect($page) {
  header("Location: $page");
  exit();
}

// Auth
function is_logged_in() {
  return isset($_SESSION["user"]);
}

function has_role($role) {
  return is_logged_in() && $_SESSION["user"]->role === $role;
}

function has_permission($permission) {
  return is_logged_in() && $_SESSION["user"]->hasPermission($permission);
}

function require_logged_in() {
  if (!is_logged_in()) {
    $_SESSION["errors"][] = "You must log in to view this page.";
    redirect("login.php");
  }
}

function require_role($role) {
  if (!has_role($role)) {
    $_SESSION["errors"][] = "Permission denied.";
    redirect("index.php");
  }
}

// Input / Output
function read_json_body() {
  return json_decode(file_get_contents("php://input"), TRUE);
}

function send_json($data, $status = 200) {
  http_response_code($status);
  header("Content-Type: application/json");
  print(json_encode($data));
  exit();
}
