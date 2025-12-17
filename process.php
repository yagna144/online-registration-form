<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST['fullname']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $course = htmlspecialchars($_POST['course']);

    echo "<div class='result-card' style='font-family: Arial; padding: 20px; border: 1px solid #ddd;'>";
    echo "<h3>Registration Successful!</h3>";
    echo "<p><strong>Name:</strong> $name</p>";
    echo "<p><strong>Email:</strong> $email</p>";
    echo "<p><strong>Phone:</strong> $phone</p>";
    echo "<p><strong>Course:</strong> $course</p>";
    echo "<button onclick='window.history.back()'>Go Back</button>";
    echo "</div>";
}
?>