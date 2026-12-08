<?php

include("utils/init.php");

if (isset($_POST["email"]) && isset($_POST["password"])) {
  $inputs["email"] = trim($_POST["email"]);
  $inputs["password"] = $_POST["password"];
}

if (isset($inputs["email"]) && isset($inputs["password"])) {
  $statement = $database->prepare("SELECT * FROM `users` WHERE `email` = ?");
  $statement->execute([$inputs["email"]]);
  $user = $statement->fetchAll(PDO::FETCH_CLASS, "User")[0] ?? NULL;

  if ($user === NULL || !$user->verifyPassword($inputs["password"])) {
    $errors[] = "Invalid username or password.";
  }

  if (count($errors) === 0) {
    $_SESSION["user"] = $user;
    $_SESSION["messages"][] = "Successful login.";
    redirect("index.php");
  }
}

$title = "Log in";
?>

<?php include(ROOT . "/partials/header.php"); ?>

<form action="login.php" method="post">
  <label for="email">Email</label>
  <input type="text" id="email" name="email" value="<?= htmlspecialchars($inputs["email"] ?? "") ?>">
  <label for="password">Password</label>
  <input type="password" id="password" name="password">
  <button type="submit">Log in</button>
</form>

<p>No account yet? <a href="register.php">Register</a></p>

<?php include(ROOT . "/partials/messages.php"); ?>
<?php include(ROOT . "/partials/footer.php"); ?>
