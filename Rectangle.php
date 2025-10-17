<?php 
echo "<h3>Question 3</h3>";  
class Rectangle{
    private $lenght = 1.0;
    private $width = 1.0;
    public function __construct($lenght, $width){
        $this->lenght=$lenght;
        $this->width=$width;
    }
    public function getlenght(){
        return $this->lenght;
    }
    public function setlenght($lenght){
         $this->lenght=$lenght;
    }
    public function getWidth(){
        return $this->width;
    }
    public function setWidth($width){
         $this->width=$width;
    }
    public function getArea(){
        return $this->lenght*$this->width;
    }
    public function getPerimeter(){
        return 2*($this->lenght+$this->width);
    }
     public function __toString(){
        return "Rectangle [lenght= $this->lenght,width=$this->width]";
    }

}