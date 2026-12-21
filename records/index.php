
<?php
require_once "../config/database.php";

$pageTitle = "Patient Records";
include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">

    <?php include "../includes/navbar.php"; ?>

    <div class="page-content">

        <div class="table-container">

            <div class="table-header">
                <h3>Patient Records</h3>
                <a href="add.php" class="btn btn-primary">+ Add Record</a>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Record No.</th>
                            <th>Patient</th>
                            <th>Doctor</th>
                            <th>Record Date</th>
                            <th>Notes</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $sql = "SELECT
                                r.Record_No,
                                r.Record_Date,
                                r.Notes,
                                p.Name AS PatientName,
                                e.Name AS DoctorName
                            FROM records r
                            INNER JOIN patient p
                                ON r.P_ID = p.P_ID
                            INNER JOIN doctor d
                                ON r.Doctor_ID = d.E_ID
                            INNER JOIN employee e
                                ON d.E_ID = e.E_ID
                            ORDER BY r.Record_No DESC";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0):

                        while ($row = $result->fetch_assoc()):

                    ?>

                        <tr>
                            <td><?php echo htmlspecialchars($row['Record_No']); ?></td>

                            <td><?php echo htmlspecialchars($row['PatientName']); ?></td>

                            <td><?php echo htmlspecialchars($row['DoctorName']); ?></td>

                            <td><?php echo htmlspecialchars($row['Record_Date']); ?></td>

                            <td><?php echo htmlspecialchars($row['Notes'] ?? ''); ?></td>

                            <td>
                                <div class="action-buttons">

                                    <a class="view-btn"
                                       href="view.php?id=<?php echo urlencode($row['Record_No']); ?>">
                                        View
                                    </a>

                                    <a class="edit-btn"
                                       href="edit.php?id=<?php echo urlencode($row['Record_No']); ?>">
                                        Edit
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
                                No records found.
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
