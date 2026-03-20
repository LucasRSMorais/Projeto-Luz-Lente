<?php
// AUTORIA DE: LUCAS ROBERTO, RGM: 11241100264
class db{
    private $host='localhost';
    private $usuario='root';
    private $senha='';
    private $database='bdLuzlente';
 
    public function conecta_mysql(){
        $con=mysqli_connect($this->host, $this->usuario, $this->senha, $this->database);
 
        return $con;
 
    }
}
 
?>