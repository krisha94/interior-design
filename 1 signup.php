

<?php


error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'buildcon';  

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize variables
  $username= $email = $password = '';

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
   
   
  
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    
 

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Prepare SQL statement
        $stmt = $conn->prepare("INSERT INTO details (username,email, password) VALUES (?, ?, ?)");
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }
        $stmt->bind_param("sss" ,$username,$email, $hashed_password);

        // Execute and check
        if ($stmt->execute()) {
            echo "Form has been submitted";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
}


$conn->close();



?>