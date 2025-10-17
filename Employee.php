<?php 
echo "<h3>Question 2</h3>";
class Employee{
    private $id ;
    private $firstName;
    private $lastName;
    private $salary;
    public function __construct($id, $firstName, $lastName,$salary ){
        $this->id=$id;
        $this->firstName=$firstName;
        $this->lastName=$lastName;
        $this->salary=$salary;
    }
    public function getId(){
        return $this->id;
    }
    public function getFirstName(){
        return $this->firstName;
    }
    public function getLastName(){
        return $this->lastName;
    }
    public function getName(){
        return $this->firstName. " " .$this->lastName;
    }
    public function getSalary(){
        return $this->salary;
    }
    public function setSalary($salary){
         $this->salary=$salary;
    }
    public function GetAnnualSalary(){
         return $this->salary*12;
    }
    public function raiseSalary($percent){
        $increase=($this->salary*$percent)/100;
        return $this->salary+$increase;
    }
    public function __toString(){
        return "Employee [id= $this->id,name=$this->firstName $this->lastName ,salary= $this->salary ]";
    }
}
