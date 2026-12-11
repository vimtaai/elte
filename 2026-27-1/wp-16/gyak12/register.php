<?php

include("utils/init.php");

if (isset($_POST["name"], $_POST["email"], $_POST["password"], $_POST["password_confirm"])) {
  $inputs["name"] = trim($_POST["name"]);
  $inputs["email"] = trim($_POST["email"]);
  $inputs["password"] = $_POST["password"];
  $inputs["password_confirm"] = $_POST["password_confirm"];

  // Input validation
  if ($inputs["name"] === "") {
    $errors[] = "Name must not be empty.";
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
    $statement = $database->prepare("SELECT COUNT(*) FROM `users` WHERE `email` = ?");
    $statement->execute([$inputs["email"]]);

    if ($statement->fetchColumn() > 0) {
      $errors[] = "This email address is already registered.";
    }
  }

  if (count($errors) === 0) {
    $database
      ->prepare("INSERT INTO `users` (`email`, `password`, `name`) VALUES (?, ?, ?)")
      ->execute([
        $inputs["email"],
        password_hash($inputs["password"], PASSWORD_DEFAULT),
        $inputs["name"],
      ]);
    $messages[] = "Account created. You can now log in.";
    $inputs = [];
  }
}

$title = "Register";

include(ROOT . "/partials/header.php");
?>

  <form action="register.php" method="post">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($inputs["name"] ?? "") ?>">
    <label for="email">Email</label>
    <input type="text" id="email" name="email" value="<?= htmlspecialchars($inputs["email"] ?? "") ?>">
    <label for="password">Password</label>
    <input type="password" id="password" name="password">
    <label for="password_confirm">Confirm password</label>
    <input type="password" id="password_confirm" name="password_confirm">
    <button type="submit">Register</button>
  </form>

  <p><a href="login.php">Back to log in</a></p>

<?php include(ROOT . "/partials/messages.php"); ?>
<?php include(ROOT . "/partials/footer.php"); ?>
