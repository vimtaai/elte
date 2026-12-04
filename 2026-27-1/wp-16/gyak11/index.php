<?php

include("utils/init.php");

if (isset($_GET["search"])) {
  $inputs["search"] = htmlspecialchars(strtolower($_GET["search"]));
}

$posts = $database
  ->query("SELECT * FROM `posts`")
  ->fetchAll(PDO::FETCH_CLASS, "Post");

// Filter posts with search
$filteredPosts = $posts;

if (isset($inputs["search"])) {
  $filteredPosts = array_filter($posts, function ($post) use ($inputs) {
    return strstr(strtolower($post->text), $inputs["search"]) !== false;
  });
}

$title = "Board";

include(ROOT . "/partials/header.php");
?>

  <?php include(ROOT . "/partials/messages.php"); ?>

  <form action="index.php" method="get" class="search">
    <input type="text" name="search" value="<?= $inputs["search"] ?? "" ?>">
    <button type="submit">Search</button>
  </form>

  <?php foreach ($filteredPosts as $post): ?>
  <a href="post.php?post=<?= $post->id ?>">
    <article>
      <h2><?= $post->title ?></h2>
      <p><?= $post->text ?></p>
    </article>
  </a>
  <?php endforeach; ?>

<?php include(ROOT . "/partials/footer.php"); ?>
