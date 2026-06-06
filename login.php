<?php

session_start();

$conn = new mysqli(
"localhost",
"root",
"",
"student_portal"
);

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM students
WHERE email='$email'
AND password='$password'";

$result = $conn->query($sql);

if($result->num_rows > 0){

$_SESSION['email']=$email;

header("Location: dashboard.php");

}
else{

echo "Invalid Login";

}

?>