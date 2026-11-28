<?php
require_once 'auth.php';
require_once 'db.php';

$stmt = $conn->query("SELECT * FROM bookings ORDER BY created_at DESC");
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Bookings</title>
</head>
<body>

<h2>Serene Hills Hotel - All Bookings</h2>
<p>
    Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!
    <a href="logout.php">Logout</a>
</p>

<?php if (count($bookings) > 0): ?>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Guest Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Room Type</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Guests</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php foreach ($bookings as $booking): ?>
    <tr>
        <td><?= htmlspecialchars($booking['id']) ?></td>
        <td><?= htmlspecialchars($booking['guest_name']) ?></td>
        <td><?= htmlspecialchars($booking['email']) ?></td>
        <td><?= htmlspecialchars($booking['phone']) ?></td>
        <td><?= htmlspecialchars($booking['room_type']) ?></td>
        <td><?= htmlspecialchars($booking['check_in']) ?></td>
        <td><?= htmlspecialchars($booking['check_out']) ?></td>
        <td><?= htmlspecialchars($booking['guests']) ?></td>
        <td><?= htmlspecialchars($booking['booking_status']) ?></td>
        <td>
            <a href="edit_booking.php?id=<?= (int)$booking['id'] ?>">Edit</a>

            <form method="POST" action="delete_booking.php"
                  onsubmit="return confirm('Are you sure you want to delete this booking?');">
                <input type="hidden" name="id"
                       value="<?= (int)$booking['id'] ?>">
                <button type="submit">Delete</button>
            </form>
        </td>
    </tr>
    <?php endforeach; ?>

</table>

<?php else: ?>
    <p>No bookings found.</p>
<?php endif; ?>

</body>
</html>