<?php
session_start();
require_once 'db.php';

// Only admin allowed
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_id = (int)($_POST['team_id'] ?? 0);
    $room_id = $_POST['room_id'] !== "" ? (int)$_POST['room_id'] : null;

    if ($team_id > 0) {
        $stmt = $pdo->prepare("UPDATE teams SET room_id = :room_id WHERE team_auto_id = :team_id");
        $stmt->execute([':room_id' => $room_id, ':team_id' => $team_id]);

        $_SESSION['success'] = "Room assigned successfully.";
    } else {
        $_SESSION['errors'] = ["Invalid team."];
    }

    header("Location: admin.php");
    exit;
}
