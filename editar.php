<?php 
// AUTORIA DE: LUCAS ROBERTO, RGM: 11241100264
  require_once('conexao.php');
  $bancoDados = new db();
  $link = $bancoDados->conecta_mysql();

  if(isset($_GET['id'])){
    $id = $_GET['id'];

    $sql = "SELECT * FROM pedidos WHERE id = $id";
    $resultado = mysqli_query($link,$sql);

    if(mysqli_num_rows($resultado) == 1){
      $dados = mysqli_fetch_assoc($resultado);
  } else{
      echo"Pedido não encontrado.";
    exit;
  }
} else {
    echo "ID não informado.";
    exit;
}

  if($_SERVER['REQUEST_METHOD' ] == 'POST'){
    $novoNome = $_POST['nome'] ?? '';
    $novoSobrenome = $_POST['sobrenome'] ?? '';
    $novoEmail = $_POST['email'] ?? '';
    $novoTelefone = $_POST['telefone'] ?? '';
    $novoPacote = $_POST['pacote'] ?? '';
    $novoPeriodo1 = $_POST['periodo1'] ?? '';
    $novoPeriodo2 = $_POST['periodo2'] ?? '';
    $novoSituacao = $_POST['situacao'] ?? '';

    $sqlUpdate = "UPDATE pedidos SET
                nome = '$novoNome',
                sobrenome = '$novoSobrenome',
                email = '$novoEmail',
                telefone = '$novoTelefone',
                pacote = '$novoPacote',
                periodo1 = '$novoPeriodo1',
                periodo2 = '$novoPeriodo2',
                situacao = '$novoSituacao'
              WHERE id = $id";

    if (mysqli_query($link,$sqlUpdate)){
        header("Location: dados.php");
        exit;
    } else {
      echo "Erro ao atualizar.";
  }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <link
      rel="icon"
      href="img/logos/logotipo2_luz_lente (1).svg"
      type="image/x-icon"
    />
    <script src="scripts/index.js"></script>
    <title>Luz & Lente</title>
  </head>
  <!-- AUTORIA DE: LUCAS ROBERTO, RGM: 11241100264 -->
  <!-- CABEÇALHO -->
  <body>
    <header>
      <nav>
        <div>
            <a href="admin.php">
              <figure>
                <img
                  class="logo-nav"
                  src="img/logos/icon_luz_lente.svg"
                  alt="logotipo Luz e Lente"
                />
              </figure>
            </a>
          </div>
          <h1 class="logo">Luz & Lente</h1>
          <ul class="nav-list">
            <li><a href="index.html">INICIO</a></li>
            <li><a href="pacotes.html">PACOTES</a></li>
            <li><a href="#CONTATO">CONTATO</a></li>
            <li><a href="sobre.html">SOBRE</a></li>
            <li><a href="dados.php">PEDIDOS</a></li>
        </ul>
      </nav>
    </header>
    <!-- Main -->
    <br>
    <section class="conteudo">
      <h1 id="Slogan">Seu Olhar, Nossa Lente</h1>
    </section>
    <br>
    <section class="formulario" id="dados">
      <h2>Editar Pedido</h2>
      <form action="" method="post" id="pedidos">
          <!-- Dados Pessoais -->
          <div class="inputBox">
            <label for="nome" class="labelInput">Nome</label><br>
            <input type="text" id="nome" name="nome" class="inputUser" value="<?php echo $dados['nome']; ?>" required>
          </div>
          <br><br>        

          <div class="inputBox">
            <label for="sobrenome" class="labelInput">Sobrenome</label><br>
            <input type="text" id="sobrenome" name="sobrenome" class="inputUser" value="<?php echo $dados['sobrenome']; ?>" required>
          </div>
          <br><br>

          <div class="inputBox">
            <label for="email" class="labelInput">E-mail</label><br>
            <input type="email" id="email" name="email" class="inputUser" value="<?php echo $dados['email']; ?>" required>
          </div>
          <br><br>

          <div class="inputBox">
            <label for="telefone" class="labelInput">Telefone</label><br>
            <input type="telefone" id="telefone" name="telefone" class="inputUser" value="<?php echo $dados['telefone']; ?>" required>
          </div>
          <br><br>

          <!-- Tipos de pacote -->
          <div>
            <p class="t-formulario" >Escolha seu pacote</p><br>
            <div class="li-pacotes">
              <input type="radio" id="essencial" name="pacote" value="Essencial" <?php if ($dados['pacote'] == 'Essencial') echo 'checked'; ?> required>
              <label for="essencial">Pacote Essencial</label><br>

              <input type="radio" id="premium" name="pacote" value="Premium" <?php if ($dados['pacote'] == 'Premium') echo 'checked'; ?> required>
              <label for="premium">Pacote Premium</label><br>
              
              <input type="radio" id="exclusivo" name="pacote" value="Exclusivo" <?php if ($dados['pacote'] == 'Exclusivo') echo 'checked'; ?> required>
              <label for="exclusivo">Pacote Exclusivo</label>
            </div>
          </div>

          <div>
            <p class="t-formulario" >Defina a situação</p><br>
            <div class="li-pacotes">
              <input type="radio" id="aguardando" name="situacao" value="Aguardando" <?php if ($dados['situacao'] == 'Aguardando') echo 'checked'; ?> required>
              <label for="aguardando">Aguardando</label><br>

              <input type="radio" id="atendido" name="situacao" value="Atendido" <?php if ($dados['situacao'] == 'Atendido') echo 'checked'; ?> required>
              <label for="atendido">Atendido</label><br>

              <input type="radio" id="confirmado" name="situacao" value="Confirmado" <?php if ($dados['situacao'] == 'Confirmado') echo 'checked'; ?> required>
              <label for="confirmado">Confirmado</label><br>

              <input type="radio" id="recusado" name="situacao" value="Recusado" <?php if ($dados['situacao'] == 'Recusado') echo 'checked'; ?> required>
              <label for="recusado">Recusado</label><br>

              <input type="radio" id="cancelado" name="situacao" value="Cancelado" <?php if ($dados['situacao'] == 'Cancelado') echo 'checked'; ?> required>
              <label for="cancelado">Cancelado</label><br>
            </div>
          </div>
          <br>
          <!-- Periodos -->
          <p class="t-formulario">Perído de disponinibilidade para o ensaio</p><br>
          <div class="box-datas">
            <div> 
              <label for="periodo1" ></label>
              <input type="date" id="periodo1" name="periodo1" class="datas" value="<?php echo $dados['periodo1']; ?>" required>
            </div>
            <br><div><label id="aL">à</label></div><br>
            <div>
              <label for="periodo2"></label>
              <input type="date" id="periodo2" name="periodo2" value="<?php echo $dados['periodo2']; ?>" class="datas" required>
            </div>
          </div>
          <br>

          <input type="submit" class="btn" value="ATUALIZAR">
          <br><br><br>
          <a href="dados.php" class="btn">CANCELAR</a>
      </form>
    </section>
    <br>
    <br>
    <!-- Rodapé -->
    <a href="#" id="CONTATO"></a>
    <footer class="footer" id="CONTATO">
        <div class="container">
            <div class="footer-top">
            <a href="#" class="brand">Luz & Lente</a>
            <ul class="menu-footer">
                <li><a href="index.html">Início</a></li>
                <li><a href="pacotes.html">Pacotes</a></li>
                <li><a href="#CONTATO">Contato</a></li>
                <li><a href="sobre.html">Sobre mim</a></li>
            </ul>
            <ul class="media-icons">
                <li>
                <a href="https://instagram.com" target="_blank" aria-label="Instagram">
                    <img src="img/logos/instagram-2016-5.svg" alt="Instagram" />
                </a>
                </li>
                <li>
                <a href="https://wa.me/5511940028922?text=Ol%C3%A1%2C%0AGostaria%20de%20fechar%20um%20pacote%20de%20ensaio%20fotogr%C3%A1fico." target="_blank" aria-label="WhatsApp">
                    <img src="img/logos/whatsapp-8.svg" alt="WhatsApp" />
                </a>
                </li>
                <li>
                <a href="https://facebook.com" target="_blank" aria-label="Facebook">
                    <img src="img/logos/facebook-3-2.svg" alt="Facebook" />
                </a>
                </li>
            </ul>
            <p>Seu Olhar, Nossa Lente</p>
            <p>Contato: luzlenteoficial@yahoo.com</p>
        </div>
    </footer>
  </body>
</html>