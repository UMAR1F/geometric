<?php
session_start(); // ✅ REQUIRED
// Prevent redirect loop
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: home.php"); // ✅ Send logged-in users to dashboard
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Welcome to Geometry Learning</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #3f87a6, #ebf8e1, #f69d3c);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            text-align: center;
            color: #fff;
        }

        h1 {
            font-size: 3rem;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>📐 Geometry Learning</h1>
    <p class="lead">Empowering students through interactive geometry education</p>
    <a href="login.php" class="btn btn-light btn-lg mt-4">🚀 Start Learning</a>
</body>

</html>