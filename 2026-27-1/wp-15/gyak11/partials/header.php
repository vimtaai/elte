<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Hello <?= $_SESSION["user"]?->name ?? "Guest" ?></h1>
    <nav>
      <?php $currentPage = basename($_SERVER["SCRIPT_NAME"]); ?>
      <a href="index.php" <?= $currentPage === "index.php" ? 'class="active"' : "" ?>>Courses</a>
      <a href="new-course.php" <?= $currentPage === "new-course.php" ? 'class="active"' : "" ?>>New course</a>
    </nav>
    <?php if (isset($_SESSION["user"])): ?>
      <a href="logout.php"><button type="button">Log out</button></a>
    <?php else: ?>
      <a href="login.php"><button type="button">Log in</button></a>
    <?php endif; ?>
  </header>