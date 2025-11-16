<?php
$modelo = $_GET['modelo'] ?? 'Modelo não informado';
$marca = $_GET['marca'] ?? 'Marca não informada';
$imagem = $_GET['imagem'] ?? '';
$descricao = $_GET['descricao'] ?? 'Sem descrição disponível';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Pedido - <?php echo $modelo; ?></title>
  <style>
    body { font-family: Arial; display: flex; background: #f0f0f0; margin:0; height:100vh; }
    .sidebar { width:220px; background:#000; padding:2rem 1rem; color:#4fc3f7; }
    .sidebar a { color:#4fc3f7; display:block; padding:10px; text-decoration:none; margin-bottom:10px; border-radius:8px; }
    .sidebar a:hover { background:#4fc3f7; color:#000; }
    .main-content { flex:1; padding:2rem; background:#fff; display:flex; justify-content:center; }
    .pedido-box {
      background:#fff; padding:20px; border-radius:15px;
      max-width:600px; width:100%; text-align:center;
      box-shadow:0 5px 20px rgba(0,0,0,0.2);
    }
    img { width:80%; max-width:350px; border-radius:10px; margin:20px 0; }
    button {
      width:100%; padding:14px; border:none; border-radius:10px;
      background:#4fc3f7; font-size:1rem; font-weight:bold; cursor:pointer;
    }
    button:hover { background:#81d4fa; }
  </style>
</head>
<body>

  <div class="sidebar">
    <h2>Menu</h2>
    <a href="telainicial.html">Início</a>
    <a href="empresas.html">Empresas</a>
    <a href="veiculos.html">Veículos</a>
    <a href="customização.html">Customização</a>
    <a href="testdrive.html">Teste Drive</a>
    <a href="suporte.html">Suporte</a>
  </div>

  <div class="main-content">
    <div class="pedido-box">
      <h1><?php echo $modelo; ?></h1>
      <?php if($imagem): ?>
        <img src="<?php echo $imagem; ?>">
      <?php endif; ?>
      <p><?php echo $descricao; ?></p>

      <form action="salvar_pedido.php" method="POST">
        <input type="hidden" name="modelo" value="<?php echo $modelo; ?>">
        <input type="hidden" name="marca" value="<?php echo $marca; ?>">
        <input type="hidden" name="imagem" value="<?php echo $imagem; ?>">
        <input type="hidden" name="descricao" value="<?php echo $descricao; ?>">

        <button type="submit">Confirmar Pedido</button>
      </form>
    </div>
  </div>
</body>
</html>