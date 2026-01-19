<?php
session_start();
session_destroy();
header("Location: login_reservasi.php");
exit;
?>