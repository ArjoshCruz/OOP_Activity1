<?php

class student {
    private string $name;
    private array $subjectList = [];
    private int $subjectFee = 1450;
    private int $totalPrice = 0;

    public function __construct(string $name) {
        $this->name = $name;
    }

    // Adding subject to the subject list
    public function addSubject(string $subject) {
        $this->subjectList[] = $subject;
        $this->totalPrice += $this->subjectFee;
    }

    // Deleting a subject from the subject list
    public function deleteSubject(string $subject) {
        $key = array_search($subject, $this->subjectList);
        if ($key !== false) {
            unset($this->subjectList[$key]);
            $this->totalPrice -= $this->subjectFee;
        }
    }

    // Showing the subject list
    public function showSubjectList() {
        echo "List of subjects for <b><u>" . $this->name . "</b></u>: <br>";
        foreach ($this->subjectList as $subject) {
            echo "- " . $subject . "<br>";
        }
    }

    // Showing the total price
    public function shoWTotalPrice() {
        echo "Total price of subjects fee for <b><u>" . $this->name . "</b></u> is: ₱" . $this->totalPrice . "<br>";
    }
}

//  Example usage student 1
$ronald = new student("Ronald");

echo "========================================== <br>";
echo "<b>ADDING SUBJECTS</b> <br>";
$ronald->addSubject("Mathematics in the Modern World");
$ronald->addSubject("Science, Technology, and Society");
$ronald->addSubject("Understanding the Self");
$ronald->addSubject("The Contemporary World");
$ronald->addSubject("Purposive Communication");

$ronald->showSubjectList();

echo "========================================== <br>";
echo "<b>DELETING SUBJECT</b> (removing STS & TCW) <br>";
$ronald->deleteSubject("Science, Technology, and Society");
$ronald->deleteSubject("The Contemporary World");

$ronald->showSubjectList();

echo "========================================== <br>";
echo "<b>TOTAL SUBJECT FEE</b> <br>";
$ronald->shoWTotalPrice();

//  Example usage student 2
$josiah = new student("Josiah");
echo "<br> <br>";

echo "========================================== <br>";
echo "<b>ADDING SUBJECTS</b> <br>";
$josiah->addSubject("Science");
$josiah->addSubject("Filipino");
$josiah->addSubject("Mathematics");


$josiah->showSubjectList();

echo "========================================== <br>";
echo "<b>DELETING SUBJECT</b> (removing mathematics) <br>";
$josiah->deleteSubject("Mathematics");

$josiah->showSubjectList();

echo "========================================== <br>";
echo "<b>TOTAL SUBJECT FEE</b> <br>";
$josiah->shoWTotalPrice();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Number 3</title>
</head>
<body>
    
</body>
</html>