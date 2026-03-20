<?php
  require_once('conexao.php');
  $bancoDados = new db();
  $link = $bancoDados->conecta_mysql();

  $sql = "SELECT id, nome, sobrenome, email, telefone, pacote, periodo1, periodo2, datapedido, situacao FROM pedidos";
  $resultado = mysqli_query($link, $sql);
  if (!$resultado) {
  die('Erro na consulta: ' . mysqli_error($link));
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
      <h2>Usuários Cadastrados</h2>
      <input type="text" id="filtroTabela" placeholder="Pesquisar na tabela..." class="campo-pesquisa">
      <?php if(mysqli_num_rows($resultado) > 0): ?>
      <table class="tabela-usuarios">
        <tr class="tabela-cabecalho">
          <th>ID</th>
          <th>Nome</th>
          <th>Sobrenome</th>
          <th>E-mail</th>
          <th>Telefone</th>
          <th>Pacote</th>
          <th>Data Inicial</th>
          <th>Data Final</th>
          <th>Data do Pedido</th>
          <th>Situação</th>
          <th>Ações</th>
        </tr>
        <?php while($linha = mysqli_fetch_assoc($resultado)): ?>
          <tr>
            <td><?php echo $linha['id']; ?></td>
            <td><?php echo $linha['nome']; ?></td>
            <td><?php echo $linha['sobrenome']; ?></td>
            <td><?php echo $linha['email']; ?></td>
            <td><?php echo $linha['telefone']; ?></td>
            <td><?php echo $linha['pacote']; ?></td>
            <td><?php echo $linha['periodo1']; ?></td>
            <td><?php echo $linha['periodo2']; ?></td>
            <td><?php echo $linha['datapedido']; ?></td>
            <td><?php echo $linha['situacao']; ?></td>
            <td class="acoes">
              <a class="botao-acao editar" href="editar.php?id=<?php echo $linha['id']; ?>">EDITAR</a>
              <a class="botao-acao excluir" href="excluir.php?id=<?php echo $linha['id']; ?>" onclick="return confirm('Tem certeza que deseja exluir este pedido?');">EXCLUIR</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <p>Nenhum pedido encontrado.</p>
      <?php endif; ?>
      </table>
      
      <br><br>
      <div class="botoes-dados">
        <a href="admin.php" class="btn">VOLTAR</a>
        <a href="baixar_tabela.php" class="btn">BAIXAR TABELA</a>
      </div>
    </section>
    <br>
    <br>
    <!-- Rodapé -->
    <footer class="footer" id="CONTATO">
        <div class="contaputer">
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
    <script>
      document.getElementById('filtroTabela').addEventListener('keyup', function () {
        var filtro = this.value.toLowerCase();
        var linhas = document.querySelectorAll('.tabela-usuarios tbody tr');

        linhas.forEach(function (linha) {
          var textoLinha = linha.textContent.toLowerCase();
          linha.style.display = textoLinha.includes(filtro) ? '' : 'none';
        });
      });
    </script> 
  </body>
</html>