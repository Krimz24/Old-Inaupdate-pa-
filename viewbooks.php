<?php
session_start();

// Restrict access to logged-in admins only
if (!isset($_SESSION['admin_id'])) {
    echo "
    <script>
      alert('Access denied. Please log in first.');
      window.location.href = 'admin_login.html';
    </script>";
    exit;
}

// Connects to the database
$host = "localhost";
$dbname = "booking_system";
$username = "root";
$password = "";

// Connects to the database
$host = "localhost";
$dbname = "booking_system";
$username = "root";
$password = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Handles the delete request
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $stmt = $pdo->prepare("DELETE FROM booking WHERE id = ?");
        $stmt->execute([$delete_id]);

        echo "
        <script>
            alert('Booking deleted successfully!');
            window.location.href = 'view_books.php';
        </script>";
        exit;
    }

    // Gets all the 'booking' (jesus fucking christ the names)
    $stmt = $pdo->query("SELECT * FROM booking ORDER BY created_at DESC");
    $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Bookings | Admin</title>
    <link rel="stylesheet" href="../booking.css">
    <link rel="icon" href="https://www.stimunoz.edu.ph/wp-content/uploads/2023/03/cropped-STI-College-Munoz-EDSA.png">
    <style>

        /*some style I added here cus i was too lazy with making a very specific file for this*/
        header {
            background-color: var(--blue);
            color: white;
            padding: 15px;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            border-color: black;
            background-color: white;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: var(--blue);
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;;
        }
        .special-button {
            margin: 15px 0;
            display: inline-block;
            padding: 10px 20px;
            background-color: var(--blue);
            color: yellow;
            border-radius: 5px;
            text-decoration: none;
        }
        .special-button:hover {
            background-color: #003080;
        }
    </style>
</head>
<body>

<header>
    <h2>All Clinic Bookings</h2>
</header>

<div class="main">
    <a href="admin_dashboard.php" class="special-button">Back to Dashboard</a>

    <!-- table stuff -->
    <?php if (count($bookings) > 0): ?>
        <table>
            <tr>
                <th>Booking ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Age</th>
                <th>Strand</th>
                <th>Student ID</th>
                <th>Year level</th>
                <th>Phone number</th>
                <th>Reason</th>
                <th>Comments</th>
                <th>Created at</th>
                <th>Delete</th>
            </tr>
            <?php foreach ($bookings as $row): ?>
                <tr>
                    <!-- gets the info from the database for booking-->
                    <td><?= htmlspecialchars($row['bookingid']); ?></td>
                    <td><?= htmlspecialchars($row['name']); ?></td>
                    <td><?= htmlspecialchars($row['email']); ?></td>
                    <td><?= htmlspecialchars($row['age']); ?></td>
                    <td><?= htmlspecialchars($row['strand']); ?></td>
                    <td><?= htmlspecialchars($row['id']); ?></td>
                    <td><?= htmlspecialchars($row['yearlevel']); ?></td>
                    <td><?= htmlspecialchars($row['pnumber']); ?></td>
                    <td><?= htmlspecialchars($row['bed']); ?></td>
                    <td><?= htmlspecialchars($row['comments']); ?></td>
                    <td><?= htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <!--deletes the appointment made by users-->
                        <form method="GET" onsubmit="return confirmDelete();" style="display:inline;">
                            <input type="hidden" name="delete" value="<?= $row['id']; ?>">
                            <button type="submit" class="special-button">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p>No bookings found.</p>
    <?php endif; ?>
</div>

<!--confirmation incase the nurse is a tsundere-->
<script>
function confirmDelete() {
    return confirm("Are you sure you want to delete this booking?");
}
</script>
</body>
</html>