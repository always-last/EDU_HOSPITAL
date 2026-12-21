```php
<?php
require_once "../config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $patientId = (int)$_POST['patient_id'];
    $roomId = (int)$_POST['room_id'];
    $admitDate = $_POST['admit_date'];

    $conn->begin_transaction();

    try {

        $stmt = $conn->prepare(
            "SELECT P_ID FROM room_assignment WHERE P_ID = ? FOR UPDATE"
        );

        $stmt->bind_param("i", $patientId);
        $stmt->execute();

        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($existing) {
            throw new Exception("This patient already has a room assignment.");
        }

        $stmt = $conn->prepare(
            "SELECT R_ID, Capacity FROM rooms WHERE R_ID = ? FOR UPDATE"
        );

        $stmt->bind_param("i", $roomId);
        $stmt->execute();

        $room = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$room) {
            throw new Exception("Selected room does not exist.");
        }

        $stmt = $conn->prepare(
            "SELECT COUNT(*) AS total
             FROM room_assignment
             WHERE R_ID = ?"
        );

        $stmt->bind_param("i", $roomId);
        $stmt->execute();

        $count = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ((int)$count['total'] >= (int)$room['Capacity']) {
            throw new Exception("The selected room is already full.");
        }

        $stmt = $conn->prepare(
            "INSERT INTO room_assignment (P_ID, R_ID, Admit_Date)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param("iis", $patientId, $roomId, $admitDate);
        $stmt->execute();
        $stmt->close();

        $conn->commit();

        header("Location: index.php");
        exit;

    } catch (Throwable $e) {

        $conn->rollback();
        $error = $e->getMessage();
    }
}

$patients = $conn->query(
    "SELECT P_ID, Name FROM patient ORDER BY Name"
);

$rooms = $conn->query(
    "SELECT r.R_ID, r.Type, r.Capacity,
            (SELECT COUNT(*)
             FROM room_assignment ra
             WHERE ra.R_ID = r.R_ID) AS Occupied
     FROM rooms r
     ORDER BY r.R_ID"
);

$pageTitle = "Assign Room";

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

            <h3 class="form-heading">Assign Patient to Room</h3>

            <form method="POST">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Patient *</label>

                        <select name="patient_id" required>
                            <option value="">Select Patient</option>

                            <?php while ($patient = $patients->fetch_assoc()): ?>
                                <option value="<?php echo $patient['P_ID']; ?>">
                                    <?php echo htmlspecialchars($patient['Name']); ?>
                                    (ID: <?php echo $patient['P_ID']; ?>)
                                </option>
                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Room *</label>

                        <select name="room_id" required>
                            <option value="">Select Room</option>

                            <?php while ($room = $rooms->fetch_assoc()): ?>

                                <?php if ((int)$room['Occupied'] < (int)$room['Capacity']): ?>
                                    <option value="<?php echo $room['R_ID']; ?>">
                                        Room <?php echo $room['R_ID']; ?> -
                                        <?php echo htmlspecialchars($room['Type']); ?>
                                        (<?php echo $room['Occupied']; ?>/<?php echo $room['Capacity']; ?> occupied)
                                    </option>
                                <?php endif; ?>

                            <?php endwhile; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Admission Date *</label>

                        <input
                            type="date"
                            name="admit_date"
                            value="<?php echo date('Y-m-d'); ?>"
                            required
                        >
                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="btn btn-primary">
                        Assign Room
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
```