<?php
require_once "../config/database.php";
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $conn->prepare("SELECT e.* FROM Employee e JOIN Receptionist r ON e.E_ID=r.E_ID WHERE e.E_ID=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$person = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$person) { header("Location: index.php"); exit; }

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name']);
    $gender = $_POST['gender'];
    $salary = (float)$_POST['salary'];
    $state = trim($_POST['state']);
    $city = trim($_POST['city']);
    $pin = trim($_POST['pin']);

    if ($name === "" || $salary < 0) {
        $error = "Enter valid information.";
    } else {
        $stmt = $conn->prepare("UPDATE Employee SET Name=?,Gender=?,Salary=?,State=?,City=?,Pin_No=? WHERE E_ID=?");
        $stmt->bind_param("ssdsssi",$name,$gender,$salary,$state,$city,$pin,$id);
        $stmt->execute();
        $stmt->close();
        header("Location: view.php?id=".$id);
        exit;
    }
}

$pageTitle = "Edit Receptionist";
include "../includes/header.php";
include "../includes/sidebar.php";
?>
<div class="main-content">
<?php include "../includes/navbar.php"; ?>
<div class="page-content">
<?php if ($error): ?><div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
<div class="form-container">
    <h3 class="form-heading">Edit Receptionist</h3>
    <form method="POST">
        <div class="form-grid">
            <div class="form-group"><label>Name</label><input name="name" value="<?php echo htmlspecialchars($person['Name']); ?>" required></div>
            <div class="form-group"><label>Gender</label>
                <select name="gender"><option value="">Select</option>
                <?php foreach(['Male','Female','Other'] as $g): ?>
                    <option value="<?php echo $g; ?>" <?php echo $person['Gender']===$g?'selected':''; ?>><?php echo $g; ?></option>
                <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group"><label>Salary</label><input type="number" min="0" step="0.01" name="salary" value="<?php echo $person['Salary']; ?>" required></div>
            <div class="form-group"><label>State / District</label><input name="state" value="<?php echo htmlspecialchars($person['State'] ?? ''); ?>"></div>
            <div class="form-group"><label>City</label><input name="city" value="<?php echo htmlspecialchars($person['City'] ?? ''); ?>"></div>
            <div class="form-group"><label>Postal Code</label><input name="pin" value="<?php echo htmlspecialchars($person['Pin_No'] ?? ''); ?>"></div>
        </div>
        <div class="form-actions"><button class="btn btn-primary">Update Receptionist</button><a href="index.php" class="btn btn-secondary">Cancel</a></div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>