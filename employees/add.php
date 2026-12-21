
<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['name'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $salary = (float)($_POST['salary'] ?? 0);
    $state = trim($_POST['state'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $pin = trim($_POST['pin'] ?? '');
    $phones = $_POST['phones'] ?? [];

    if ($name === "" || $salary < 0) {
        $error = "Enter a valid employee name and salary.";
    } else {
        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare(
                "INSERT INTO employee
                (Name, Gender, Salary, State, City, Postal_Code)
                VALUES (?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssdsss",
                $name,
                $gender,
                $salary,
                $state,
                $city,
                $pin
            );

            $stmt->execute();

            $employeeId = $conn->insert_id;
            $stmt->close();

            if (!empty($phones)) {
                $phoneStmt = $conn->prepare(
                    "INSERT INTO employee_phone
                    (E_ID, Phone_No) VALUES (?, ?)"
                );

                foreach ($phones as $phone) {
                    $phone = trim($phone);

                    if ($phone !== "") {
                        $phoneStmt->bind_param(
                            "is",
                            $employeeId,
                            $phone
                        );

                        $phoneStmt->execute();
                    }
                }

                $phoneStmt->close();
            }

            $conn->commit();

            header("Location: index.php");
            exit;

        } catch (Throwable $e) {
            $conn->rollback();
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

$pageTitle = "Add Employee";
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
            <h3 class="form-heading">Employee Information</h3>

            <form method="POST">
                <div class="form-grid">

                    <div class="form-group">
                        <label>Employee Name *</label>
                        <input type="text" name="name" required>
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
                        <label>Salary *</label>
                        <input type="number" name="salary"
                               min="0" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label>State / District</label>
                        <input type="text" name="state">
                    </div>

                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city">
                    </div>

                    <div class="form-group">
                        <label>Postal Code</label>
                        <input type="text" name="pin">
                    </div>

                    <div class="form-group">
                        <label>Phone Number 1</label>
                        <input type="text" name="phones[]">
                    </div>

                    <div class="form-group">
                        <label>Phone Number 2</label>
                        <input type="text" name="phones[]">
                    </div>

                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Save Employee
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
