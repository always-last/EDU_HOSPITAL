<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $dob = $_POST['dob'];
    $gender = $_POST['gender'];
    $phones = $_POST['phones'] ?? [];

    if ($name === "" || $dob === "") {
        $error = "Please fill in all required fields.";
    } else {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare(
                "INSERT INTO Patient (Name, DOB, Gender) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("sss", $name, $dob, $gender);
            $stmt->execute();

            $patientId = $conn->insert_id;
            $stmt->close();

            $phoneStmt = $conn->prepare(
                "INSERT INTO Patient_Phone (P_ID, Phone_No) VALUES (?, ?)"
            );

            foreach ($phones as $phone) {
                $phone = trim($phone);

                if ($phone !== "") {
                    $phoneStmt->bind_param("is", $patientId, $phone);
                    $phoneStmt->execute();
                }
            }

            $phoneStmt->close();
            $conn->commit();

            header("Location: index.php?success=added");
            exit;

        } catch (Throwable $e) {
            $conn->rollback();
            $error = "Unable to add patient. Please check the information.";
        }
    }
}

$pageTitle = "Add Patient";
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
        <h3 class="form-heading">Patient Information</h3>

        <form method="POST">
            <div class="form-grid">

                <div class="form-group">
                    <label>Patient Name <span class="required">*</span></label>
                    <input type="text" name="name" required>
                </div>

                <div class="form-group">
                    <label>Date of Birth <span class="required">*</span></label>
                    <input type="date" name="dob" required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Phone Number 1</label>
                    <input type="text" name="phones[]" maxlength="20">
                </div>

                <div class="form-group">
                    <label>Phone Number 2</label>
                    <input type="text" name="phones[]" maxlength="20">
                </div>

                <div class="form-group">
                    <label>Phone Number 3</label>
                    <input type="text" name="phones[]" maxlength="20">
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Patient</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</div>
<?php include "../includes/footer.php"; ?>
</div>