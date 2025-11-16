<?php
$servidor = "localhost";     
$usuario  = "root";           
$senha    = "";               
$banco    = "website_automobilistico";

// Criar conexão
$conn = new mysqli($servidor, $usuario, $senha, $banco);

// Verificar erro de conexão
if ($conn->connect_error) {
    die("Falha na conexão com o banco de dados: " . $conn->connect_error);
}

// Define charset para UTF-8 (evita problemas com acentuação)
if (!$conn->set_charset("utf8mb4")) {
    die("Erro ao configurar charset: " . $conn->error);
}

// Se quiser testar:
// echo "Conexão estabelecida!";
?>