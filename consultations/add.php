<?php
require_once "../config/database.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $patient = (int)$_POST['patient'];
    $doctor = (int)$_POST['doctor'];
    $date = $_POST['consult_date'];

    $stmt = $conn->prepare("INSERT INTO Consultation (P_ID,E_ID,Consult_Date) VALUES (?,?,?)");
    $stmt->bind_param("iis",$patient,$doctor,$date);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    }
    $error = "Unable to save consultation. Check the patient, doctor and date.";
    $stmt->close();
}

$patients = $conn->query("SELECT P_ID,Name FROM Patient ORDER BY Name");
$doctors = $conn->query("SELECT d.E_ID,e.Name FROM Doctor d JOIN Employee e ON d.E_ID=e.E_ID ORDER BY e.Name");

$pageTitle = "Add Consultation";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<div class="form-container">
    <h3 class="form-heading">Consultation Information</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Patient *</label>
                <select name="patient" required><option value="">Select Patient</option>
                <?php while($p=$patients->fetch_assoc()): ?><option value="<?php echo $p['P_ID']; ?>"><?php echo htmlspecialchars($p['Name']); ?> (<?php echo $p['P_ID']; ?>)</option><?php endwhile; ?>
                </select>
            </div>
            <div class="form-group"><label>Doctor *</label>
                <select name="doctor" required><option value="">Select Doctor</option>
                <?php while($d=$doctors->fetch_assoc()): ?><option value="<?php echo $d['E_ID']; ?>"><?php echo htmlspecialchars($d['Name']); ?> (<?php echo $d['E_ID']; ?>)</option><?php endwhile; ?>
                </select>
            </div>
            <div class="form-group"><label>Consultation Date and Time *</label><input type="datetime-local" name="consult_date" required></div>
        </div>
        <div class="form-actions"><button class="btn btn-primary">Save Consultation</button><a href="index.php" class="btn btn-secondary">Cancel</a></div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>