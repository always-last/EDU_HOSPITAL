

<?php
session_start();

if (!isset($_SESSION['hospital_user'])) {
    $_SESSION['hospital_user'] = "Administrator";
}

header("Location: dashboard.php");
exit;
?>