<?php
$db_host = "localhost";     
$db_user = "root";         
$db_pass = "";             
$db_name = "tarefasdb";    

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}

?>

