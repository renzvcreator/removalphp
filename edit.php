<?php
include 'dbconnection.php';


if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM salaries WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    $stmt->close();
}


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salary_per_day = $_POST['salary_per_day'];
    $total_days_worked = $_POST['total_days_worked'];

    $total_salary = $salary_per_day * $total_days_worked;

    $stmt = $conn->prepare("UPDATE salaries SET name = ?, position = ?, salary_per_day = ?, date_range = ?, total_salary = ? WHERE id = ?");
    $stmt->bind_param("ssdidi", $name, $position, $salary_per_day, $total_days_worked, $total_salary, $id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Salary Record</title>
</head>
<body>
    <h1>Edit Salary Record</h1>
    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?= $record['name'] ?>" required><br><br>

        <label for="position">Position:</label>
        <select name="position" id="position" required>
            <option value="Manager" <?= $record['position'] == 'Manager' ? 'selected' : '' ?>>Manager</option>
            <option value="Developer" <?= $record['position'] == 'Developer' ? 'selected' : '' ?>>Developer</option>
            <option value="Designer" <?= $record['position'] == 'Designer' ? 'selected' : '' ?>>Designer</option>
        </select><br><br>

        <label for="salary_per_day">Salary Per Day:</label>
        <input type="number" name="salary_per_day" id="salary_per_day" step="0.01" value="<?= $record['salary_per_day'] ?>" required><br><br>

        <label for="total_days_worked">Total Days Worked:</label>
        <input type="number" name="total_days_worked" id="total_days_worked" value="<?= $record['date_range'] ?>" required><br><br>

        <button type="submit">Update Record</button>
    </form>
</body>
</html>
