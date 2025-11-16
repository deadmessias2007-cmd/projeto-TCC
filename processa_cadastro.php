<?php
// Inclui a conexão
include('conexao.php');

// Recebe os dados do formulário
$nome = $_POST['txtnome'];
$email = $_POST['txtemail'];
$senha = $_POST['txtsenha'];
$confirmar = $_POST['confirmar'];

// Verifica se as senhas coincidem
if ($senha !== $confirmar) {
    die("As senhas não coincidem. <a href='criaçãoconta.html'>Tente novamente</a>");
}

// Criptografa a senha antes de salvar
$senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

// Prepara a query
$sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nome, $email, $senha_criptografada);

if ($stmt->execute()) {
    echo "Cadastro realizado com sucesso! <a href='telalogin.html'>Fazer login</a>";
} else {
    echo "Erro ao cadastrar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>