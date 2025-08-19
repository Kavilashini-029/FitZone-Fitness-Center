<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include 'db.php'; // connects to the database

    // Secure input
    $name    = htmlspecialchars($conn->real_escape_string($_POST['name']));
    $email   = htmlspecialchars($conn->real_escape_string($_POST['email']));
    $subject = htmlspecialchars($conn->real_escape_string($_POST['subject']));
    $message = htmlspecialchars($conn->real_escape_string($_POST['message']));

    // Insert into database (not text file!)
    $sql = "INSERT INTO messages (name, email, subject, message) 
            VALUES ('$name', '$email', '$subject', '$message')";
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Message Sent - FitZone</title>
        <link rel="stylesheet" href="style.css">
        <style>
            .message-box {
                background-color: rgba(0, 0, 0, 0.8);
                color: white;
                padding: 40px;
                margin: 60px auto;
                width: 50%;
                border-radius: 10px;
                text-align: center;
                font-family: Arial, sans-serif;
            }
            .message-box a {
                display: inline-block;
                margin-top: 20px;
                padding: 10px 20px;
                background: #ff7200;
                color: black;
                text-decoration: none;
                border-radius: 5px;
            }
            .message-box a:hover {
                background: white;
                color: #ff7200;
            }
        </style>
    </head>
    <body>
        <div class="message-box">
            <?php
            if ($conn->query($sql) === TRUE) {
                echo "<h2>Thank You, $name!</h2>";
                echo "<p>Your message has been successfully sent.</p>";
            } else {
                echo "<h2>Oops!</h2>";
                echo "<p>Error: " . $conn->error . "</p>";
            }
            $conn->close();
            ?>
            <a href="contact.html">Back to Contact Page</a>
        </div>
    </body>
    </html>
    <?php
} else {
    header("Location: contact.html");
    exit();
}
?>
