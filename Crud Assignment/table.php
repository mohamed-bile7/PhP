<?php
require 'crud.php';
$result = ReadAll($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Students</h2>
    <p>Total students: <?= count($result['data']) ?></p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Phone</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result['data'] as $student) { ?>
                <tr>
                    <td><?= $student['id'] ?></td>
                    <td><?= htmlspecialchars($student['fullname']) ?></td>
                    <td><?= htmlspecialchars($student['phone'] ?? '') ?></td>
                </tr>
            <?php } ?>
            <?php if (empty($result['data'])) { ?>
                <tr><td colspan="3">No students registered yet.</td></tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
