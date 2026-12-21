<?php
require_once "../config/database.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $salary = (float)$_POST['salary'];
    $state = trim($_POST['state']);
    $city = trim($_POST['city']);
    $pin = trim($_POST['pin']);
    $dept = trim($_POST['dept']);
    $qualification = trim($_POST['qualification']);
    $phones = $_POST['phones'] ?? [];

    if ($name === "" || $dept === "" || $salary < 0) {
        $error = "Please enter the required information.";
    } else {
        $conn->begin_transaction();
        try {
            $stmt = $conn->prepare(
                "INSERT INTO Employee (Name, Gender, Salary, State, City, Pin_No)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $stmt->bind_param("ssdsss", $name, $gender, $salary, $state, $city, $pin);
            $stmt->execute();
            $id = $conn->insert_id;
            $stmt->close();

            $stmt = $conn->prepare(
                "INSERT INTO Doctor (E_ID, Dept, Qualification) VALUES (?, ?, ?)"
            );
            $stmt->bind_param("iss", $id, $dept, $qualification);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare(
                "INSERT INTO Employee_Phone (E_ID, Phone_No) VALUES (?, ?)"
            );
            foreach ($phones as $phone) {
                $phone = trim($phone);
                if ($phone !== "") {
                    $stmt->bind_param("is", $id, $phone);
                    $stmt->execute();
                }
            }
            $stmt->close();

            $conn->commit();
            header("Location: index.php");
            exit;
        } catch (Throwable $e) {
            $conn->rollback();
            $error = "Unable to add doctor. Check the information.";
        }
    }
}

$pageTitle = "Add Doctor";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<div class="form-container">
    <h3 class="form-heading">Doctor Information</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Name *</label><input name="name" required></div>
            <div class="form-group"><label>Gender</label>
                <select name="gender"><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select>
            </div>
            <div class="form-group"><label>Salary *</label><input type="number" name="salary" min="0" step="0.01" required></div>
            <div class="form-group"><label>Department *</label><input name="dept" required></div>
            <div class="form-group"><label>Qualification</label><input name="qualification"></div>
            <div class="form-group"><label>State / District</label><input name="state"></div>
            <div class="form-group"><label>City</label><input name="city"></div>
            <div class="form-group"><label>Postal Code</label><input name="pin"></div>
            <div class="form-group"><label>Phone 1</label><input name="phones[]"></div>
            <div class="form-group"><label>Phone 2</label><input name="phones[]"></div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary">Save Doctor</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>