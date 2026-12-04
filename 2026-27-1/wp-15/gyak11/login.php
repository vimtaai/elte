<?php
include("includes/init.php");

if (isset($_POST["email"]) && isset($_POST["password"])) {
  $inputs["email"] = trim($_POST["email"]);
  $inputs["password"] = $_POST["password"];
}

if (isset($inputs["email"]) && isset($inputs["password"])) {
  // Find the user
  $statement = $database->prepare("SELECT * FROM `users` WHERE `email` = :email");
  $statement->execute(["email" => $inputs["email"]]);
  $foundUser = $statement->fetchAll(PDO::FETCH_CLASS, "User");
  $user = count($foundUser) === 1 ? $foundUser[0] : NULL;

  if (is_null($user) || !$user->verifyPassword($inputs["password"])) {
    $errors[] = "Invalid username or password.";
  }

  if (count($errors) === 0) {
    $_SESSION["user"] = $user;
    header("Location: index.php");
  }
}

?>
<?php include("partials/header.php"); ?>

<form action="login.php" method="post">
  <h2>Log in</h2>
  <label>
    Email
    <input type="email" name="email" required>
  </label>
  <label>
    Password
    <input type="password" name="password" required>
  </label>
  <button type="submit">Log in</button>
</form>

<p>No account yet? <a href="register.php">Create one</a></p>

<?php include("partials/messages.php"); ?>
<?php include("partials/footer.php"); ?>
