<?php
session_start();
require_once 'db.php';

// Only admin can change phase
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPhase = (int)$_POST['new_phase'];
    if ($newPhase !== 1 && $newPhase !== 2) {
        die("Invalid phase");
    }

    $stmt = $pdo->prepare("UPDATE phases_control SET active_phase = ? WHERE id=1");
    $stmt->execute([$newPhase]);

    $_SESSION['success'] = "Phase changed to " . ($newPhase === 1 ? "Phase 1" : "Phase 2");
    header("Location: admin.php");
    exit;
}
