<?php
require_once "../config/database.php";

$p = filter_input(INPUT_GET,'p_id',FILTER_VALIDATE_INT);
$e = filter_input(INPUT_GET,'e_id',FILTER_VALIDATE_INT);
$date = $_GET['date'] ?? '';

if ($p && $e && $date !== '') {
    $stmt = $conn->prepare("DELETE FROM Consultation WHERE P_ID=? AND E_ID=? AND Consult_Date=?");
    $stmt->bind_param("iis",$p,$e,$date);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;
?>