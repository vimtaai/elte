<?php if (count($errors)): ?>
  <ul>
    <?php foreach ($errors as $error) : ?>
    <li class="error"><?= $error ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>
<?php if (count($messages)): ?>
  <ul>
    <?php foreach ($messages as $message) : ?>
    <li class="success"><?= $message ?></li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>