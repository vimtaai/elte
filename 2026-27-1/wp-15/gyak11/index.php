<?php

include("includes/init.php");

if (!is_logged_in()) {
  redirect("login.php");
}

if (user_has_role(["admin"])) {
  redirect("new-course.php");
}

if (user_has_role(["student"])) {
  redirect("course-list.php");
}
