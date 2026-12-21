<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT r.*, p.Name AS PatientName, e.Name AS ReceptionistName
     FROM Record r
     JOIN Patient p ON r.P_ID=p.P_ID
     JOIN Employee e ON r.E_ID=e.E_ID
     WHERE r.Record_No=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Record Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Patient Record Details</h3>

    <div class="form-grid">
        <div class="form-group">
            <label>Record Number</label>
            <p><?php echo $record['Record_No']; ?></p>
        </div>

        <div class="form-group">
            <label>Patient</label>
            <p><?php echo htmlspecialchars($record['PatientName']); ?></p>
        </div>

        <div class="form-group">
            <label>Receptionist</label>
            <p><?php echo htmlspecialchars($record['ReceptionistName']); ?></p>
        </div>

        <div class="form-group">
            <label>Record Date</label>
            <p><?php echo htmlspecialchars($record['Record_Date']); ?></p>
        </div>

        <div class="form-group">
            <label>Notes</label>
            <p><?php echo nl2br(htmlspecialchars($record['Notes'])); ?></p>
        </div>
    </div>

    <div class="form-actions">
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit Record</a>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>
