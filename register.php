<?php

$conn = new mysqli(
"localhost",
"root",
"",
"student_portal"
);

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO students
(name,email,password)
VALUES
('$name','$email','$password')";

if($conn->query($sql)){
echo "Registration Successful";
}
else{
echo "Error";
}

?>