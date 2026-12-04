<?php 

class User {
  public $id;
  public $name;
  public $email;
  public $password;

  public function verifyPassword($password) {
    return password_verify($password, $this->password);
  }
}
