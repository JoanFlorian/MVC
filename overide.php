<?php
//Polimorfismo- sobreescritura de metodos
class Discount{
    public $discount;
    public function __construct($discount){
        $this->discount =$discount;
    }
    public function getDiscount(float $price){
        return $price*$discount;
    }
}

class specialDiscount extends Discount{
    const SPECIAL_DISCOUNT= 2;
    public function getDiscount(float $price){
        return $price*$this->discount*self::SPECIAL_DISCOUNT;
    }
}
$special_discount= new specialDiscount(0.3);
echo $special_discount->getDiscount(200);