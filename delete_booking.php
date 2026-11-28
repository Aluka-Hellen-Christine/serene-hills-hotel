<?php
require_once 'auth.php';
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: view_bookings.php");
        exit;
    }
}

header("Location: view_bookings.php");
exit;
?>