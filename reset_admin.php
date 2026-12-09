<?php
require_once 'config.php';

$username = 'john';
$password = '2626';
$full_name = 'Attendance Administrator';

$check = $pdo->query("SELECT id FROM admins ORDER BY id ASC LIMIT 1");
$admin = $check->fetch();

if ($admin) {
    $stmt = $pdo->prepare("
        UPDATE admins
        SET username = ?, password = ?, full_name = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $username,
        password_hash($password, PASSWORD_DEFAULT),
        $full_name,
        $admin['id']
    ]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO admins (username, password, full_name)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $username,
        password_hash($password, PASSWORD_DEFAULT),
        $full_name
    ]);
}

echo "Admin account updated successfully!";
?>