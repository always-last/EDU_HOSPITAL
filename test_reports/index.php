```php
<?php
require_once "../config/database.php";

$pageTitle = "Test Reports";

include "../includes/header.php";
include "../includes/sidebar.php";
?>

<div class="main-content">

    <?php include "../includes/navbar.php"; ?>

    <div class="page-content">

        <div class="table-container">

            <div class="table-header">
                <h3>Test Reports</h3>
                <a href="add.php" class="btn btn-primary">
                    + Add Test Report
                </a>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Patient</th>
                            <th>Test Type</th>
                            <th>Doctor</th>
                            <th>Result</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php

                    $sql = "SELECT
                                t.Report_ID,
                                t.Test_Type,
                                t.Result,
                                p.Name AS PatientName,
                                e.Name AS DoctorName

                            FROM Test_Report t

                            INNER JOIN Patient p
                                ON t.P_ID = p.P_ID

                            INNER JOIN Doctor d
                                ON t.Doctor_ID = d.E_ID

                            INNER JOIN Employee e
                                ON d.E_ID = e.E_ID

                            ORDER BY t.Report_ID DESC";

                    $result = $conn->query($sql);

                    if ($result && $result->num_rows > 0):

                        while ($row = $result->fetch_assoc()):

                    ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($row['Report_ID']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['PatientName']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['Test_Type']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['DoctorName']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($row['Result'] ?? 'Pending'); ?>
                            </td>

                            <td>

                                <div class="action-buttons">

                                    <a class="view-btn"
                                       href="view.php?id=<?php echo urlencode($row['Report_ID']); ?>">
                                        View
                                    </a>

                                    <a class="delete-btn"
                                       href="delete.php?id=<?php echo urlencode($row['Report_ID']); ?>"
                                       onclick="return confirm('Delete this report?')">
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
                                No test reports found.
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
```