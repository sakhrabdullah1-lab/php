
<?php
include 'connect.php'; 
 "<br>";

$username = "sam";
$email = "sam@example.com";


$sql = "INSERT INTO users (username, email) VALUES ('$username', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "تم إضافة المستخدم بنجاح";
} else {
    echo "خطأ: " . $conn->error;
}

$conn->close();
?>
