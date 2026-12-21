<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM Record WHERE Record_No=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$record = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$record) {
    header("Location: index.php");
    exit;
}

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
            "UPDATE Record
             SET Record_Date=?, Notes=?, P_ID=?, E_ID=?
             WHERE Record_No=?"
        );
        $stmt->bind_param("ssiii", $recordDate, $notes, $patientId, $receptionistId, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: view.php?id=" . $id);
            exit;
        }

        $error = "Unable to update record.";
        $stmt->close();
    }
}

$patients = $conn->query("SELECT P_ID, Name FROM Patient ORDER BY Name");

$receptionists = $conn->query(
    "SELECT r.E_ID, e.Name
     FROM Receptionist r JOIN Employee e ON r.E_ID=e.E_ID
     ORDER BY e.Name"
);

$pageTitle = "Edit Patient Record";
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
    <h3 class="form-heading">Edit Patient Record</h3>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Patient</label>
                <select name="patient_id" required>
                    <?php while ($p = $patients->fetch_assoc()): ?>
                        <option value="<?php echo $p['P_ID']; ?>"
                            <?php echo (int)$record['P_ID'] === (int)$p['P_ID'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($p['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Receptionist</label>
                <select name="receptionist_id" required>
                    <?php while ($r = $receptionists->fetch_assoc()): ?>
                        <option value="<?php echo $r['E_ID']; ?>"
                            <?php echo (int)$record['E_ID'] === (int)$r['E_ID'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($r['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Record Date</label>
                <input type="date" name="record_date"
                       value="<?php echo htmlspecialchars($record['Record_Date']); ?>" required>
            </div>

            <div class="form-group">
                <label>Notes</label>
                <textarea name="notes" rows="5"><?php echo htmlspecialchars($record['Notes']); ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Update Record</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>