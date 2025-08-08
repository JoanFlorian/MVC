<?php 
// Es un contrato similar a las clases abastractas, sin metodos que son implementados ni propiedades 
// solamente tiene metodos por implementar
interface SendInterface{
    public function send(string $message);
}
interface SaveInterface{
    public function save();
}

// Cuando usamos interfaces podemos implementar varias en una clase, mientras que con una clase 
// abstracta solamente podemos heredar de una de ellas y no varias.
class Document implements SendInterface, SaveInterface{
    public function send($messge){
        echo "Se envia la venta $messge"; 
    }
    public function save(){
        echo "Se guarda la venta en la nube "; 
    }
}

class BeerRepository implements SendInterface, SaveInterface{
    public function send($messge){
        echo "Se envia la venta $messge"; 
    }
    public function save(){
        echo "Se guarda en una bd"; 
    }
}
    // cuando definimos que una propieda va a tener en sus propiedades una interfaz esl tipo de dato 
    // que le deberemos de pasar sera un objeto que si o si implemente esa interfaz, esto nos da 
    //ventajas como de darle el propio comportamiento a un objeto dependiendo de la clase que 
    //implemente automaticamente.
class SaveProcces{
    public SaveInterface $savemessage;
    public function __construct(SaveInterface $savemessage){
        $this->savemessage = $savemessage;
    }
    public function keep(){
        $this->savemessage->save();
    }   
}
$beer = new BeerRepository();
$doc= new Document();
$procces= new SaveProcces($doc);
$procces1= new SaveProcces($beer);
$procces->keep();
$procces1->keep();

?>