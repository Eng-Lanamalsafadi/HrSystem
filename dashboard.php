<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include 'header.php';


$totalEmployees = 25;
$totalDepartments = 5;
$pendingLeaves = 3;

$recentLeaves = [
    ['employee' => 'kalled', 'days' => 2, 'status' => 'Pending'],
    ['employee' => 'jana', 'days' => 1, 'status' => 'Approved'],
    ['employee' => 'leen', 'days' => 3, 'status' => 'Pending'],
];
?>

<div class="content">
    <h2>Dashboard</h2>
    
    <div style="display:flex; gap: 20px; margin-bottom: 20px;">
        <div style="padding:20px; background:#f4f4f4; flex:1; text-align:center;">
            <h3>Total Employees</h3>
            <p style="font-size:24px; font-weight:bold;"><?= $totalEmployees ?></p>
        </div>
        <div style="padding:20px; background:#f4f4f4; flex:1; text-align:center;">
            <h3>Total Departments</h3>
            <p style="font-size:24px; font-weight:bold;"><?= $totalDepartments ?></p>
        </div>
        <div style="padding:20px; background:#f4f4f4; flex:1; text-align:center;">
            <h3>Pending Leaves</h3>
            <p style="font-size:24px; font-weight:bold;"><?= $pendingLeaves ?></p>
        </div>
    </div>

    <h3>Recent Leave Requests</h3>
    <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
        <tr style="background:#ddd;">
            <th>Employee</th>
            <th>Days</th>
            <th>Status</th>
        </tr>
        <?php foreach($recentLeaves as $leave): ?>
        <tr>
            <td><?= htmlspecialchars($leave['employee']) ?></td>
            <td><?= $leave['days'] ?></td>
            <td><?= $leave['status'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include 'footer.php'; ?>
