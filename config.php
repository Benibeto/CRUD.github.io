
<?php
$host = "sql212.infinityfree.com"; 
$user = "if0_42330232";             
$pass = "WTAAzfoip8c"; 
$db   = "if0_42330232_XXX";   

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

?>