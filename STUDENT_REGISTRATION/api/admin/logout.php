<?php
session_start();
session_unset();
session_destroy();
header("Location: ../../admin-login.php"); // redirect to admin login page
exit;
