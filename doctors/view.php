<?php
require_once "../config/database.php";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $conn->prepare(
    "SELECT e.*, d.Dept, d.Qualification
     FROM Employee e JOIN Doctor d ON e.E_ID=d.E_ID WHERE e.E_ID=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$doctor) { header("Location: index.php"); exit; }

$pageTitle = "Doctor Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Doctor Details</h3>
    <div class="form-grid">
        <div class="form-group"><label>Employee ID</label><p><?php echo $doctor['E_ID']; ?></p></div>
        <div class="form-group"><label>Name</label><p><?php echo htmlspecialchars($doctor['Name']); ?></p></div>
        <div class="form-group"><label>Gender</label><p><?php echo htmlspecialchars($doctor['Gender'] ?? 'N/A'); ?></p></div>
        <div class="form-group"><label>Salary</label><p>৳<?php echo number_format($doctor['Salary'], 2); ?></p></div>
        <div class="form-group"><label>Department</label><p><?php echo htmlspecialchars($doctor['Dept']); ?></p></div>
        <div class="form-group"><label>Qualification</label><p><?php echo htmlspecialchars($doctor['Qualification'] ?? 'N/A'); ?></p></div>
        <div class="form-group"><label>City</label><p><?php echo htmlspecialchars($doctor['City'] ?? 'N/A'); ?></p></div>
    </div>
    <div class="form-actions">
        <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit Doctor</a>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>