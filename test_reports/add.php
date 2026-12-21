<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patientId = (int)$_POST['patient_id'];
    $doctorId = (int)$_POST['doctor_id'];
    $testType = trim($_POST['test_type']);
    $resultText = trim($_POST['result']);

    if ($patientId <= 0 || $doctorId <= 0 || $testType === "") {
        $error = "Please fill in all required fields.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO Test_Report (Test_Type, Result, P_ID, E_ID)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssii", $testType, $resultText, $patientId, $doctorId);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        }

        $error = "Unable to save test report.";
        $stmt->close();
    }
}

$patients = $conn->query("SELECT P_ID, Name FROM Patient ORDER BY Name");
$doctors = $conn->query(
    "SELECT d.E_ID, e.Name
     FROM Doctor d JOIN Employee e ON d.E_ID=e.E_ID
     ORDER BY e.Name"
);

$pageTitle = "Add Test Report";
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
    <h3 class="form-heading">Test Report Information</h3>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Patient *</label>
                <select name="patient_id" required>
                    <option value="">Select Patient</option>
                    <?php while ($p = $patients->fetch_assoc()): ?>
                        <option value="<?php echo $p['P_ID']; ?>">
                            <?php echo htmlspecialchars($p['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Doctor *</label>
                <select name="doctor_id" required>
                    <option value="">Select Doctor</option>
                    <?php while ($d = $doctors->fetch_assoc()): ?>
                        <option value="<?php echo $d['E_ID']; ?>">
                            <?php echo htmlspecialchars($d['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Test Type *</label>
                <input type="text" name="test_type" required>
            </div>

            <div class="form-group">
                <label>Result</label>
                <textarea name="result" rows="4"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Save Report</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>