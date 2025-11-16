<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    die("<script>alert('Você precisa estar logado para fazer pedidos!'); 
         window.location.href='telalogin.html';</script>");
}

$conn = new mysqli("localhost", "root", "", "bd_automoveis");

$modelo = $_POST['modelo'];
$marca = $_POST['marca'];
$imagem = $_POST['imagem'];
$descricao = $_POST['descricao'];

$sql = "INSERT INTO pedidos (usuario_id, modelo, marca, imagem, descricao)
        VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("issss", $_SESSION['usuario_id'], $modelo, $marca, $imagem, $descricao);

if ($stmt->execute()) {
    echo "<script>alert('Pedido feito com sucesso!'); window.location='veiculos.html';</script>";
} else {
    echo "<script>alert('Erro ao fazer pedido: " . $stmt->error . "');</script>";
}
?>