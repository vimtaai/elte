<?php foreach($errors as $error): ?>
  <div class="error"><?= $error ?></div>
<?php endforeach; ?>

<?php $_SESSION["errors"] = []; ?>

<?php foreach($messages as $message): ?>
  <div class="message"><?= $message ?></div>
<?php endforeach; ?>

<?php $_SESSION["messages"] = []; ?>