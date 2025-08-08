<?php
/* Las propiedades o metodos public pueden ser accedidas desde cualquier parte */
/* Las propiedades o metodos private solo pueden ser accedidades desde dentro de la clase */
/* Las propiedades o metodos protected solo pueden ser accedidades desde la dentro de la 
clase padre y sus clases hijas */


declare(strict_types=1);
$sale= new onlineSale(date("Y-m-d"),"tarjeta");
$sale= new onlineSale(date("Y-m-d"),"tarjeta");
$sale= new onlineSale(date("Y-m-d"),"tarjeta");
$concept1= new concept(5,"Esto es una cerveza de irlanda");
$concept2 = new concept(5,"Esto es una cerveza de irlanda");
$concept3 = new concept(5,"Esto es una cerveza de irlanda");
$concept4= new concept(5,"Esto es una cerveza de irlanda");
$sale->addConcept($concept1);
$sale->addConcept($concept2);
$sale->addConcept($concept3);
$sale->addConcept($concept4);
echo $sale->showInfo();
echo $sale->getTotal();

class sale{
    
    public float $total;
    public string $date;
    public array $concepts=[];
    public static $count;
    public function __construct(string $date){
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
        $this->total += $concepts->amount;
    }
    public function getTotal(){
        return $this->total;
    }
}

class concept{
    public string $description;
    public int $amount;
    public function __construct($amount, $description){
        $this->amount = $amount;
        $this->description = $description;
    }
}

class onlineSale extends sale{
    public array $concepts =[];
    public float $total=0;
    public function __construct(string $date,string $paymentMethod){
        parent::__construct($date); 
        $this->paymentMethod = $paymentMethod;
    }
  
    public function showInfo(): string {
    $countConcepts = count($this->concepts);
    $info = "\nLa venta tiene un monto de: $this->total, se implementó un método de pago '$this->paymentMethod' y contiene $countConcepts concepto(s).\n";


    foreach ($this->concepts as $index => $concept) {
        $number = $index + 1;
        $info .= "  Concepto $number: {$concept->description} (Cantidad: {$concept->amount})\n";
    }

    return $info;
}

    

}




?>