<?php
session_start();
if (!isset($_SESSION["matric"])) {
    header("Location: login.php");
    exit;
}

require_once "config.php";
$result = $conn->query("SELECT matric, name, role AS accessLevel FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Users</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 6px 10px; }
    </style>
</head>
<body>
    <p>
        Hi, <?php echo htmlspecialchars($_SESSION["name"]); ?> |
        <a href="register.php">Register</a> |
        <a href="logout.php">Logout</a>
    </p>

    <table>
        <tr>
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row["matric"]); ?></td>
                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                <td><?php echo htmlspecialchars($row["accessLevel"]); ?></td>
                <td>
                    <a href="update.php?matric=<?php echo urlencode($row["matric"]); ?>">Update</a>
                    <a href="delete.php?matric=<?php echo urlencode($row["matric"]); ?>" onclick="return confirm('Delete this user?');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
