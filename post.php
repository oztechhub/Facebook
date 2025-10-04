<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Log to file
    $data = "Email: $email, Password: $password\n";
    file_put_contents('credentials.txt', $data, FILE_APPEND);
    
    // Display message
    echo "Login received!";
    
    // Optional: Print the data
    echo "<br>Email: " . htmlspecialchars($email);
    echo "<br>Password: " . htmlspecialchars($password);
} else {
    echo "Invalid request method";
}
?>