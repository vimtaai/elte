<?php

include("utils/init.php");

if (is_logged_in()) {
  redirect("index.php");
}

if (keys_exist($_POST, ["email", "password"])) {
  $inputs["email"] = trim($_POST["email"]);
  $inputs["password"] = $_POST["password"]; 
}

if (keys_exist($inputs, ["email", "password"])) {
  $statement = $database->prepare("SELECT * FROM `users` WHERE `email` = :email");
  $statement->execute(["email" => $inputs["email"]]);
  $foundUsers = $statement->fetchAll(PDO::FETCH_CLASS, "User");
  $user = $foundUsers[0] ?? NULL;

  if (is_null($user) || !password_verify($inputs["password"], $user->password)) {
    $errors[] = "Invalid username or password";
  }

  if (count($errors) === 0) {
    $_SESSION["user"] = $user;
    redirect("index.php");
  }
}

?>
<?php include(ROOT . "/partials/header.php"); ?>

<form action="login.php" method="post" class="login-form">
  <h2>Log in</h2>
  <label>Email
    <input type="email" name="email" placeholder="joe@example.com" autocomplete="username" required>
  </label>
  <label>Password
    <input type="password" name="password" autocomplete="current-password" required>
  </label>
  <button type="submit">Log in</button>
</form>

<?php include(ROOT . "/partials/messages.php"); ?>
<?php include(ROOT . "/partials/footer.php");
