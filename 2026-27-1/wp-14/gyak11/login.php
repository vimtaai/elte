<?php

include("utils/init.php");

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

<?php include(ROOT . "/partials/footer.php");
