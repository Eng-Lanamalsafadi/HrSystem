<?php
session_start();
include "config.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    die("Employee ID not provided.");
}

$employee_id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT first_name, last_name, basic_salary FROM employees WHERE employee_id = ?");
$stmt->bind_param("i", $employee_id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();

if (!$employee) {
    die("Employee not found.");
}

$basic = $employee['basic_salary'];
$bonus = $basic * 0.05; //  5%
$tax = $basic * 0.07;   // خصم  7%
$total = $basic + $bonus - $tax;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payslip</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background-color: #f9f9f9; }
        .payslip { background-color: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); width: 400px; margin: auto; }
        h2 { text-align: center; color: #2C3E50; }
        p { margin: 10px 0; }
        .total { font-weight: bold; color: #16A085; }
        .back { display: block; text-align: center; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="payslip">
        <h2>Payslip</h2>
        <p><strong>Name:</strong> <?= htmlspecialchars($employee['first_name'] . " " . $employee['last_name']) ?></p>
        <p><strong>Basic Salary:</strong> <?= number_format($basic, 2) ?> JD</p>
        <p><strong>Bonus (5%):</strong> <?= number_format($bonus, 2) ?> JD</p>
        <p><strong>Tax (7%):</strong> <?= number_format($tax, 2) ?> JD</p>
        <p class="total"><strong>Total Pay:</strong> <?= number_format($total, 2) ?> JD</p>
        <a class="back" href="payroll.php">← Back to Payroll</a>
    </div>
</body>
</html>
