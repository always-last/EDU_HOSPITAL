
<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM employee WHERE E_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$employee = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$employee) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $salary = (float)($_POST['salary'] ?? 0);
    $state = trim($_POST['state'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $postalCode = trim($_POST['pin'] ?? '');
    $phones = $_POST['phones'] ?? [];

    if ($name === "" || $salary < 0) {
        $error = "Enter valid employee information.";
    } else {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare(
                "UPDATE employee SET
                Name = ?, Gender = ?, Salary = ?,
                State = ?, City = ?, Postal_Code = ?
                WHERE E_ID = ?"
            );

            $stmt->bind_param(
                "ssdsssi",
                $name,
                $gender,
                $salary,
                $state,
                $city,
                $postalCode,
                $id
            );

            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare(
                "DELETE FROM employee_phone WHERE E_ID = ?"
            );

            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();

            $phoneStmt = $conn->prepare(
                "INSERT INTO employee_phone (E_ID, Phone_No)
                 VALUES (?, ?)"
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
            $error = "Unable to update employee: " . $e->getMessage();
        }
    }
}

$phoneResult = $conn->query(
    "SELECT Phone_No FROM employee_phone WHERE E_ID = " . (int)$id
);

$phones = [];

while ($phoneResult && $row = $phoneResult->fetch_assoc()) {
    $phones[] = $row['Phone_No'];
}

while (count($phones) < 2) {
    $phones[] = "";
}

$pageTitle = "Edit Employee";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">
<?php include "../includes/navbar.php"; ?>

<div class="page-content">

    <?php if ($error): ?>
        <div class="alert alert-error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <h3 class="form-heading">Edit Employee</h3>

        <form method="POST">
            <div class="form-grid">

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name"
                        value="<?php echo htmlspecialchars($employee['Name']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Gender</label>
                    <select name="gender">
                        <option value="">Select Gender</option>

                        <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                            <option value="<?php echo $g; ?>"
                                <?php echo $employee['Gender'] === $g ? 'selected' : ''; ?>>
                                <?php echo $g; ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label>Salary</label>
                    <input type="number" name="salary"
                        min="0" step="0.01"
                        value="<?php echo htmlspecialchars($employee['Salary']); ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>State / District</label>
                    <input type="text" name="state"
                        value="<?php echo htmlspecialchars($employee['State'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>City</label>
                    <input type="text" name="city"
                        value="<?php echo htmlspecialchars($employee['City'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label>Postal Code</label>
                    <input type="text" name="pin"
                        value="<?php echo htmlspecialchars($employee['Postal_Code'] ?? ''); ?>">
                </div>

                <?php foreach ($phones as $index => $phone): ?>
                    <div class="form-group">
                        <label>Phone Number <?php echo $index + 1; ?></label>
                        <input type="text" name="phones[]"
                            value="<?php echo htmlspecialchars($phone); ?>">
                    </div>
                <?php endforeach; ?>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Update Employee
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
</div>
