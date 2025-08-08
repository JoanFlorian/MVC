<?php
declare(strict_types=1);
/*1. Con la anterior linea de codigo establecemos un tipado fuerte que nos evita la situacion de la 
descripcion 2, es decir al definir si o si esta linea de codigo nuestras variables 
se veran obligadas a estrictamente recibir el tipo de dato asignado, ya un string no podra pasar 
a ser float como lo sucede en la descripcion 2*/
$sale= new sale("10.5",date("Y-m-d"));
echo gettype($sale->total);
$sale->createInvoice();
$concepts = new concept(5,"Esto es una cerveza de irlanda");
$sale->addConcept($concepts);

class sale{
    /*2. Php tiene un tipado debil, gracias a esto es que aunque hayamos definido 
    como float el total nosotros podremos pasarle un string en formato de numero ("10.5")
    y este lo convertira a numero */
    public float $total;
    public string $date;
    public array $concepts;
    public static $count;
    public $concepts=[];
    public function __construct(float $total,string $date){
        $this->total=$total;
        $this->date=$date;
        self::$count++;
    }
    public static function reset(){
        print_r(self::$count=0);
        }
    public function createInvoice(){
        print_r("Se ha creado la factura.");
    }
    public function addConcept(concept $concepts)
     {
        $this->concepts[] = $concepts; 
    }
}

class concept{
    public string $description;
    public int $amount;
    public function __construct($amount, $description){
        $this->$amount = $amount;
        $this->description = $description;
    }
}




?>