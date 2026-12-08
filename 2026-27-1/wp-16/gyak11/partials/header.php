<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Bulletin Board</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="menubar">
    <a href="index.php" class="<?= $page === "index.php" ? "active" : "" ?>">Board</a>
    <?php if (has_permission("new_post")): ?>
      <a href="new-post.php" class="<?= $page === "new-post.php" ? "active" : "" ?>">New post</a>
    <?php endif; ?>

    <div class="user-menu">
      <?php if (is_logged_in()): ?>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php" class="<?= $page === "login.php" ? "active" : "" ?>">Login</a>
      <?php endif; ?>
    </div>
  </nav>

  <h1><?= $title ?? "Bulletin Board" ?></h1>
