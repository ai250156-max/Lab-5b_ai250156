<?php
require_once "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $password = $_POST["password"] ?? "";
    $role = trim($_POST["role"] ?? "");

    if ($matric === "" || $name === "" || $password === "" || $role === "") {
        $message = "Please fill in all fields and select a role.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $matric, $name, $hashedPassword, $role);

        if ($stmt->execute()) {
            $message = "Registered! <a href='login.php'>Go to Login</a>";
        } else {
            $message = "Error: " . htmlspecialchars($stmt->error);
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>
<body>
    <h2>Register</h2>
    <form method="POST" action="register.php">
        <label>Matric: <input type="text" name="matric" maxlength="10" required></label><br><br>
        <label>Name: <input type="text" name="name" maxlength="100" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <label>Role:
            <select name="role" required>
                <option value="">Please select</option>
                <option value="lecturer">lecturer</option>
                <option value="student">student</option>
            </select>
        </label><br><br>
        <button type="submit">Submit</button>
    </form>

    <?php if ($message !== ""): ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>

    <p><a href="login.php">Login</a></p>
</body>
</html>