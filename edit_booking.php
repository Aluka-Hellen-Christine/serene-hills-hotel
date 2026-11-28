<?php
require_once 'auth.php';
require_once 'db.php';

$message = "";
$booking = null;

if (!isset($_GET['id']) || !filter_var($_GET['id'], FILTER_VALIDATE_INT)) {
    die("Invalid booking ID.");
}

$id = (int) $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $guest_name = trim($_POST['guest_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $room_type = trim($_POST['room_type']);
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = (int) $_POST['guests'];
    $special_requests = trim($_POST['special_requests']);
    $booking_status = $_POST['booking_status'];

    if (
        empty($guest_name) || !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        empty($phone) || empty($room_type) ||
        empty($check_in) || empty($check_out) ||
        $guests < 1 || $check_out <= $check_in ||
        !in_array($booking_status, ['Pending', 'Confirmed', 'Cancelled'], true)
    ) {
        $message = "Please enter valid booking details.";
    } else {
        $sql = "UPDATE bookings SET
                guest_name = :guest_name,
                email = :email,
                phone = :phone,
                room_type = :room_type,
                check_in = :check_in,
                check_out = :check_out,
                guests = :guests,
                special_requests = :special_requests,
                booking_status = :booking_status
                WHERE id = :id";

        $stmt = $conn->prepare($sql);

        $stmt->execute([
            ':guest_name' => $guest_name,
            ':email' => $email,
            ':phone' => $phone,
            ':room_type' => $room_type,
            ':check_in' => $check_in,
            ':check_out' => $check_out,
            ':guests' => $guests,
            ':special_requests' => $special_requests,
            ':booking_status' => $booking_status,
            ':id' => $id
        ]);

        $message = "Booking updated successfully!";
    }
}

$stmt = $conn->prepare("SELECT * FROM bookings WHERE id = ?");
$stmt->execute([$id]);
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    die("Booking not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Hotel Booking</title>
</head>
<body>

<h2>Edit Booking</h2>

<p><?php echo htmlspecialchars($message); ?></p>

<form method="POST">

    Guest Name:<br>
    <input type="text" name="guest_name"
        value="<?php echo htmlspecialchars($booking['guest_name']); ?>" required><br><br>

    Email:<br>
    <input type="email" name="email"
        value="<?php echo htmlspecialchars($booking['email']); ?>" required><br><br>

    Phone:<br>
    <input type="text" name="phone"
        value="<?php echo htmlspecialchars($booking['phone']); ?>" required><br><br>

    Room Type:<br>
    <input type="text" name="room_type"
        value="<?php echo htmlspecialchars($booking['room_type']); ?>" required><br><br>

    Check-in:<br>
    <input type="date" name="check_in"
        value="<?php echo htmlspecialchars($booking['check_in']); ?>" required><br><br>

    Check-out:<br>
    <input type="date" name="check_out"
        value="<?php echo htmlspecialchars($booking['check_out']); ?>" required><br><br>

    Number of Guests:<br>
    <input type="number" name="guests" min="1"
        value="<?php echo htmlspecialchars($booking['guests']); ?>" required><br><br>

    Special Requests:<br>
    <textarea name="special_requests"><?php echo htmlspecialchars($booking['special_requests']); ?></textarea><br><br>

    Booking Status:<br>
    <select name="booking_status">
        <?php foreach (['Pending', 'Confirmed', 'Cancelled'] as $status): ?>
            <option value="<?php echo $status; ?>"
                <?php echo $booking['booking_status'] === $status ? 'selected' : ''; ?>>
                <?php echo $status; ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <button type="submit">Update Booking</button>

</form>

<br>
<a href="view_bookings.php">Back to Bookings</a>

</body>
</html>