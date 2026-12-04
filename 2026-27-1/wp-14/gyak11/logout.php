<?php

include("utils/init.php");
unset($_SESSION["user"]);
$_SESSION["messages"] = ["Logged out."];
redirect("login.php");