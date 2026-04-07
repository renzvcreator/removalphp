<?php
include 'dbconnection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salary_per_day = $_POST['salary_per_day'];
    $total_days_worked = $_POST['total_days_worked'];

    $total_salary = $salary_per_day * $total_days_worked;

    $stmt = $conn->prepare("INSERT INTO salaries (name, position, salary_per_day, total_days_worked, total_salary) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdid", $name, $position, $salary_per_day, $total_days_worked, $total_salary);
    
    if ($stmt->execute()) {
        echo "Record added successfully!";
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
    <title>Create Salary Record</title>
</head>
<body>
    <h1>Add Salary Record</h1>
    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="position">Position:</label>
        <select name="position" id="position" required>
            <option value="Manager">Manager</option>
            <option value="Developer">Developer</option>
            <option value="Designer">Designer</option>
        </select><br><br>

        <label for="salary_per_day">Salary Per Day:</label>
        <input type="number" name="salary_per_day" id="salary_per_day" step="0.01" required><br><br>

        <label for="total_days_worked">Total Days Worked:</label>
        <input type="number" name="total_days_worked" id="total_days_worked" required><br><br>

        <button type="submit">Add Record</button>
    </form>
    
    <a href="index.php"> View records</a>

</body>
</html>