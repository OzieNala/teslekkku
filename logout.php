<?php
session_start();
unset($_SESSION['otf_admin_logged_in']);
session_destroy();
header('Location: index.php');
exit; 