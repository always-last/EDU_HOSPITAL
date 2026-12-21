<?php
require_once "../config/database.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM Room WHERE R_ID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$room) {
    header("Location: index.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $type = trim($_POST['type']);
    $capacity = (int)$_POST['capacity'];
    $availability = $_POST['availability'];
    $nurseId = !empty($_POST['nurse_id']) ? (int)$_POST['nurse_id'] : null;

    if ($type === "" || $capacity <= 0) {
        $error = "Enter valid room information.";
    } else {
        $stmt = $conn->prepare(
            "UPDATE Room
             SET Type = ?, Capacity = ?, Availability = ?, E_ID = ?
             WHERE R_ID = ?"
        );

        $stmt->bind_param("sisii", $type, $capacity, $availability, $nurseId, $id);

        if ($stmt->execute()) {
            $stmt->close();
            header("Location: index.php");
            exit;
        }

        $error = "Unable to update room.";
        $stmt->close();
    }
}

$nurses = $conn->query(
    "SELECT n.E_ID, e.Name
     FROM Nurse n JOIN Employee e ON n.E_ID=e.E_ID
     ORDER BY e.Name"
);

$pageTitle = "Edit Room";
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
    <h3 class="form-heading">Edit Room</h3>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group">
                <label>Room Type</label>
                <input name="type" value="<?php echo htmlspecialchars($room['Type']); ?>" required>
            </div>

            <div class="form-group">
                <label>Capacity</label>
                <input type="number" name="capacity" min="1"
                       value="<?php echo $room['Capacity']; ?>" required>
            </div>

            <div class="form-group">
                <label>Availability</label>
                <select name="availability">
                    <?php foreach (['Available', 'Occupied'] as $status): ?>
                        <option value="<?php echo $status; ?>"
                            <?php echo $room['Availability'] === $status ? 'selected' : ''; ?>>
                            <?php echo $status; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Supervising Nurse</label>
                <select name="nurse_id">
                    <option value="">Select Nurse</option>
                    <?php while ($nurse = $nurses->fetch_assoc()): ?>
                        <option value="<?php echo $nurse['E_ID']; ?>"
                            <?php echo (int)$room['E_ID'] === (int)$nurse['E_ID'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($nurse['Name']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-primary">Update Room</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
</div>
<?php include "../includes/footer.php"; ?>
</div>