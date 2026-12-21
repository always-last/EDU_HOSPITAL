
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($pageTitle)) {
    $pageTitle = "Hospital Management System";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?php echo htmlspecialchars($pageTitle); ?> | Hospital Management</title>

    <link rel="stylesheet" href="/hospital_management/css/style.css?v=2">
    <link rel="stylesheet" href="/hospital_management/css/forms.css?v=2">
    <link rel="stylesheet" href="/hospital_management/css/tables.css?v=2">
    <link rel="stylesheet" href="/hospital_management/css/dashboard.css?v=3">
</head>
<body>
