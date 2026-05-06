<?php

$conn = new mysqli("localhost", "root", "", "university");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

/* Get form data */
$reg_no = $_POST['reg_no'];
$fullname = $_POST['fullname'];
$faculty = $_POST['faculty'];
$course = $_POST['course'];

/* Check if student exists AND is approved */
$check = $conn->query("SELECT * FROM students WHERE reg_no='$reg_no' AND status='Approved'");

if ($check->num_rows > 0) {

    /* Insert into enrollments */
    $sql = "INSERT INTO enrollments (reg_no, fullname, faculty, courses)
    VALUES ('$reg_no', '$fullname', '$faculty', '$course')";

    if ($conn->query($sql) === TRUE) {
        echo "Enrollment Successful!";
    } else {
        echo "Error: " . $conn->error;
    }

} else {
    echo "You are not approved to enroll!";
}

$conn->close();

?>