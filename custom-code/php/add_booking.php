<?php
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $guest_name = trim($_POST['guest_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $room_type = trim($_POST['room_type']);
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $guests = (int) $_POST['guests'];
    $special_requests = trim($_POST['special_requests']);

    if (
        empty($guest_name) || empty($email) || empty($phone) ||
        empty($room_type) || empty($check_in) || empty($check_out) ||
        $guests < 1 || $check_out <= $check_in
    ) {
        $message = "Please enter valid booking details.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } else {
        try {
            $sql = "INSERT INTO bookings
                    (guest_name, email, phone, room_type, check_in,
                     check_out, guests, special_requests)
                    VALUES
                    (:guest_name, :email, :phone, :room_type, :check_in,
                     :check_out, :guests, :special_requests)";

            $stmt = $conn->prepare($sql);

            $stmt->execute([
                ':guest_name' => $guest_name,
                ':email' => $email,
                ':phone' => $phone,
                ':room_type' => $room_type,
                ':check_in' => $check_in,
                ':check_out' => $check_out,
                ':guests' => $guests,
                ':special_requests' => $special_requests
            ]);

            $message = "Booking submitted successfully!";

        } catch (PDOException $e) {
            $message = "Unable to submit booking. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hotel Booking</title>
</head>
<body>

    <h2>Serene Hills Hotel - Booking Form</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" action="">

        <label>Guest Name:</label><br>
        <input type="text" name="guest_name" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" required><br><br>

        <label>Room Type:</label><br>
        <select name="room_type" required>
            <option value="">Select a room</option>
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Deluxe">Deluxe</option>
        </select><br><br>

        <label>Check-in Date:</label><br>
        <input type="date" name="check_in" required><br><br>

        <label>Check-out Date:</label><br>
        <input type="date" name="check_out" required><br><br>

        <label>Number of Guests:</label><br>
        <input type="number" name="guests" min="1" value="1" required><br><br>

        <label>Special Requests:</label><br>
        <textarea name="special_requests"></textarea><br><br>

        <button type="submit">Submit Booking</button>

    </form>

</body>
</html>