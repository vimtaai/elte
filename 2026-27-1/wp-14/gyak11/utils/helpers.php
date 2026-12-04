<?php

function keys_exist($array, $keys) {
  foreach ($keys as $key) {
    if (!isset($array[$key])) {
      return false;
    }
  }
  return true;
}

function redirect($page) {
  header("Location: $page");
  exit();
}

function is_logged_in() {
  return isset($_SESSION["user"]);
}

function has_role($role) {
  return is_logged_in() && $_SESSION["user"]->role === $role;
}

function require_logged_in() {
  if (!is_logged_in()) {
    $_SESSION["errors"] = ["You must log in to view this page."];
    redirect("login.php");
  }
}

function require_role($role) {
  if (!has_role($role)) {
    $_SESSION["errors"] = ["Permission denied"];
    redirect("index.php");
  }
}