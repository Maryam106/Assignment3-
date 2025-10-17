<?php
echo "<h2>Week 5 Task 1</h2>";

require_once ("Circle.php");
$circle= new Circle(2, "green");
echo $circle."<br>";
echo "Area = ". $circle->getArea();

require_once ("Employee.php");
$employee= new Employee(2, "Maryam", "Ayman", 5000);
echo $employee. "<br>";
echo "Annual salary = ". $employee->GetAnnualSalary()."<br>";
echo "Salary after raise= ". $employee->raiseSalary(5)."<br>";

require_once ("Rectangle.php");
$rectangle= new Rectangle(2, 3);
echo $rectangle."<br>";
echo "Area = ".$rectangle->getArea()."<br>";
echo "Perimeter = ".$rectangle->getPerimeter();

require_once ("InvoiceItem.php");
$invoiceItem= new InvoiceItem(2, "Phones", 5, 5000);
echo $invoiceItem ."<br>";
echo "Total = ". $invoiceItem->getTotal();


echo "<h2>Week 5 Task 2</h2>"; 
require_once ("Account.php");
$account= new Account(3, "Maryam", 1000);
echo $account."<br>";
echo $account->credit(500)."<br>";
echo $account->debit(2000)."<br>";
echo $account->transfertTo(1500,$account)."<br>";

require_once ("Ball.php");
$ball= new Ball(2,3,4,4.4,5.5);
echo $ball."<br>";
echo $ball->move()."<br>";
echo "Aftr move ".$ball."<br>";
echo $ball->reflectHorizontal()."<br>";
echo $ball->reflecVertical()."<br>";
echo "Aftr reflect ".$ball."<br>";