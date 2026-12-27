<?php

// Create Interface
interface EngineInterface
{
    public function start(): string;
}

// Normal Engine
class Engine implements EngineInterface
{
    public function start(): string
    {
        return "Normal Engine Start";
    }
}

// Electric Engine
class ElectricEngine implements EngineInterface
{
    public function start(): string
    {
        return "Electric Engine Start";
    }
}

// Car Class
class Car
{
    public function __construct(
        private EngineInterface $engine
    ) {}

    public function drive(): string
    {
        return $this->engine->start() . " -> Car is driving";
    }
}

// Use Normal Engine
$car1 = new Car(new Engine());

echo $car1->drive();

echo "<br>";

// Use Electric Engine
$car2 = new Car(new ElectricEngine());

echo $car2->drive();

//Normal Engine Start -> Car is driving
//Electric Engine Start -> Car is driving
?>