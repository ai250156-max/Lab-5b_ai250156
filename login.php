<?php
session_start();
require_once "config.php";
$loginFailed = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
    $stmt->bind_param("s", $matric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row["password"]) || $password === $row["password"]) {
            session_regenerate_id(true);
            $_SESSION["matric"] = $row["matric"];
            $_SESSION["name"] = $row["name"];
            $_SESSION["role"] = $row["role"];
            header("Location: users.php");
            exit;
        }
    }
    $loginFailed = true;
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <?php if ($loginFailed): ?>
        <p>Invalid username or password, try <a href="login.php">login</a> again.</p>
    <?php else: ?>
        <h2>Login</h2>
        <form method="POST" action="login.php">
            <label>Matric: <input type="text" name="matric" maxlength="10" required></label><br><br>
            <label>Password: <input type="password" name="password" required></label><br><br>
            <button type="submit">Login</button>
        </form>
        <p><a href="register.php">Register</a> here if you have not.</p>
    <?php endif; ?>
</body>
</html>