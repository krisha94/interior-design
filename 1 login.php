<?php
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

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    $input_username = trim($_POST['username']);
    $input_password = trim($_POST['password']);

    // Prepare SQL statement
    $stmt = $conn->prepare("SELECT password FROM details WHERE username = ?");
    $stmt->bind_param("s", $input_username);
    $stmt->execute();
    $stmt->bind_result($hashed_password_from_db);

    if ($stmt->fetch()) {
        echo "Username found: $input_username<br>";
        echo "Password from DB: $hashed_password_from_db<br>";
        echo "Input Password: $input_password<br>";

        // Verify password
        if (password_verify($input_password, $hashed_password_from_db)) {
            echo "Password verification successful!<br>";
            header('Location: 1 main.html'); 
            exit;
        } else {
            echo "Invalid password. Please try again.<br>";
        }
    } else {
        echo "No user found with this username: $input_username<br>";
    }

    $stmt->close();
}

$conn->close();
?>
