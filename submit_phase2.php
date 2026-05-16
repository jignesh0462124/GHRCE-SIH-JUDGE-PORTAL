<?php
session_start();
require_once 'db.php'; // $pdo must be defined here

// ✅ Ensure judge is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'judge') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_id   = (int)($_POST['team_id'] ?? 0);
    $judge_id  = (int)($_POST['judge_id'] ?? 0);

    $prototype   = (int)($_POST['prototype'] ?? 0);
    $teamwork    = (int)($_POST['teamwork'] ?? 0);
    $improvement = (int)($_POST['improvement'] ?? 0);
    $readiness   = (int)($_POST['readiness'] ?? 0);
    $scope       = (int)($_POST['scope'] ?? 0);

    $total_score = $prototype + $teamwork + $improvement + $readiness + $scope;

    // Validate inputs
    if ($team_id <= 0 || $judge_id <= 0) {
        die("❌ Invalid data submitted.");
    }
    foreach ([$prototype, $teamwork, $improvement, $readiness, $scope] as $val) {
        if ($val < 0 || $val > 20) {
            die("❌ Each score must be between 0 and 20.");
        }
    }

    try {
        // Prevent double scoring
        $check = $pdo->prepare("SELECT id FROM phase2_scores WHERE team_id = ? AND judge_id = ?");
        $check->execute([$team_id, $judge_id]);
        if ($check->fetch()) {
            die("⚠️ You have already scored this team.");
        }

        // Insert score
        $stmt = $pdo->prepare("
            INSERT INTO phase2_scores
              (team_id, judge_id, prototype, teamwork, improvement, readiness, scope, total_score, submitted_at)
            VALUES
              (:team_id, :judge_id, :prototype, :teamwork, :improvement, :readiness, :scope, :total_score, NOW())
        ");
        $stmt->execute([
            ':team_id' => $team_id,
            ':judge_id' => $judge_id,
            ':prototype' => $prototype,
            ':teamwork' => $teamwork,
            ':improvement' => $improvement,
            ':readiness' => $readiness,
            ':scope' => $scope,
            ':total_score' => $total_score
        ]);

        $_SESSION['success'] = "✅ Score submitted successfully for Team ID $team_id.";
        header("Location: judge_dashboard.php");
        exit;
    } catch (PDOException $e) {
        die("❌ Database error: " . $e->getMessage());
    }
} else {
    header("Location: judge_dashboard.php");
    exit;
}
