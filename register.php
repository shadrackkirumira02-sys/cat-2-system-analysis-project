<?php

$conn = new mysqli("localhost", "root", "", "university");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$dob = $_POST['dob'];
$gender = $_POST['gender'];
$address = $_POST['address'];
$course = $_POST['course'];

/* FILE UPLOAD */
$file_name = $_FILES['results']['name'];
$temp_name = $_FILES['results']['tmp_name'];
$folder = "uploads/" . $file_name;

/* Move file to uploads folder */
move_uploaded_file($temp_name, $folder);

/* Insert into database */
$sql = "INSERT INTO students 
(fullname, email, phone, dob, gender, address, course, results)
VALUES 
('$fullname', '$email', '$phone', '$dob', '$gender', '$address', '$course', '$file_name')";

if ($conn->query($sql) === TRUE) {
    /*step 2:get last inserted ID */
    $id =$conn->insert_id;

    /*STEP 3: Generate Registration Number */
    $year =date("Y");
    $reg_no ="UCA/" . $year . "/" . str_pad($id,3,"0",STR_PAD_LEFT);

    /*STEP 4: update the same record */
    $update ="UPDATE students SET reg_no='$reg_no' WHERE id=$id";
    $conn->query($update);
    echo "Registration Successful!<br>Your Reg No:".$reg_no;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>