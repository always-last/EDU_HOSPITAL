<?php
require_once "../config/database.php";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $conn->prepare(
    "SELECT e.*, d.Dept, d.Qualification
     FROM Employee e JOIN Doctor d ON e.E_ID=d.E_ID WHERE e.E_ID=?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$doctor = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$doctor) { header("Location: index.php"); exit; }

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

    if ($name === "" || $dept === "" || $salary < 0) {
        $error = "Please enter valid information.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE Employee SET Name=?, Gender=?, Salary=?, State=?, City=?, Pin_No=? WHERE E_ID=?"
        );
        $stmt->bind_param("ssdsssi", $name, $gender, $salary, $state, $city, $pin, $id);
        $stmt->execute();
        $stmt->close();

        $stmt = $conn->prepare(
            "UPDATE Doctor SET Dept=?, Qualification=? WHERE E_ID=?"
        );
        $stmt->bind_param("ssi", $dept, $qualification, $id);
        $stmt->execute();
        $stmt->close();

        header("Location: view.php?id=" . $id);
        exit;
    }
}

$pageTitle = "Edit Doctor";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<div class="form-container">
    <h3 class="form-heading">Edit Doctor</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Name</label><input name="name" value="<?php echo htmlspecialchars($doctor['Name']); ?>" required></div>
            <div class="form-group"><label>Gender</label>
                <select name="gender">
                    <option value="">Select</option>
                    <?php foreach (['Male','Female','Other'] as $g): ?>
                    <option value="<?php echo $g; ?>" <?php echo $doctor['Gender']===$g?'selected':''; ?>><?php echo $g; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Salary</label><input type="number" min="0" step="0.01" name="salary" value="<?php echo $doctor['Salary']; ?>" required></div>
            <div class="form-group"><label>Department</label><input name="dept" value="<?php echo htmlspecialchars($doctor['Dept']); ?>" required></div>
            <div class="form-group"><label>Qualification</label><input name="qualification" value="<?php echo htmlspecialchars($doctor['Qualification'] ?? ''); ?>"></div>
            <div class="form-group"><label>State / District</label><input name="state" value="<?php echo htmlspecialchars($doctor['State'] ?? ''); ?>"></div>
            <div class="form-group"><label>City</label><input name="city" value="<?php echo htmlspecialchars($doctor['City'] ?? ''); ?>"></div>
            <div class="form-group"><label>Postal Code</label><input name="pin" value="<?php echo htmlspecialchars($doctor['Pin_No'] ?? ''); ?>"></div>
        </div>
        <div class="form-actions">
            <button class="btn btn-primary">Update Doctor</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>