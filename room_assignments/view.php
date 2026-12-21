<?php
require_once "../config/database.php";

$p = filter_input(INPUT_GET, 'p_id', FILTER_VALIDATE_INT);
$r = filter_input(INPUT_GET, 'r_id', FILTER_VALIDATE_INT);

if (!$p || !$r) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT ra.*, p.Name AS PatientName, room.Type
     FROM Room_Assignment ra
     JOIN Patient p ON ra.P_ID=p.P_ID
     JOIN Room room ON ra.R_ID=room.R_ID
     WHERE ra.P_ID=? AND ra.R_ID=?"
);
$stmt->bind_param("ii", $p, $r);
$stmt->execute();
$assignment = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$assignment) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Assignment Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Room Assignment Details</h3>

    <div class="form-grid">
        <div class="form-group">
            <label>Patient ID</label>
            <p><?php echo $assignment['P_ID']; ?></p>
        </div>

        <div class="form-group">
            <label>Patient Name</label>
            <p><?php echo htmlspecialchars($assignment['PatientName']); ?></p>
        </div>

        <div class="form-group">
            <label>Room ID</label>
            <p><?php echo $assignment['R_ID']; ?></p>
        </div>

        <div class="form-group">
            <label>Room Type</label>
            <p><?php echo htmlspecialchars($assignment['Type']); ?></p>
        </div>

        <div class="form-group">
            <label>Admission Date</label>
            <p><?php echo htmlspecialchars($assignment['Admit_Date']); ?></p>
        </div>
    </div>

    <div class="form-actions">
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>