<?php

class Course
{
    private $courseCode;
    private $courseName;
    private $creditHours;

    public function __construct($courseCode, $courseName, $creditHours)
    {
        if (!is_numeric($creditHours) ||
            $creditHours < 1 ||
            $creditHours > 6 ||
            (int)$creditHours != $creditHours) {

            throw new InvalidArgumentException(
                "Credit hours must be a whole number between 1 and 6."
            );
        }

        $this->courseCode = $courseCode;
        $this->courseName = $courseName;
        $this->creditHours = (int)$creditHours;
    }

    // Getter methods
    public function getCourseCode()
    {
        return $this->courseCode;
    }

    public function getCourseName()
    {
        return $this->courseName;
    }

    public function getCreditHours()
    {
        return $this->creditHours;
    }

    // Display course information
    public function displayCourseDetails()
    {
        echo "<h3>Course Information</h3>";
        echo "Course Code: " . $this->courseCode . "<br>";
        echo "Course Name: " . $this->courseName . "<br>";
        echo "Credit Hours: " . $this->creditHours . "<br>";
    }
}