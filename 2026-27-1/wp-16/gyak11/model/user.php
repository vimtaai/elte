<?php

class User {
  public $id;
  public $email;
  public $name;

  private $passwordHash = null;
  private $permissionList = [];

  public $password {
    set($value) {
      $this->passwordHash = $value;
    }
  }

  public $permissions {
    set($value) {
      $this->permissionList = explode(",", $value);
    }
  }

  function __construct($id = NULL, $email = NULL, $password = NULL, $name = NULL) {
    $this->id = $id ?? $this->id;
    $this->email = $email ?? $this->email;
    $this->name = $name ?? $this->name;

    if ($password !== NULL) {
      $this->password = $password;
    }
  }

  public function verifyPassword($password) {
    return $this->passwordHash !== null && password_verify($password, $this->passwordHash);
  }

  public function hasPermission($permission) {
    return in_array($permission, $this->permissionList);
  }
}
