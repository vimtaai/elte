<!doctype html>
<html>
<head>
  <link rel="stylesheet" href="styles/index.css">
</head>

<body>
  <nav class="menubar">
    <?php if (is_logged_in()): ?>
      <a href="index.php" class="<?= $page === "index.php" ? "active" : "" ?>">Transactions</a>
      <a href="data-entry.php" class="<?= $page === "data-entry.php" ? "active" : "" ?>">Data entry</a>
    <?php endif; ?>

    <div class="user-menu">
      <?php if (is_logged_in()): ?>
        <span>Logged in as <strong><?= $_SESSION["user"]->name ?></strong></span>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
      <?php endif; ?>
    </div>

  </nav>

  <h1>Hello User</h1>
