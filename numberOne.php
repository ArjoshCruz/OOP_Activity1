<?php

class Rectangle {
    private $width;
    private $height;

    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    // Area of Rectangle = width * height
    public function getArea() {
        return $this->width * $this->height;
    }

    // Perimeter of Rectangle = 2(height + width)
    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }

}

$rectangleOne = new Rectangle();
echo "Area: " . $rectangleOne->getArea() . "<br>";
echo "Perimeter: " . $rectangleOne->getPerimeter() . "<br>";

$rectangleTwo = new Rectangle(5, 10);
echo "Area: " . $rectangleTwo->getArea() . "<br>";
echo "Perimeter: " . $rectangleTwo->getPerimeter() . "<br>";

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number 1</title>
</head>
<body>
    
</body>
</html>