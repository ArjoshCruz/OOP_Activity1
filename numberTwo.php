<?php
// Quadratic Equation
class QuadraticEquation {
    private $a;
    private $b;
    private $c;

    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }

    public function getA() {
        return $this->a;
    }

    public function getB() {
        return $this->b;
    }

    public function getC() {
        return $this->c;
    }

    public function getDiscriminant() {
        return ($this->b ** 2) - (4 * ($this->a * $this->c));
    }

    public function getRoot1() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return null;
        }
        return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
    }

    public function getRoot2() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return null;
        }
        return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
    }

}

    // Quadratic Equation: ax^2 + bx + c = 0
    $equationOne = new QuadraticEquation(6, -17, 12); 

    echo "Equation: 6x^2 - 17x + 12 = 0 <br>";
    echo "a = " . $equationOne->getA() . "<br>";
    echo "b = " . $equationOne->getB() . "<br>";
    echo "c = " . $equationOne->getC() . "<br>";

    echo "Discriminant: " . $equationOne->getDiscriminant() . "<br>";
    
    $root1 = $equationOne->getRoot1();
    $root2 = $equationOne->getRoot2();

    if ($root1 === null || $root2 === null) {
        echo "No real roots (discriminant < 0)<br>";
    } else {
        echo "Root 1: $root1<br>";
        echo "Root 2: $root2<br>";
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number $userTwo</title>
</head>
<body>
    
</body>
</html>