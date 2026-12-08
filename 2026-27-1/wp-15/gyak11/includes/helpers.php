<?php

function redirect($page) {
  header("Location: $page");
  exit();
}

function is_logged_in() {
  return isset($_SESSION["user"]);
}

function user_has_role($allowed_roles) {
  if (!is_logged_in()) {
    return false;
  }
  
  return in_array($_SESSION["user"]->role, $allowed_roles);
}