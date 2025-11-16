<?php
// Conexão com o banco
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "bd_automoveis";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Recebendo dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$cpf = $_POST['cpf'];
$senha = $_POST['senha'];
$confirmar = $_POST['confirmar'];

// Verifica se as senhas são iguais
if ($senha !== $confirmar) {
    die("<script>alert('As senhas não coincidem!'); window.history.back();</script>");
}

// Criptografar senha
$hash = password_hash($senha, PASSWORD_DEFAULT);

// Preparar SQL
$sql = "INSERT INTO usuarios (nome, email, cpf, senha) VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $nome, $email, $cpf, $hash);

// Executar
if ($stmt->execute()) {
    echo "<script>
            alert('Conta criada com sucesso!');
            window.location.href = 'telalogin.html';
          </script>";
} else {
    echo "<script>
            alert('Erro ao cadastrar: " . $stmt->error . "');
            window.history.back();
          </script>";
}

$stmt->close();
$conn->close();
?>