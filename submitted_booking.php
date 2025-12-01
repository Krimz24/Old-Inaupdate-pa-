<?php
// Database connection
$host = "localhost";
$dbname = "booking_system";
$username = "root";
$password = "";

try {
    // Create PDO connection
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


// Get booking data from form
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$age = trim($_POST['age'] ?? '');
$strand = trim($_POST['strand'] ?? '');
$id = trim($_POST['id'] ?? '');
$yearlevel = trim($_POST['yearlevel'] ?? '');
$pnumber = trim($_POST['pnumber'] ?? '');
$bed = trim($_POST['bed'] ?? '');
$comments = trim($_POST['comments'] ?? ''); 

//Required basic information
if (!$name || !$email) {
    die("Name and email are required.");
}

$created_at = date("Y-m-d H:i:s");

// Insert into database and prepares SQL with ? placeholders
$sql = "INSERT INTO booking (name, email, age, strand, id, yearlevel, pnumber, bed, comments, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

// Prepare statement
$stmt = $pdo->prepare($sql);

// Executes the array of values in a correct order
$stmt->execute([$name, $email, $age, $strand, $id, $yearlevel, $pnumber, $bed, $comments, $created_at]);
    echo 
    "<script>
        alert('Booking form has been sent successfully!');
        window.location.href = 'consultation.php'; //returns to homepage
    </script>";
    
} catch (PDOException $e) {
    echo 'Database error: ' . htmlspecialchars($e->getMessage());
}
?>