<?php
// admin_logout.php
session_start();
session_destroy();
header('Location: profile.php');
exit;