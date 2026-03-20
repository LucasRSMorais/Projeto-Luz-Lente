<?php 
// AUTORIA DE: LUCAS ROBERTO, RGM: 11241100264
require_once('conexao.php');
$bancoDados = new db();
$link = $bancoDados->conecta_mysql();

header("Content-Type: text/plain");
header("Content-Disposition: attachment; filename=tabela_pedidos_" . date("Ymd_His") . ".txt");

$sql = "SELECT id, nome, sobrenome, email, telefone, pacote, periodo1, periodo2, datapedido, situacao FROM pedidos";
$resultado = mysqli_query($link, $sql);

if (!$resultado) {
    die('Erro ao buscar dados: ' . mysqli_error($link));
}

$conteudo = "ID | Nome | Sobrenome | Email | Telefone | Pacote | Data Inicial | Data Final | Data do Pedido | Situação\n";
$conteudo .= str_repeat("-", 120) . "\n";

while ($linha = mysqli_fetch_assoc($resultado)) {
    $conteudo .= "{$linha['id']} | {$linha['nome']} | {$linha['sobrenome']} | {$linha['email']} | {$linha['telefone']} | {$linha['pacote']} | {$linha['periodo1']} | {$linha['periodo2']} | {$linha['datapedido']} | {$linha['situacao']}\n";
}

echo $conteudo;
exit;
?>
