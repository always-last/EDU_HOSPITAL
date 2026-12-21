<?php
require_once "../config/database.php";

$pageTitle = "Patients";

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">

    <?php include "../includes/navbar.php"; ?>

    <div class="page-content">

        <div class="table-container">

            <div class="table-header">
                <h3>Patient List</h3>
                <a href="/hospital_management/patients/add.php" class="btn btn-primary">
                    + Add Patient
                </a>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Phone Numbers</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $sql = "SELECT p.*,
                            GROUP_CONCAT(pp.Phone_No SEPARATOR ', ') AS Phones
                            FROM Patient p
                            LEFT JOIN Patient_Phone pp ON p.P_ID = pp.P_ID
                            GROUP BY p.P_ID
                            ORDER BY p.P_ID DESC";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0):

                        while ($row = $result->fetch_assoc()):
                    ?>

                        <tr>
                            <td><?php echo htmlspecialchars($row['P_ID']); ?></td>

                            <td>
                                <?php echo htmlspecialchars($row['Name']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['DOB']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['Gender'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['Phones'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <div class="action-buttons">

                                    <a class="view-btn"
                                       href="/hospital_management/patients/view.php?id=<?php echo urlencode($row['P_ID']); ?>">
                                        View
                                    </a>

                                    <a class="edit-btn"
                                       href="/hospital_management/patients/edit.php?id=<?php echo urlencode($row['P_ID']); ?>">
                                        Edit
                                    </a>

                                    <a class="delete-btn"
                                       href="/hospital_management/patients/delete.php?id=<?php echo urlencode($row['P_ID']); ?>"
                                       onclick="return confirm('Delete this patient?')">
                                        Delete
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
                                No patients found.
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
