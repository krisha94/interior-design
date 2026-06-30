<!-- <?php
session_start(); // Start the session

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "buildcon";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Ensure the table exists
$sql = "CREATE TABLE IF NOT EXISTS preferencetable (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    design_style VARCHAR(255) NOT NULL,
    color_scheme VARCHAR(255) NOT NULL,
    features TEXT NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Table preferencetable created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

// Get the posted data
$username = $_SESSION['username']; // Retrieve username from session
$design_style = $_POST['designStyle'];
$color_scheme = $_POST['colorScheme'];
$features = $_POST['features'];

// Prepare and bind the SQL statement
$sql = "INSERT INTO preferencetable (username, design_style, color_scheme, features) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Error preparing the statement: " . $conn->error);
}

$stmt->bind_param("ssss", $username, $design_style, $color_scheme, $features);

// Execute the statement
if ($stmt->execute() === false) {
    die("Error executing the statement: " . $stmt->error);
} else {
    echo "Preferences saved successfully!";
}

// Close the statement and connection
$stmt->close();
$conn->close();
?> 
