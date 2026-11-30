<?php

require_once 'Enrollable.php';

class Student implements Enrollable
{
    // Private properties (Encapsulation)
    private $studentId;
    private $fullName;
    private $email;
    private $programme;
    private $yearOfStudy;

    // Stores registered course codes
    private $registeredCourses = [];

    // Constructor
    public function __construct($studentId, $fullName, $email, $programme, $yearOfStudy)
    {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->email = $email;
        $this->programme = $programme;
        $this->yearOfStudy = $yearOfStudy;
    }

    // Getter methods
    public function getStudentId()
    {
        return $this->studentId;
    }

    public function getFullName()
    {
        return $this->fullName;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getProgramme()
    {
        return $this->programme;
    }

    public function getYearOfStudy()
    {
        return $this->yearOfStudy;
    }

    public function getRegisteredCourses()
    {
        return $this->registeredCourses;
    }

    // Setter methods
    public function setFullName($fullName)
    {
        $this->fullName = $fullName;
    }

    public function setEmail($email)
    {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
        } else {
            echo "Invalid email address!<br>";
        }
    }

    public function setProgramme($programme)
    {
        $this->programme = $programme;
    }

    public function setYearOfStudy($yearOfStudy)
    {
        $this->yearOfStudy = $yearOfStudy;
    }

    // Implementing the Enrollable interface
    public function enrollCourse($courseCode)
    {
        if (in_array($courseCode, $this->registeredCourses, true)) {
            echo $this->fullName . " has already registered for course "
                . $courseCode . ".<br>";
        } else {
            $this->registeredCourses[] = $courseCode;

            echo $this->fullName . " successfully registered for course "
                . $courseCode . ".<br>";
        }
    }

    // Display student information
    public function displayStudentDetails()
    {
        echo "<h3>Student Information</h3>";
        echo "Student ID: " . $this->studentId . "<br>";
        echo "Full Name: " . $this->fullName . "<br>";
        echo "Email: " . $this->email . "<br>";
        echo "Programme: " . $this->programme . "<br>";
        echo "Year of Study: " . $this->yearOfStudy . "<br>";

        echo "Registered Courses: ";

        if (empty($this->registeredCourses)) {
            echo "No courses registered";
        } else {
            echo implode(", ", $this->registeredCourses);
        }

        echo "<br>";
    }
}