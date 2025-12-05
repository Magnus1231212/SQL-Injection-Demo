<?php
$servername = $_ENV['DB_HOST'] ?? 'localhost';
$username = $_ENV['DB_USER'] ?? 'user';  
$password = $_ENV['DB_PASSWORD'] ?? 'password';
$dbname = $_ENV['DB_NAME'] ?? 'sqli_demo';

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    
    // Set charset to prevent character encoding issues
    $conn->set_charset("utf8");
    
    if ($conn->connect_error) {
        throw new Exception('Connection failed: ' . $conn->connect_error);
    }
    
    echo 'Connected successfully to MySQL database! <br>';
    
} catch (Exception $e) {
    error_log($e->getMessage());
    die('Database connection error occurred.');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $query = "SELECT * FROM users WHERE username = '" . $username . "' AND password = '" . $password . "'";
    
    if ($conn->multi_query($query)) {
        $result = $conn->store_result();
        
        if($result && $result->num_rows > 0) {
            echo "Login successful! Welcome, " . htmlspecialchars($username) . ".";
        } else {
            echo "Invalid username or password.";
        }
        
        if ($result) {
            $result->free();
        }
    } else {
        echo "Query failed: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SQL Injection Demo</title>
</head>
<body>
    <h1>SQL Injection Demo</h1>
    <form method="POST" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>
        <br>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <br>
        <input type="submit" value="Login">
    </form>
</body>
</html>