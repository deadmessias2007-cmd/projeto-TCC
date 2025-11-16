<?php
// Conexão com o banco
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bd_automoveis";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verifica conexão
if ($conn->connect_error) {
    die("Erro ao conectar: " . $conn->connect_error);
}

// Coleta dados do formulário
$nome = $_POST['nome'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$modelo = $_POST['modelo'];
$data = $_POST['data'];
$estado = $_POST['estado'];

// SQL de inserção
$sql = "INSERT INTO test_drive (nome, email, telefone, modelo, data, estado)
        VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssss", $nome, $email, $telefone, $modelo, $data, $estado);

if ($stmt->execute()) {
    echo "<script>
            alert('Test Drive agendado com sucesso!');
            window.location.href = 'testdrive.html';
          </script>";
} else {
    echo "<script>
            alert('Erro ao salvar test drive: " . $stmt->error . "');
            window.history.back();
          </script>";
}

$stmt->close();
$conn->close();
?>