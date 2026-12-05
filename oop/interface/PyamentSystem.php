<?php 
interface IPayment{
    public function pay($amount);
    public function getBalance();
}
Class Bkash implements IPayment{
    private $balance= 10000;
    function pay($amount){
       echo "$amount is paid by Bkash";
    }
    function getBalance()
    {
        return $this->balance;
    }
}

class Rocket implements IPayment{
    private $balance= 10000;
    function pay($amount){
       echo "$amount is paid by Rocket";
    }
    function getBalance()
    {
        return $this->balance;
    }
}
class Nagad implements IPayment{
    private $balance= 10000;
    function pay($amount){
       echo "$amount is paid by Nagad";
    }
    function getBalance()
    {
        return $this->balance;
    }
}

 $bkash= new Bkash();
 $rocket= new Rocket();
 echo $bkash->pay(1000);
 echo $rocket->pay(2000);

 class Student{
   static function feePayment(IPayment $peyment, $amount){
      $peyment->pay($amount);
   } 
 }
 Student::feePayment(new Nagad(), 5000);


?>