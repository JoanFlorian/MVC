<?php
// Los traits  permiten heredar de multiples clases, problema muy comun en varios lenguajes
//Pueden tener varios metodos y propiedades
trait Emailsender{
    public function sendEmail(){
        echo "Se envia un Email";
    }
}
trait DB{
    public function save(){
        echo "Se guarda en la DB";
    }
}
class invoice{
    //para usar el trait creamos una clase y usamos la palabra use con el nombre del trait
    use Emailsender, DB;
}
$invoice= new invoice();
$invoice->sendEmail();
$invoice->save();

?>