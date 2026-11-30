<?php

require_once 'Student.php';

class PostgraduateStudent extends Student
{
    private $researchArea;

    public function __construct(
        $studentId,
        $fullName,
        $email,
        $programme,
        $yearOfStudy,
        $researchArea
    ) {
        parent::__construct(
            $studentId,
            $fullName,
            $email,
            $programme,
            $yearOfStudy
        );

        $this->researchArea = $researchArea;
    }

    public function getResearchArea()
    {
        return $this->researchArea;
    }

    // Method overriding
    public function displayStudentDetails()
    {
        echo "<h3>Postgraduate Student Information</h3>";

        parent::displayStudentDetails();

        echo "Research Area: " . $this->researchArea . "<br>";
    }
}