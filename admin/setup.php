<?php
/**
 * Run this file ONCE in your browser after importing database.sql:
 *   http://localhost/food-ordering/admin/setup.php
 * It creates the default admin login: username = admin | password = admin123
 * Delete this file (or rename it) once setup is done, so no one else can re-run it.
 */
require '../config.php';

$username = 'admin';
$password = 'admin123';

$check = mysqli_query($conn, "SELECT id FROM admins WHERE username = '$username'");
if (mysqli_num_rows($check) > 0) {
    echo "Admin account already exists. Login karein: <a href='login.php'>admin/login.php</a>";
    exit;
}

$hash = password_hash($password, PASSWORD_BCRYPT);
mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('$username', '$hash')");

echo "Admin account ban gaya!<br>";
echo "Username: <strong>admin</strong><br>";
echo "Password: <strong>admin123</strong><br><br>";
echo "<a href='login.php'>Ab yahan se login karein &rarr;</a><br><br>";
echo "<em>Suraksha ke liye is setup.php file ko ab delete kar dein.</em>";
