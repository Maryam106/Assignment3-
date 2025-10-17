<?php 
echo "<h3>Question 1</h3>";  
class Circle{
    private $radius = 1.0;
    private $color = "red";
    public function __construct($radius, $color){
        $this->radius=$radius;
        $this->color=$color;
    }
    public function getRadius(){
        return $this->radius;
    }
    public function getColor(){
        return $this->color;
    }
    public function setRadius($radius){
         $this->radius=$radius;
    }
    public function setColor($color){
         $this->color=$color;
    }
    public function __toString(){
        return "Circle [radius= $this->radius, color= $this->color]";
    }
    public function getArea(){
        return ($this->radius * $this->radius)*3.14;
    }

}
