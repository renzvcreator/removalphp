<?php

include 'dbconnection.php';


$sql = "SELECT * FROM salaries";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salary Records</title>
</head>
<body>
    <h1>Salary Records</h1>
    <a href="create.php">Add New Record</a>
    <table border="1">
        <thead>
            <tr>
                <th>Name</th>
                <th>Position</th>
                <th>Salary Per Day</th>
                <th>Days Worked</th>
                <th>Total Salary</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['position'] ?></td>
                    <td><?= $row['salary_per_day'] ?></td>
                    <td><?= $row['total_days_worked'] ?></td>
                    <td><?= $row['total_salary'] ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>">Edit</a>
                        <a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>