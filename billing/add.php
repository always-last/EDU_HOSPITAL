<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patientId = (int)$_POST['patient_id'];
    $amount = (float)$_POST['amount'];

    if ($patientId <= 0 || $amount < 0) {
        $error = "Enter a valid patient and bill amount.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO Bill (P_ID, Amount) VALUES (?, ?)"
        );
        $stmt->bind_param("id", $patientId, $amount);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        }

        $error = "Unable to create bill.";
        $stmt->close();
    }
}

$patients = $conn->query("SELECT P_ID, Name FROM Patient ORDER BY Name");

$pageTitle = "Create Bill";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">

<?php if ($error): ?>
    <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="form-container">
    <h3 class="form-heading">Create Patient Bill</h3>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Patient *</label>
                <select name="patient_id" required>
                    <option value="">Select Patient</option>
                    <?php while ($p = $patients->fetch_assoc()): ?>
                        <option value="<?php echo $p['P_ID']; ?>">
                            <?php echo htmlspecialchars($p['Name']); ?>
                            (ID: <?php echo $p['P_ID']; ?>)
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Bill Amount (৳) *</label>
                <input type="number" name="amount" min="0" step="0.01" required>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Save Bill</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>