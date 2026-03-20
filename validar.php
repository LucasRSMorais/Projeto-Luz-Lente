<?php
// validar.php
// AUTORIA DE: LUCAS ROBERTO, RGM: 11241100264
require_once('conexao.php');

// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Captura os dados do formulário
    $nome = $_POST["nome"];
    $sobrenome = $_POST["sobrenome"];
    $email = $_POST["email"];
    $telefone = $_POST["telefone"];
    $pacote = $_POST["pacote"];
    $periodo1 = $_POST["periodo1"];
    $periodo2 = $_POST["periodo2"];
    $data = date('Y/m/d');

    // Conexão com o banco de dados
    $bancoDados = new db();
    $link = $bancoDados->conecta_mysql();

    // Comando SQL de inserção
    $sql = "INSERT INTO pedidos (nome, sobrenome, email, telefone, pacote, periodo1, periodo2, datapedido, situacao) 
            VALUES ('$nome', '$sobrenome', '$email', '$telefone', '$pacote', '$periodo1', '$periodo2', '$data', 'Aguardando')";

    $resultado = mysqli_query($link, $sql);

    // Verifica se deu certo
    if ($resultado) {
        // Redireciona para a página de confirmação
        header("Location: dados.php");
        exit();
    } else {
        // Exibe erro (se quiser, pode customizar uma página de erro)
        echo "Erro ao inserir no banco de dados: " . mysqli_error($link);
    }
} else {
    // Se a requisição não for POST, redireciona para o formulário
    header("Location: formulario.html");
    exit();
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
        </ul>
      </nav>
    </header>
    <!-- Main -->
    <br>

    <br>
    <section class="formulario">
        <h2>ENVIADO!</h2>
        <br>
        <label> Cadastro realizado com Sucesso!</label>
        <br><br>
        <label class="contato"> Minha equipe entrará em contato. Até breve!</label>
        <br><br><br>
        <a href="index.html" class="btn">VOLTAR</a>
        <br><br>
    </section>
    </div>
    <br><br>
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
    <style>
      .contato{
        text-decoration: #6be5f2 underline;
      }
      .con {
        flex: 1;
      }
    </style>
  </body>
</html>