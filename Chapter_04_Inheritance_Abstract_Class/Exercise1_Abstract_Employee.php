<?php
abstract class Employee
{
    abstract public function salary(): float;
}

class FullTime extends Employee
{
    public function __construct(private float $monthlySalary) {}

    public function salary(): float
    {
        return $this->monthlySalary;
    }
}

class PartTime extends Employee
{
    public function __construct(
        private float $hours,
        private float $rate
    ) {}

    public function salary(): float
    {
        return $this->hours * $this->rate;
    }
}

// Create Objects
$employee1 = new FullTime(500);
$employee2 = new PartTime(40, 5);

echo "FullTime Salary: $" . $employee1->salary() . "<br>";
echo "PartTime Salary: $" . $employee2->salary();
//FullTime Salary: $500
//PartTime Salary: $200
?>
