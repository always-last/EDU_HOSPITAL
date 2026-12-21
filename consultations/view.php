<?php
require_once "../config/database.php";
$p = filter_input(INPUT_GET,'p_id',FILTER_VALIDATE_INT);
$e = filter_input(INPUT_GET,'e_id',FILTER_VALIDATE_INT);
$date = $_GET['date'] ?? '';

$stmt = $conn->prepare(
    "SELECT c.*,p.Name AS PatientName,e.Name AS DoctorName
     FROM Consultation c JOIN Patient p ON c.P_ID=p.P_ID
     JOIN Employee e ON c.E_ID=e.E_ID
     WHERE c.P_ID=? AND c.E_ID=? AND c.Consult_Date=?"
);
$stmt->bind_param("iis",$p,$e,$date);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$row) { header("Location: index.php"); exit; }

$pageTitle = "Consultation Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Consultation Details</h3>
    <div class="form-grid">
        <div class="form-group"><label>Patient</label><p><?php echo htmlspecialchars($row['PatientName']); ?></p></div>
        <div class="form-group"><label>Doctor</label><p><?php echo htmlspecialchars($row['DoctorName']); ?></p></div>
        <div class="form-group"><label>Date and Time</label><p><?php echo htmlspecialchars($row['Consult_Date']); ?></p></div>
    </div>
    <div class="form-actions"><a href="index.php" class="btn btn-secondary">Back</a></div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>