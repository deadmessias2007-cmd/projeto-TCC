<?php
session_start();

// Dados da conexão
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bd_automoveis";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

// Recebe os dados do formulário
$email = $_POST['email'];
$senha = $_POST['senha'];

// Procura usuário pelo email
$sql = "SELECT * FROM usuarios WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Verifica se encontrou o usuário
if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    $hash_senha = $usuario['senha'];

    // Verifica a senha
    if (password_verify($senha, $hash_senha)) {

        // Cria sessão do usuário
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
        $_SESSION['usuario_email'] = $usuario['email'];

        echo "<script>
                alert('Login realizado com sucesso!');
                window.location.href = 'telainicial.html';
              </script>";
    } else {
        echo "<script>
                alert('Senha incorreta!');
                window.history.back();
              </script>";
    }

} else {
    echo "<script>
            alert('E-mail não encontrado!');
            window.history.back();
          </script>";
}

$stmt->close();
$conn->close();
?>