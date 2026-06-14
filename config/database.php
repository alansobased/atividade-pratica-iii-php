<?php
function conectar() {
    $host = 'localhost';
    $user = 'admin';
    $pass = 'senha123';
    $dbname = 'rede_social';
    
    $conn = mysqli_connect($host, $user, $pass, $dbname);
    if (!$conn) {
        die('Erro na conexão: ' . mysqli_connect_error());
    }
    mysqli_set_charset($conn, 'utf8');
    return $conn;
}
?>