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
    <section class="formulario">

        <h2 class="t-formulario">Preencha seus dados para contato</h2><br>

        <form action="validar.php" method="post" id="pedidos" target="">
          <!-- Dados Pessoais -->
          <div class="inputBox">
            <label for="nome" class="labelInput">Nome</label><br>
            <input type="text" id="nome" name="nome" class="inputUser" required>
          </div>
          <br><br>        

          <div class="inputBox">
            <label for="sobrenome" class="labelInput">Sobrenome</label><br>
            <input type="text" id="sobrenome" name="sobrenome" class="inputUser" required>
          </div>
          <br><br>

          <div class="inputBox">
            <label for="email" class="labelInput">E-mail</label><br>
            <input type="email" id="email" name="email" class="inputUser" required>
          </div>
          <br><br>

          <div class="inputBox">
            <label for="telefone" class="labelInput">Telefone</label><br>
            <input type="telefone" id="telefone" name="telefone" class="inputUser" required>
          </div>
          <br><br>

          <!-- Tipos de pacote -->
          <div>
            <p class="t-formulario" >Escolha seu pacote</p><br>
            <div class="li-pacotes">
              <input type="radio" id="essencial" name="pacote" value="Essencial" required>
              <label for="essencial">Pacote Essencial</label><br>

              <input type="radio" id="premium" name="pacote" value="Premium" required>
              <label for="premium">Pacote Premium</label><br>
              
              <input type="radio" id="exclusivo" name="pacote" value="Exclusivo" required>
              <label for="exclusivo">Pacote Exclusivo</label>
            </div>
          </div>
          <br>
          <!-- Periodos -->
          <p class="t-formulario">Selecione um perído de disponinibilidade para o ensaio</p><br>
          <div class="box-datas">
            <div> 
              <label for="periodo1" ></label>
              <input type="date" id="periodo1" name="periodo1" class="datas" required>
            </div>
            <br><div><label id="aL">à</label></div><br>
            <div>
              <label for="periodo2"></label>
              <input type="date" id="periodo2" name="periodo2" class="datas" required>
            </div>
          </div>
          <br>

          <input type="submit" class="botao" name="cadastrar" id="submit">
      </form>
    </section>

    </div>
    <br>
    <br>
    <!-- Rodapé -->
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
    <script>
      document.getElementById('telefone').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, ''); // Remove tudo o que não for número
        if (value.length <= 10) {
          value = value.replace(/(\d{2})(\d{4})(\d{4})/, '($1) $2-$3');
        } else {
          value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
        }
        e.target.value = value;
      });
  </script>
  </body>
</html>