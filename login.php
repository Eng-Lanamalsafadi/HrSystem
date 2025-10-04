<?php
session_start();
include "config.php"; 

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
        $error = "Please enter both username and password.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? LIMIT 1");
        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();

            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();

            if ($admin && isset($admin['password']) && password_verify($password, $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['admin'] = $admin['username'];
                header("Location: dashboard.php");
                exit;
            } else {
                $error = "Invalid username or password!";
            }

            $stmt->close();
        } else {
            $error = "Server error (failed to prepare statement).";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>HR System Login</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; }
        form { max-width: 320px; }
        input { width: 100%; padding: 8px; margin: 6px 0; box-sizing: border-box; }
        button { padding: 8px 12px; }
        .error { color: red; }
    </style>
</head>
<body>
    <h2>Login</h2>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" autocomplete="off">
        <label>Username:<br>
            <input type="text" name="username" required>
        </label><br>
        <label>Password:<br>
            <input type="password" name="password" required>
        </label><br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>
