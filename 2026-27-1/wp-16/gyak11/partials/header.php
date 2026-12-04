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
    <a href="new-post.php" class="<?= $page === "new-post.php" ? "active" : "" ?>">New post</a>

    <div class="user-menu">
      <a href="login.php" class="<?= $page === "login.php" ? "active" : "" ?>">Login</a>
    </div>
  </nav>

  <h1><?= $title ?? "Bulletin Board" ?></h1>
