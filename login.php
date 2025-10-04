<?php
session_start();

$email = $_POST['email'];
$password = $_POST['password'];

if (!empty($email) && !empty($password)) {
    $host = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "user";

    // Create connection
    $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

    if (mysqli_connect_error()) {
        die('Connect Error (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
    } else {
        $SELECT = "SELECT email, upswd1 FROM register WHERE email = ? LIMIT 1";

        // Prepare statement to check if email exists
        $stmt = $conn->prepare($SELECT);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $stmt->bind_result($db_email, $db_password);
        $stmt->fetch();

        // Check if email exists and password matches
        if ($stmt->num_rows == 1 && $password === $db_password) {
            $_SESSION['email'] = $db_email;
            echo "Login successful.<br><br>";
            echo '<a href="index.html"><button type="submit">Go to Home Page</button></a>';
        } else {
            echo "Invalid email or password.<br><br>";
            echo '<a href="login.html"><button type="submit">Try Again</button></a>';
        }

        $stmt->close();
        $conn->close();
    }
} else {
    echo "All fields are required.";
    die();
}
?>