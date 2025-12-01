<?php
session_start();

$host = "localhost";
$dbname = "booking_system";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = trim($_POST['username']);
    $pass = trim($_POST['pword']);
    $studentid = trim($_POST['studentid']);

    if (!$user || !$pass || !$studentid) {
        echo "<script>alert('Please fill in all fields.');</script>";
    } else {
        // Check if username already exists
        $check = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $check->execute([$user]);

        if ($check->rowCount() > 0) {
            echo "<script>alert('Username already exists. Please choose another.');</script>";
        } else {
            // Hash password before saving (for security)
            $hashedPass = password_hash($pass, PASSWORD_DEFAULT);

            // Insert user into database
            $sql = "INSERT INTO users (username, pword, studentid) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$user, $hashedPass, $studentid]);

            echo "<script>
                alert('Account created successfully! Please log in.');
                window.location.href = 'login.php';
            </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Create Account | STI Care</title>
    <link rel="stylesheet" href="createaccount.css">
</head>
<body>

    <section id="register" class="home">
        <div class="row">
            <div class="image">
                <img src="consultationpic.webp" alt="">
            </div>

            <div class="content" style="text-align:center;">
                <h1><span>Create</span> Your <span>Account</span></h1>
                <p>Register below to access STI Care features.</p>

                <form method="POST" style="margin-top:20px;">
                    <input type="text" name="username" placeholder="Enter Username" required><br><br>
                    <input type="email" name="email" placeholder="Enter Email" required><br><br>
                    <input type="password" name="pword" placeholder="Enter Password" required><br><br>
                    <input type="text" name="studentid" placeholder="Enter Student ID" required><br><br>
                    <button type="submit" class="button">Create Account</button>
                </form>

                <p style="margin-top:10px;">Already have an account? <a href="login.php">Sign-In</a></p>
            </div>
        </div>
    </section>

</body>
</html>
