<?php
require_once "../config/database.php";

$p = filter_input(INPUT_GET, 'p_id', FILTER_VALIDATE_INT);
$r = filter_input(INPUT_GET, 'r_id', FILTER_VALIDATE_INT);

if ($p && $r) {
    $stmt = $conn->prepare(
        "DELETE FROM Room_Assignment WHERE P_ID=? AND R_ID=?"
    );
    $stmt->bind_param("ii", $p, $r);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;