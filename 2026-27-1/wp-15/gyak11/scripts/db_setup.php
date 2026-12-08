<?php 

$database = new PDO("sqlite:./data/database.sqlite");

$database->query("DROP TABLE `courses`");
$database->query("CREATE TABLE `courses` (
  `id`       INTEGER PRIMARY KEY AUTOINCREMENT,
  `name`     TEXT,
  `semester` INTEGER,
  `credits`  INTEGER
)");
$database->query("INSERT INTO `courses`
  (`name`, `semester`, `credits`) VALUES
  ('Web development', 1, 5),
  ('Web programming', 2, 4)  
");

$database->query("DROP TABLE `users`");
$database->query("CREATE TABLE `users` (
  `id`       INTEGER PRIMARY KEY AUTOINCREMENT,
  `name`     TEXT,
  `email`    TEXT UNIQUE,
  `password` TEXT,
  `role`     TEXT DEFAULT 'student'
)");
$database->query("INSERT INTO `users`
  (`name`, `email`, `password`, `role`) VALUES 
  ('Admin', 'admin@example.com', '" . password_hash("adminpass", PASSWORD_DEFAULT) . "', 'admin'),
  ('Joe', 'joe@example.com', '" . password_hash("joepass", PASSWORD_DEFAULT) . "', 'student'), 
  ('Jean', 'jean@example.com', '" . password_hash("jeanpass", PASSWORD_DEFAULT) . "', 'student')  
");

$database->query("DROP TABLE `course_completion`");
$database->query("CREATE TABLE `course_completion` (
  `user_id`   INTEGER,
  `course_id` INTEGER
)");
$database->query("INSERT INTO `course_completion`
  (`user_id`, `course_id`) VALUES 
    (2, 1),
    (3, 2) 
");