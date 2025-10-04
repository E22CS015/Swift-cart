need to change
<?php

$uname1 = $_POST['uname1'];
$email  = $_POST['email'];
$upswd1 = $_POST['upswd1'];
$upswd2 = $_POST['upswd2'];

if (!empty($uname1) && !empty($email) && !empty($upswd1) && !empty($upswd2)) {
    if ($upswd1 !== $upswd2) {
        die("<p>Passwords do not match. Please try again. <a href='register.html'>Click here</a></p>");
    }

    

    $host = "localhost";
    $dbusername = "root";
    $dbpassword = "";
    $dbname = "user";

    // Create connection
    $conn = new mysqli($host, $dbusername, $dbpassword, $dbname);

    if (mysqli_connect_error()) {
        die('Connect Error (' . mysqli_connect_errno() . ') ' . mysqli_connect_error());
    } else {
        $SELECT = "SELECT email FROM register WHERE email = ? LIMIT 1";
        $INSERT = "INSERT INTO register (uname1, email, upswd1, upswd2) VALUES (?, ?, ?, ?)";

        // Prepare statement to check if email exists
        $stmt = $conn->prepare($SELECT);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $rnum = $stmt->num_rows;

        // Check if email already exists
        if ($rnum != 0) {
            echo "Someone already registered using this email.";
        } else {
            $stmt->close();

            // Prepare statement to insert new record
            $stmt = $conn->prepare($INSERT);
            $stmt->bind_param("ssss", $uname1, $email, $upswd1, $upswd2);

            // Execute the insert statement
            try {
                $stmt->execute();
                echo "Registered successfully.<br><br>";
                echo '<a href="login.html"><button type="submit">Go back to login page</button></a>';
            } catch (mysqli_sql_exception $e) {
                // Handle duplicate entry error
                if ($e->getCode() == 1062) { // 1062 is the error code for duplicate entry
                    echo "Someone already registered using this email.<br><br>";
					echo '<a href="register.html"><button type="submit">Go back to registration page</button></a>';
                } else {
                    echo "Error: " . $e->getMessage();
                }
            }
        }

        $stmt->close();
        $conn->close();
    }
} else {
    echo "All fields are required.";
    die();
}
?>