<?php

include("utils/init.php");

if (!has_permission("new_post")) {
  $_SESSION["errors"][] = "Permission denied.";
  redirect("index.php");
}

if (array_all_keys_exist(["title", "content"], $_POST)) {
  $inputs["title"] = htmlspecialchars($_POST["title"]);
  $inputs["content"] = htmlspecialchars($_POST["content"]);

  // Input validation
  if ($inputs["title"] === "") {
    $errors[] = "Title must not be empty.";
  }

  if ($inputs["content"] === "") {
    $errors[] = "Post body must not be empty.";
  }

  if (strlen($inputs["title"]) > 50) {
    $errors[] = "Title must be less than 50 characters.";
  }

  if (count($errors) === 0) {
    $newPost = new Post(NULL, $inputs["title"], $inputs["content"]);
    $database
      ->prepare("INSERT INTO `posts` (`title`, `text`) VALUES (?, ?)")
      ->execute([$newPost->title, $newPost->text]);
    $messages[] = "Post created.";
    $inputs = [];
  }
}

$title = "New post";
?>

<?php include(ROOT . "/partials/header.php"); ?>

<form action="new-post.php" method="post">
  <label for="title">Title</label>
  <input type="text" id="title" name="title" value="<?= $inputs["title"] ?? "" ?>">
  <label for="content">Content</label>
  <textarea id="content" name="content"><?= $inputs["content"] ?? "" ?></textarea>
  <button type="submit">Send</button>
</form>

<?php include(ROOT . "/partials/messages.php"); ?>
<?php include(ROOT . "/partials/footer.php"); ?>
