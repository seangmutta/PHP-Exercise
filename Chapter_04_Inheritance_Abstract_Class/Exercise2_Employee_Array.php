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

// Create Array of Employees
$employees = [
    new FullTime(500),
    new PartTime(40, 5),
    new FullTime(600),
    new PartTime(30, 4)
];

// Calculate Total Salary
$totalSalary = 0;

foreach ($employees as $employee) {
    $totalSalary += $employee->salary();
}

echo "Total Salary: $" . $totalSalary;
//Total Salary: $1420
?>