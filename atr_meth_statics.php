<?php
$sale = new sale(20000,date("Y-m-d"));
$sale = new sale(18000,date("Y-m-d"));
$sale = new sale(20000,date("Y-m-d"));
$sale = new sale(20000,date("Y-m-d"));
$sale = new sale(20000,date("Y-m-d"));
$sale = new sale(20000,date("Y-m-d"));
$sale = new sale(20000,date("Y-m-d"));
echo sale::$count;
$sale = new sale(20000,date("Y-m-d"));
$sale = new sale(20000,date("Y-m-d"));


class sale{
    private $total;
    private $date;
    public static $count;
    public function __construct($total,$date){
        $this->total= $total;
        $this->date= $date;
        /*Metodo estatico: son de la clase mas no del objeto */
        self::$count++;
    }
    public static function reset(){
        print_r(self::$count=0);

    }

}