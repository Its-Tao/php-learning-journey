
<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include all required classes
require_once 'Enrollable.php';
require_once 'Student.php';
require_once 'UndergraduateStudent.php';
require_once 'PostgraduateStudent.php';
require_once 'Course.php';

// Polymorphism function
function displayStudent(Student $student)
{
    $student->displayStudentDetails();
    echo "<hr>";
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            background-color: #f4f4f4;
        }

        h1 {
            color: #333;
        }

        h2 {
            color: #0056b3;
        }

        h3 {
            color: #444;
        }

        .container {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<h1>Student Management System</h1>

<!-- 1. Creating Student Objects -->
<div class="container">
    <h2>1. Creating Student Objects</h2>

    <?php

    $student1 = new UndergraduateStudent(
        "T24-001",
        "John Peter",
        "john@gmail.com",
        "BSc Software Engineering",
        "Year 2",
        "Year 2"
    );

    $student2 = new UndergraduateStudent(
        "T24-002",
        "Mary Joseph",
        "mary@gmail.com",
        "BSc Computer Science",
        "Year 1",
        "Year 1"
    );

    $student3 = new PostgraduateStudent(
        "T23-003",
        "David Michael",
        "david@gmail.com",
        "MSc Information Technology",
        "Year 1",
        "Artificial Intelligence"
    );

    displayStudent($student1);
    displayStudent($student2);
    displayStudent($student3);

    ?>
</div>

<!-- 2. Creating Course Objects -->
<div class="container">
    <h2>2. Creating Course Objects</h2>

    <?php

    $course1 = new Course(
        "CP311",
        "Internet Programming and Applications II",
        3
    );

    $course2 = new Course(
        "CP312",
        "Database Systems",
        4
    );

    $course3 = new Course(
        "CP313",
        "Software Engineering",
        3
    );

    $course1->displayCourseDetails();
    echo "<hr>";

    $course2->displayCourseDetails();
    echo "<hr>";

    $course3->displayCourseDetails();

    ?>
</div>

<!-- 3. Course Registration -->
<div class="container">
    <h2>3. Course Registration</h2>

    <?php

    echo "<h3>John Peter</h3>";

    $student1->enrollCourse("CP311");
    $student1->enrollCourse("CP312");

    // Test duplicate registration
    $student1->enrollCourse("CP311");

    echo "<hr>";

    echo "<h3>Mary Joseph</h3>";

    $student2->enrollCourse("CP311");
    $student2->enrollCourse("CP313");

    echo "<hr>";

    echo "<h3>David Michael</h3>";

    $student3->enrollCourse("CP312");

    ?>
</div>

<!-- 4. Polymorphism Demonstration -->
<div class="container">
    <h2>4. Polymorphism Demonstration</h2>

    <?php

    displayStudent($student1);
    displayStudent($student2);
    displayStudent($student3);

    ?>
</div>

<!-- 5. Updated Student Information -->
<div class="container">
    <h2>5. Updated Student Information</h2>

    <?php

    $student1->setEmail("john.peter@gmail.com");

    echo "Updated Email: " . $student1->getEmail();

    ?>
</div>

</body>
</html>
