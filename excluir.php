<?php
// AUTORIA DE: LUCAS ROBERTO, RGM: 11241100264
require_once('conexao.php');

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $bancoDados = new db();
    $link = $bancoDados -> conecta_mysql();

    $sql = "DELETE FROM pedidos WHERE id = $id";
    mysqli_query($link, $sql) or die(mysqli_error($link));
}
header("Location: dados.php");
exit;
?>