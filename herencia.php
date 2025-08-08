<?php
declare(strict_types=1);
$sale= new onlineSale(10.5,date("Y-m-d"),"tarjeta");
$sale->createInvoice();
$concepts = new concept(5,"Esto es una cerveza de irlanda");
$sale->addConcept($concepts);
echo $sale->showInfo();

class sale{
    
    public float $total;
    public string $date;
    public array $concepts=[];
    public static $count;
    /* Con esta estructura podemos 
    definir muchos tipos de datos para una variable (string|int|float). 
    A esto se le conoce union types.*/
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
        $this->amount = $amount;
        $this->description = $description;
    }
}

class onlineSale extends sale{
    public array $concepts =[];
    public function __construct(float $total, string $date,string $paymentMethod){
        parent::__construct($total,$date); // Esta linea nos traera el constructor padre con las propiedades
    //que especifiquemos en los parentesis
        $this->paymentMethod = $paymentMethod;
    }
    // En las funciones podemos poner el tipo de dato que va retornar ej: showInfo(): string
    public function showInfo(): string {
    $countConcepts = count($this->concepts);
    $info = "\nLa venta tiene un monto de: $this->total, se implementó un método de pago '$this->paymentMethod' y contiene $countConcepts concepto(s).\n";

    // Agregar detalles de cada concepto
    foreach ($this->concepts as $index => $concept) {
        $number = $index + 1;
        $info .= "  Concepto $number: {$concept->description} (Cantidad: {$concept->amount})\n";
    }

    return $info;
}

    

}




?>