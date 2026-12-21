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
                "UPDATE Patient SET Name = ?, DOB = ?, Gender = ? WHERE P_ID = ?"
            );
            $stmt->bind_param("sssi", $name, $dob, $gender, $id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("DELETE FROM Patient_Phone WHERE P_ID = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $phoneStmt = $conn->prepare(
                "INSERT INTO Patient_Phone (P_ID, Phone_No) VALUES (?, ?)"
            );

            foreach ($phones as $phone) {
                $phone = trim($phone);

                if ($phone !== "") {
                    $phoneStmt->bind_param("is", $id, $phone);
                    $phoneStmt->execute();
                }
            }

            $phoneStmt->close();
            $conn->commit();

            header("Location: view.php?id=" . $id);
            exit;

        } catch (Throwable $e) {
            $conn->rollback();
            $error = "Unable to update patient.";
        }
    }
}

$phoneResult = $conn->query(
    "SELECT Phone_No FROM Patient_Phone WHERE P_ID = " . (int)$id
);

$existingPhones = [];

while ($phoneResult && $phone = $phoneResult->fetch_assoc()) {
    $existingPhones[] = $phone['Phone_No'];
}

while (count($existingPhones) < 3) {
    $existingPhones[] = "";
}

$pageTitle = "Edit Patient";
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
        <h3 class="form-heading">Edit Patient Information</h3>

        <form method="POST">
            <div class="form-grid">

                <div class="form-group">
                    <label>Patient Name</label>
                    <input type="text" name="name"
                           value="<?php echo htmlspecialchars($patient['Name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Date of Birth</label>
                    <input type="date" name="dob"
                           value="<?php echo htmlspecialchars($patient['DOB']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select Gender</option>
                        <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                            <option value="<?php echo $gender; ?>"
                                <?php echo $patient['Gender'] === $gender ? 'selected' : ''; ?>>
                                <?php echo $gender; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <?php foreach ($existingPhones as $index => $phone): ?>
                    <div class="form-group">
                        <label>Phone Number <?php echo $index + 1; ?></label>
                        <input type="text" name="phones[]"
                               value="<?php echo htmlspecialchars($phone); ?>">
                    </div>
                <?php endforeach; ?>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Patient</button>
                <a href="index.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>

</div>
<?php include "../includes/footer.php"; ?>
</div>