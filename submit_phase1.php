<?php
session_start();
require_once 'db.php';

if ($_SESSION['user_role'] !== 'judge') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_id = (int)$_POST['team_id'];
    $judge_id = (int)$_POST['judge_id'];

    $presentation = (int)$_POST['presentation'];
    $innovation = (int)$_POST['innovation'];
    $approach = (int)$_POST['approach'];
    $feasibility = (int)$_POST['feasibility'];
    $usability = (int)$_POST['usability'];

    // prevent double scoring
    $check = $pdo->prepare("SELECT id FROM phase1_scores WHERE team_id=? AND judge_id=?");
    $check->execute([$team_id, $judge_id]);
    if ($check->fetch()) {
        die("Already scored. Not allowed.");
    }

    $stmt = $pdo->prepare("INSERT INTO phase1_scores 
        (team_id, judge_id, presentation_of_solution, innovation, solution_approach, technical_feasibility, usability_impact_readiness)
        VALUES (?,?,?,?,?,?,?)");
    $stmt->execute([$team_id, $judge_id, $presentation, $innovation, $approach, $feasibility, $usability]);

    header("Location: judge_dashboard.php?success=1");
    exit;
}
