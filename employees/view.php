<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM Employee WHERE E_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$employee) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT Phone_No FROM Employee_Phone WHERE E_ID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$phones = $stmt->get_result();

$pageTitle = "Employee Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">
<?php include "../includes/navbar.php"; ?>

<div class="page-content">
    <div class="form-container">

        <h3 class="form-heading">Employee Details</h3>

        <div class="form-grid">

            <div class="form-group">
                <label>Employee ID</label>
                <p><?php echo $employee['E_ID']; ?></p>
            </div>

            <div class="form-group">
                <label>Name</label>
                <p><?php echo htmlspecialchars($employee['Name']); ?></p>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <p><?php echo htmlspecialchars($employee['Gender'] ?? 'N/A'); ?></p>
            </div>

            <div class="form-group">
                <label>Salary</label>
                <p>৳<?php echo number_format($employee['Salary'], 2); ?></p>
            </div>

            <div class="form-group">
                <label>State / District</label>
                <p><?php echo htmlspecialchars($employee['State'] ?? 'N/A'); ?></p>
            </div>

            <div class="form-group">
                <label>City</label>
                <p><?php echo htmlspecialchars($employee['City'] ?? 'N/A'); ?></p>
            </div>

            <div class="form-group">
                <label>Postal Code</label>
                <p><?php echo htmlspecialchars($employee['Pin_No'] ?? 'N/A'); ?></p>
            </div>

            <div class="form-group">
                <label>Phone Numbers</label>
                <?php if ($phones->num_rows > 0): ?>
                    <?php while ($phone = $phones->fetch_assoc()): ?>
                        <p><?php echo htmlspecialchars($phone['Phone_No']); ?></p>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No phone numbers added.</p>
                <?php endif; ?>
            </div>

        </div>

        <div class="form-actions">
            <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit Employee</a>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
</div>