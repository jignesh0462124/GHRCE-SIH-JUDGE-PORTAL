<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_id = (int)$_POST['team_id'];

    $stmt = $pdo->prepare("UPDATE teams SET current_phase = 2 WHERE team_auto_id = ?");
    $stmt->execute([$team_id]);

    $_SESSION['success'] = "Team moved to Phase 2 successfully!";
    header("Location: admin.php");
    exit;
}
