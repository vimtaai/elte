<?php
include("includes/init.php");

if (
  isset($_POST["name"]) &&
  isset($_POST["email"]) &&
  isset($_POST["password"]) &&
  isset($_POST["password_confirm"])
) {
  $inputs["name"] = trim($_POST["name"]);
  $inputs["email"] = trim($_POST["email"]);
  $inputs["password"] = $_POST["password"];
  $inputs["password_confirm"] = $_POST["password_confirm"];
}

if (isset($inputs["name"])) {
  // Validate
  if (strlen($inputs["name"]) < 2) {
    $errors[] = "Name must be at least 2 characters.";
  }

  if (!filter_var($inputs["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email address is not valid.";
  }

  if (strlen($inputs["password"]) < 8) {
    $errors[] = "Password must be at least 8 characters.";
  }

  if ($inputs["password"] !== $inputs["password_confirm"]) {
    $errors[] = "Passwords do not match.";
  }

  if (count($errors) === 0) {
    $statement = $database->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = :email");
    $statement->execute(["email" => $inputs["email"]]);
    if ($statement->fetchColumn() > 0) {
      $errors[] = "This email address is already registered.";
    }
  }

  // Processing
  if (count($errors) === 0) {
    $statement = $database->prepare("INSERT INTO `users`
      (`name`, `email`, `password`) VALUES
      (:name, :email, :password)
    ");
    $statement->execute([
      "name" => $inputs["name"],
      "email" => $inputs["email"],
      "password" => password_hash($inputs["password"], PASSWORD_DEFAULT)
    ]);

    $messages[] = "Account created. You can now <a href=\"login.php\">log in</a>.";
    $inputs = [];
  }
}

?>
<?php include("partials/header.php"); ?>

<form action="register.php" method="post">
  <h2>Create account</h2>
  <label>
    Name
    <input type="text" name="name" value="<?= htmlspecialchars($inputs["name"] ?? "") ?>" required>
  </label>
  <label>
    Email
    <input type="email" name="email" value="<?= htmlspecialchars($inputs["email"] ?? "") ?>" required>
  </label>
  <label>
    Password
    <input type="password" name="password" minlength="8" required>
  </label>
  <label>
    Confirm password
    <input type="password" name="password_confirm" minlength="8" required>
  </label>
  <button type="submit">Register</button>
</form>

<p>Already have an account? <a href="login.php">Log in</a></p>

<?php include("partials/messages.php"); ?>
<?php include("partials/footer.php"); ?>
