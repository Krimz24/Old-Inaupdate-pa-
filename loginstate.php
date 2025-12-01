<?php
session_start();

$host = "localhost";
$dbname = "booking_system";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Get the login input
    $user = trim($_POST['username'] ?? '');
    $pass = trim($_POST['pword'] ?? '');

    if (!$user || !$pass) {
        die("Please fill in all fields.");
    }

    // Get account by username only
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user]);

    $account = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($account && password_verify($pass, $account['pword'])) {
        // ✅ Correct password
        $_SESSION['userid'] = $account['userid'];
        $_SESSION['username'] = $account['username'];
        $_SESSION['studentid'] = $account['studentid'];

        echo "
        <script>
          alert('Welcome, " . htmlspecialchars($account['username']) . "!');
          window.location.href = 'consultation.php';
        </script>";
    } else {
        // ❌ Wrong username or password
        echo "
        <script>
          alert('Invalid username or password.');
          window.location.href = 'login.php';
        </script>";
    }

} catch (PDOException $e) {
    echo 'Database error: ' . htmlspecialchars($e->getMessage());
}
?>
