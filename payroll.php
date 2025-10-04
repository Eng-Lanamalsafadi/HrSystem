<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_salary'])) {
    $employee_id = $_POST['employee_id'];
    $basic_salary = $_POST['basic_salary'];

    $stmt = $conn->prepare("UPDATE employees SET basic_salary = ? WHERE employee_id = ?");
    $stmt->bind_param("di", $basic_salary, $employee_id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT employee_id, first_name, last_name, basic_salary FROM employees");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll Management</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f7f7f7; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #2C3E50; color: white; }
        h2 { color: #2C3E50; }
        button { background-color: #1ABC9C; color: white; border: none; padding: 6px 10px; cursor: pointer; border-radius: 5px; }
        button:hover { background-color: #16A085; }
    </style>
</head>
<body>
    <h2>Payroll Management</h2>
    <table>
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Basic Salary (JD)</th>
            <th>Update</th>
            <th>View Payslip</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <form method="post">
                    <td><?= $row['employee_id'] ?></td>
                    <td><?= htmlspecialchars($row['first_name'] . " " . $row['last_name']) ?></td>
                    <td>
                        <input type="number" step="0.01" name="basic_salary" value="<?= $row['basic_salary'] ?>" required>
                    </td>
                    <td>
                        <input type="hidden" name="employee_id" value="<?= $row['employee_id'] ?>">
                        <button type="submit" name="update_salary">💾 Save</button>
                    </td>
                    <td>
                        <a href="payslip.php?id=<?= $row['employee_id'] ?>">🧾 View</a>
                    </td>
                </form>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
