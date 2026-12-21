<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $type = trim($_POST['type']);
    $capacity = (int)$_POST['capacity'];
    $availability = $_POST['availability'];
    $nurseId = !empty($_POST['nurse_id']) ? (int)$_POST['nurse_id'] : null;

    if ($type === "" || $capacity <= 0) {
        $error = "Enter a valid room type and capacity.";
    } else {
        $stmt = $conn->prepare(
            "INSERT INTO Room (Type, Capacity, Availability, E_ID)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("sisi", $type, $capacity, $availability, $nurseId);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        }

        $error = "Unable to add room. Please check the information.";
        $stmt->close();
    }
}

$nurses = $conn->query(
    "SELECT n.E_ID, e.Name
     FROM Nurse n
     JOIN Employee e ON n.E_ID = e.E_ID
     ORDER BY e.Name"
);

$pageTitle = "Add Room";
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
    <h3 class="form-heading">Room Information</h3>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Room Type *</label>
                <input type="text" name="type" required>
            </div>

            <div class="form-group">
                <label>Capacity *</label>
                <input type="number" name="capacity" min="1" required>
            </div>

            <div class="form-group">
                <label>Availability</label>
                <select name="availability" required>
                    <option value="Available">Available</option>
                    <option value="Occupied">Occupied</option>
                </select>
            </div>

            <div class="form-group">
                <label>Supervising Nurse</label>
                <select name="nurse_id">
                    <option value="">Select Nurse</option>
                    <?php while ($nurse = $nurses->fetch_assoc()): ?>
                        <option value="<?php echo $nurse['E_ID']; ?>">
                            <?php echo htmlspecialchars($nurse['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Room</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>