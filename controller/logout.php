<?php
session_start();
session_unset();
session_destroy();
header("Location: ../view/login/guard_login.php?success=You have been logged out.");
exit;
?>
