<?php
require_once "../config/database.php";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $conn->prepare("SELECT e.* FROM Employee e JOIN Nurse n ON e.E_ID=n.E_ID WHERE e.E_ID=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$nurse = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$nurse) { header("Location: index.php"); exit; }

$pageTitle = "Nurse Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<div class="form-container">
    <h3 class="form-heading">Nurse Details</h3>
    <div class="form-grid">
        <div class="form-group"><label>Employee ID</label><p><?php echo $nurse['E_ID']; ?></p></div>
        <div class="form-group"><label>Name</label><p><?php echo htmlspecialchars($nurse['Name']); ?></p></div>
        <div class="form-group"><label>Gender</label><p><?php echo htmlspecialchars($nurse['Gender'] ?? 'N/A'); ?></p></div>
        <div class="form-group"><label>Salary</label><p>৳<?php echo number_format($nurse['Salary'],2); ?></p></div>
        <div class="form-group"><label>State / District</label><p><?php echo htmlspecialchars($nurse['State'] ?? 'N/A'); ?></p></div>
        <div class="form-group"><label>City</label><p><?php echo htmlspecialchars($nurse['City'] ?? 'N/A'); ?></p></div>
        <div class="form-group"><label>Postal Code</label><p><?php echo htmlspecialchars($nurse['Pin_No'] ?? 'N/A'); ?></p></div>
    </div>
    <div class="form-actions"><a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit Nurse</a><a href="index.php" class="btn btn-secondary">Back</a></div>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>