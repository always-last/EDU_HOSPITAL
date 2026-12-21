<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patientId = (int)$_POST['patient_id'];
    $receptionistId = (int)$_POST['receptionist_id'];
    $recordDate = $_POST['record_date'];
    $notes = trim($_POST['notes']);

    if ($patientId <= 0 || $receptionistId <= 0 || $recordDate === "") {
        $error = "Please complete all required fields.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO Record (Record_Date, Notes, P_ID, E_ID)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssii", $recordDate, $notes, $patientId, $receptionistId);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        }

        $error = "Unable to add patient record.";
        $stmt->close();
    }
}

$patients = $conn->query("SELECT P_ID, Name FROM Patient ORDER BY Name");

$receptionists = $conn->query(
    "SELECT r.E_ID, e.Name
     FROM Receptionist r
     JOIN Employee e ON r.E_ID=e.E_ID
     ORDER BY e.Name"
);

$pageTitle = "Add Patient Record";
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
    <h3 class="form-heading">Patient Record Information</h3>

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
                <label>Receptionist *</label>
                <select name="receptionist_id" required>
                    <option value="">Select Receptionist</option>
                    <?php while ($r = $receptionists->fetch_assoc()): ?>
                        <option value="<?php echo $r['E_ID']; ?>">
                            <?php echo htmlspecialchars($r['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Record Date *</label>
                <input type="date" name="record_date"
                       value="<?php echo date('Y-m-d'); ?>" required>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="5"></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Save Record</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>