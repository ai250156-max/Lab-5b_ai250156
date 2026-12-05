<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}

require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $matric = trim($_POST["matric"] ?? "");
    $name = trim($_POST["name"] ?? "");
    $accessLevel = trim($_POST["accessLevel"] ?? "");

    $stmt = $conn->prepare("UPDATE users SET name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("sss", $name, $accessLevel, $matric);
    $stmt->execute();
    $stmt->close();

    header("Location: users.php");
    exit;
}

$matric = trim($_GET["matric"] ?? "");
$stmt = $conn->prepare("SELECT matric, name, role AS accessLevel FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    header("Location: users.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h1>Update User</h1>
    <form method="POST" action="update.php">
        <label>Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user["matric"]); ?>" readonly></label><br><br>
        <label>Name <input type="text" name="name" value="<?php echo htmlspecialchars($user["name"]); ?>" required></label><br><br>
        <label>Access Level <input type="text" name="accessLevel" value="<?php echo htmlspecialchars($user["accessLevel"]); ?>" required></label><br><br>
        <button type="submit">Update</button>
        <a href="users.php">Cancel</a>
    </form>
</body>
</html>