<?php 

class User {
  public $id;
  public $name;
  public $email;
  public $password;

  public function verifyPassword($password) {
    var_dump($this->password);
    return password_verify($password, $this->password);
  }
}
