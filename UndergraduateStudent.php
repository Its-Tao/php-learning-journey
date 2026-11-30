<?php

require_once 'Student.php';

class UndergraduateStudent extends Student
{
    private $undergraduateYear;

    public function __construct(
        $studentId,
        $fullName,
        $email,
        $programme,
        $yearOfStudy,
        $undergraduateYear
    ) {
        parent::__construct(
            $studentId,
            $fullName,
            $email,
            $programme,
            $yearOfStudy
        );

        $this->undergraduateYear = $undergraduateYear;
    }

    public function getUndergraduateYear()
    {
        return $this->undergraduateYear;
    }

    // Method overriding
    public function displayStudentDetails()
    {
        echo "<h3>Undergraduate Student Information</h3>";

        parent::displayStudentDetails();

        echo "Undergraduate Academic Year: "
            . $this->undergraduateYear . "<br>";
    }
}