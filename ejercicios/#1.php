<?php
/* Crea una clase llamada Cuenta que tendrá los siguientes atributos: titular y 
cantidad (puede tener decimales).
El titular será obligatorio y la cantidad es opcional. Crea dos constructores 
que cumpla lo anterior.

Crea sus métodos get, set y toString.

Tendrá dos métodos especiales:

ingresar(double cantidad): se ingresa una cantidad a la cuenta, si la cantidad introducida 
es negativa, no se hará nada.retirar(double cantidad): se retira una cantidad a la cuenta, 
si restando la cantidad actual a la que nos pasan es negativa, la cantidad de 
la cuenta pasa a ser 0.*/
class cuenta{
    private float $cantidad;
    private string $titular;
    public function __construct($titular,$cantidad=0){
        $this->titular = $titular;
        $this->cantidad = $cantidad;
    }
    public function getTitular(){
        echo $this->titular;
    }
    public function getCantidad(){
        echo $this->cantidad;
}
    public function setTitular($titular){
        echo $this->titular=$titular;
    }
public function setcantidad($cantidad){
        echo $this->cantidad=$cantidad;
}
public function ingresar(float $cantidad){
    $this->cantidad += $cantidad;
    return $this->cantidad;
}
public function restar(float $cantidad){
    $this->cantidad -= $cantidad;
    if ($this->cantidad <= 0){
        return $this->cantidad=0;
    }
    return $this->cantidad;
}
}
$cuenta1= new cuenta("DiscoduroRoer");
$cuenta2= new cuenta("Fernando",300);

$cuenta1->ingresar(300);
$cuenta2->ingresar(400);

$cuenta1->restar(500);
$cuenta2->restar(100);

echo $cuenta1->getCantidad();
echo $cuenta2->getCantidad();

?>