<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT t.*, p.Name AS PatientName, e.Name AS DoctorName
     FROM Test_Report t
     JOIN Patient p ON t.P_ID=p.P_ID
     JOIN Employee e ON t.E_ID=e.E_ID
     WHERE t.Report_ID=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$report = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$report) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Test Report Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Test Report Details</h3>

    <div class="form-grid">
        <div class="form-group">
            <label>Report ID</label>
            <p><?php echo $report['Report_ID']; ?></p>
        </div>

        <div class="form-group">
            <label>Patient</label>
            <p><?php echo htmlspecialchars($report['PatientName']); ?></p>
        </div>

        <div class="form-group">
            <label>Doctor</label>
            <p><?php echo htmlspecialchars($report['DoctorName']); ?></p>
        </div>

        <div class="form-group">
            <label>Test Type</label>
            <p><?php echo htmlspecialchars($report['Test_Type']); ?></p>
        </div>

        <div class="form-group">
            <label>Result</label>
            <p><?php echo nl2br(htmlspecialchars($report['Result'] ?? 'Pending')); ?></p>
        </div>
    </div>

    <div class="form-actions">
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>