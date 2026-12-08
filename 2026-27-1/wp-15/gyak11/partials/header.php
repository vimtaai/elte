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

      <?php if (user_has_role(["student"])): ?>
        <a href="course-list.php" <?= $currentPage === "course-list.php" ? 'class="active"' : "" ?>>Courses</a>
      <?php endif; ?>

      <?php if (user_has_role(["admin"])): ?>
        <a href="new-course.php" <?= $currentPage === "new-course.php" ? 'class="active"' : "" ?>>New course</a>
      <?php endif; ?>
    </nav>
    
    <?php if (is_logged_in()): ?>
      <a href="logout.php"><button type="button">Log out</button></a>
    <?php else: ?>
      <a href="login.php"><button type="button">Log in</button></a>
    <?php endif; ?>
  </header>