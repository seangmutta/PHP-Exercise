<?php
// EXAMPLE OF QUESTION 3
class Father
{
    public function hello()
    {
        echo "Hello from Father";
    }
}

class Mother
{
    public function hello()
    {
        echo "Hello from Mother";
    }
}

// PHP មិនអនុញ្ញាតទេ
// PHP does not support multiple inheritance.
// A class can extend only one parent class.
// class Child extends Father, Mother {}

?>