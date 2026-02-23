<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);
    $college = trim($_POST["college"]);
    $course = trim($_POST["course"]);
    $grad_year = intval($_POST["grad_year"]);
    $skills = trim($_POST["skills"]);
    $github = trim($_POST["github"]);
    $bio = trim($_POST["bio"]);

    // Check if email already exists
    $checkQuery = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $checkQuery->bind_param("s", $email);
    $checkQuery->execute();
    $result = $checkQuery->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Email already registered!'); window.location='register.html';</script>";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $query = $conn->prepare(
         "INSERT INTO users (username, email, password, college, course, grad_year, skills, github, bio)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
        $query->bind_param("sssssisss", $username, $email, $hashedPassword, $college, $course, $grad_year, $skills, $github, $bio);


        if ($query->execute()) {
            echo "<script>alert('Registration successful! Please login.'); window.location='login.html';</script>";
        } else {
            echo "<script>alert('Error: Could not register. Try again!'); window.location='register.html';</script>";
        }
    }
    $conn->close();
}
?>
