<?php foreach ($errors as $error): ?>
  <div class="error"><strong><?= $error ?></strong></div>
<?php endforeach; ?>
<?php foreach ($messages as $message): ?>
  <div class="messages"><strong><?= $message ?></strong></div>
<?php endforeach; ?>
