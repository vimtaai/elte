<?php

include("utils/init.php");

unset($_SESSION["user"]);

$_SESSION["messages"][] = "Logout successful.";
$_SESSION["messages"][] = "This was a beautiful session.";

redirect("login.php");