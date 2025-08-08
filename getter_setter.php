<?php
// Basicamente un getter es la obtencion de un atributo privado 
// por fuera de la clase a traves de una funcion- sirve en esencia 
// para obtener atributos protected o private por fuera de la clase sin poder modificarlos.
//  getTotal(int $total)

// El set por el contrario  cambia o asigna un valor de una propiedad private o protected
// atraves de una funcion set ej: setDate(string $date)

// LOS EJEMPLOS DE ESTAS DOS FUNCIONES ESTAN EN EL CODGIO
//REGLA UN METODO SET NI GET PUEDEN IR CON PROTECTED O PRIVATE
declare(strict_types=1);
$sale= new onlineSale(date("Y-m-d"),"tarjeta");
$concept1 = new concept(5,"Esto es una cerveza de irlanda");
$concept2 = new concept(5,"Esto es una cerveza de irlanda");
$concept3 = new concept(5,"Esto es una cerveza de irlanda");
$sale->addConcept($concept1);
$sale->addConcept($concept2);
$sale->addConcept($concept3);
echo $sale->getTotal();
echo $sale->setTotal(3);

class sale{
    
    protected float $total;
    protected string $date;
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
        $this->total+= $concepts->amount; 
    }
    public function getTotal(){
        return $this->total;
    }
    public function setTotal($setTotal){
        return "   ". $this->total= $setTotal;  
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
    protected float $total = 0;
    public function __construct( string $date,string $paymentMethod){
        parent::__construct($date); // Esta linea nos traera el constructor padre con las propiedades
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