<?php
$sale = array(new sale(20000,date("Y-m-d")));
print_r($sale);
class sale{
    private $total;
    private $date;
    public function __construct($total,$date){
        $this->total= $total;
        $this->date= $date;

    }
}