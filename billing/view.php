<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT b.*, p.Name AS PatientName
     FROM Bill b
     JOIN Patient p ON b.P_ID=p.P_ID
     WHERE b.B_ID=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$bill = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$bill) {
    header("Location: index.php");
    exit;
}

$pageTitle = "Bill Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Bill Details</h3>

    <div class="form-grid">
        <div class="form-group">
            <label>Bill ID</label>
            <p><?php echo $bill['B_ID']; ?></p>
        </div>

        <div class="form-group">
            <label>Patient ID</label>
            <p><?php echo $bill['P_ID']; ?></p>
        </div>

        <div class="form-group">
            <label>Patient Name</label>
            <p><?php echo htmlspecialchars($bill['PatientName']); ?></p>
        </div>

        <div class="form-group">
            <label>Amount</label>
            <p>৳<?php echo number_format($bill['Amount'], 2); ?></p>
        </div>
    </div>

    <div class="form-actions">
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>