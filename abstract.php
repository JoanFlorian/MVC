<?php
// Las clases abstractas no pueden instanciar objetos pero serviran como base 
// a clases hijas que tengan atributos y metodos en comun

//Nota: Las propiedades y metodos que tengan la palabra abstravt en su definicion si o si deberan
//ser creados en las clases hijas por el contrario los metodos no abstractos no son de obligatoria 
//implementacion en las clases hijas
abstract class Product{
    protected float $price;
    protected string $name;

    abstract public function calculatePrice(): float;

    public function getName(): string {
        return $this->name;
    }
}


class Beer extends Product{
    // lAS VARIABLES CONSTANTES, SON VARIABLES QUE ES MUY POCO PROBABLE 
    // QUE SU VALOR CMBIE EEN EL TIEMPO, POR ESTANDARIZACION SIEMPRE VAN ESCRTITAS EN MAYUSCULA
    const TAX = 1.1;
    
    // Las propiedades a las cual el constructor les da valor ya se heredan desde la 
    // clase abstracta
    public function __construct($price,$name){
        $this->price=$price;
        $this->name=$name;
    } 
    public function calculatePrice(){
        return $this->price* self::TAX;
    }

}
?>