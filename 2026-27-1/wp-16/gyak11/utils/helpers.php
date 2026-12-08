<?php

function array_all_keys_exist(array $keys, array $array): bool {
  return array_all($keys, function ($key) use ($array) {
    return array_key_exists($key, $array);
  });
}

function redirect($page) {
  header("Location: $page");
  exit();
}

function is_logged_in() {
  return isset($_SESSION["user"]);
}

function has_permission($permission) {
  if (!is_logged_in()) {
    return false;
  }

  return $_SESSION["user"]->hasPermission($permission);
}