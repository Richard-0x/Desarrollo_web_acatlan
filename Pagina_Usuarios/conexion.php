
<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "ptar_acatlan";
$puerto = 3306;

$conn = new mysqli($host, $user, $password, $database, $puerto);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>

