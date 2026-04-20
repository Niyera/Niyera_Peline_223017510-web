<?php
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$dob = $_POST['day']."-".$_POST['month']."-".$_POST['year'];

$sql = "INSERT INTO students (
first_name,last_name,dob,email,mobile,gender,address,city,pin,state,country,course,
board10,per10,year10,
board12,per12,year12,
boardGrad,perGrad,yearGrad,
boardM,perM,yearM
) VALUES (
'{$_POST['first_name']}',
'{$_POST['last_name']}',
'$dob',
'{$_POST['email']}',
'{$_POST['mobile']}',
'{$_POST['gender']}',
'{$_POST['address']}',
'{$_POST['city']}',
'{$_POST['pin']}',
'{$_POST['state']}',
'{$_POST['country']}',
'{$_POST['course']}',
'{$_POST['board10']}',
'{$_POST['per10']}',
'{$_POST['year10']}',
'{$_POST['board12']}',
'{$_POST['per12']}',
'{$_POST['year12']}',
'{$_POST['boardGrad']}',
'{$_POST['perGrad']}',
'{$_POST['yearGrad']}',
'{$_POST['boardM']}',
'{$_POST['perM']}',
'{$_POST['yearM']}'
)";

if ($conn->query($sql) === TRUE) {
    echo "Data Inserted Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>