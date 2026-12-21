
<?php
require_once "../config/database.php";

$pageTitle = "Room Assignments";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">
    <?php include "../includes/navbar.php"; ?>

    <div class="page-content">
        <div class="table-container">

            <div class="table-header">
                <h3>Room Assignments</h3>
                <a href="assign.php" class="btn btn-primary">+ Assign Room</a>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>Patient</th>
                            <th>Room ID</th>
                            <th>Room Type</th>
                            <th>Admission Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $sql = "SELECT
                                    ra.*,
                                    p.Name AS PatientName,
                                    r.Type AS RoomType
                                FROM room_assignment ra
                                JOIN patient p ON ra.P_ID = p.P_ID
                                JOIN rooms r ON ra.R_ID = r.R_ID
                                ORDER BY ra.Admit_Date DESC";

                        $result = $conn->query($sql);

                        if ($result && $result->num_rows > 0):
                            while ($row = $result->fetch_assoc()):
                        ?>

                            <tr>
                                <td><?php echo htmlspecialchars($row['P_ID']); ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['PatientName']); ?>
                                </td>

                                <td><?php echo htmlspecialchars($row['R_ID']); ?></td>

                                <td>
                                    <?php echo htmlspecialchars($row['RoomType']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($row['Admit_Date']); ?>
                                </td>

                                <td>
                                    <div class="action-buttons">
                                        <a class="view-btn"
                                           href="view.php?p_id=<?php echo urlencode($row['P_ID']); ?>&r_id=<?php echo urlencode($row['R_ID']); ?>">
                                            View
                                        </a>

                                        <a class="delete-btn"
                                           href="discharge.php?p_id=<?php echo urlencode($row['P_ID']); ?>&r_id=<?php echo urlencode($row['R_ID']); ?>"
                                           onclick="return confirm('Discharge this patient?')">
                                            Discharge
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        <?php
                            endwhile;
                        else:
                        ?>

                            <tr>
                                <td colspan="6" class="empty-state">
                                    No room assignments found.
                                </td>
                            </tr>

                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <?php include "../includes/footer.php"; ?>
</div>
