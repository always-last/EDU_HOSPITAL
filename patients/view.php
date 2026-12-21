<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM Patient WHERE P_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$patient) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare(
    "SELECT Phone_No FROM Patient_Phone WHERE P_ID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$phones = $stmt->get_result();

$pageTitle = "Patient Details";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">
<?php include "../includes/navbar.php"; ?>

<div class="page-content">
    <div class="form-container">

        <h3 class="form-heading">Patient Details</h3>

        <div class="form-grid">
            <div class="form-group">
                <label>Patient ID</label>
                <p><?php echo $patient['P_ID']; ?></p>
            </div>

            <div class="form-group">
                <label>Name</label>
                <p><?php echo htmlspecialchars($patient['Name']); ?></p>
            </div>

            <div class="form-group">
                <label>Date of Birth</label>
                <p><?php echo htmlspecialchars($patient['DOB']); ?></p>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <p><?php echo htmlspecialchars($patient['Gender'] ?? 'N/A'); ?></p>
            </div>

            <div class="form-group full-width">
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
            <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-primary">Edit Patient</a>
            <a href="index.php" class="btn btn-secondary">Back</a>
        </div>

    </div>
</div>

<?php include "../includes/footer.php"; ?>
</div>