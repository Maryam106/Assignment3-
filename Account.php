<?php
echo "<h3>Question 1</h3>";
class Account{
    private $id ;
    private $name;
    private $balance;
    public function __construct($id, $name, $balance ){
        $this->id=$id;
        $this->name=$name;
        $this->balance=$balance;
    }
    public function getId(){
        return $this->id;
    }
    public function getname(){
        return $this->name;
    }
    public function getBalance(){
        return $this->balance;
    }
    public function credit($amount){
         return $this->balance+$amount;
    }
    public function debit($amount){
        if($amount<=$this->balance){
            return $this->balance-$amount;
        }
        else{
            echo "amount exceeded balance ";
            return $this->balance;
        }
    }
     public function transfertTo($amount, Account $anotherAccount):int{
        if($amount<=$this->balance){
            $this->balance -= $amount;
             $anotherAccount->credit($amount);
        }
        else{
            echo "amount exceeded balance ";
            return $this->balance;
        }
    }
    public function __toString(): string {
        return "Account [id=$this->id, name=$this->name, balance=$this->balance]";
    }
}
