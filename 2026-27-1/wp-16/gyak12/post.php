<?php

include("utils/init.php");

if (!has_permission("view_post")) {
  redirect("index.php");
}

// Check if we have the post id
if (isset($_GET["post"])) {
  $inputs["post"] = (int)$_GET["post"];
}

// Find post for details view
if (isset($inputs["post"])) {
  $statement = $database->prepare("SELECT * FROM `posts` WHERE id = ?");
  $statement->execute([$inputs["post"]]);
  $statement->setFetchMode(PDO::FETCH_CLASS, "Post");
  $currentPost = $statement->fetch();
}

$title = "Post";

include(ROOT . "/partials/header.php");
?>

  <a href="index.php">Back to list</a>

  <?php if (!empty($currentPost)): ?>
    <h2><?= $currentPost->title ?></h2>
    <p><?= $currentPost->text ?></p>
  <?php else: ?>
    <div class="error"><strong>Post not found.</strong></div>
  <?php endif; ?>

<?php include(ROOT . "/partials/footer.php"); ?>
