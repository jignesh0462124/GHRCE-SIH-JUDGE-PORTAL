<?php
session_start();
require_once 'db.php'; // ensure $pdo connection

// ✅ Check role
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'judge') {
    header("Location: login.php");
    exit;
}

$judge_id = $_SESSION['user_id'];

// ✅ Check active phase
$phaseStmt = $pdo->query("SELECT active_phase FROM phases_control WHERE id=1 LIMIT 1");
$currentPhase = (int)$phaseStmt->fetchColumn();

// ✅ Fetch teams depending on phase
if ($currentPhase === 1) {
    $sql = "SELECT t.team_auto_id, t.team_id, t.team_name, t.problem_statement_id, t.theme,
                   CASE WHEN p.id IS NOT NULL THEN 1 ELSE 0 END AS scored
            FROM teams t
            LEFT JOIN phase1_scores p ON p.team_id = t.team_auto_id AND p.judge_id = :judge_id
            WHERE t.current_phase = 1
            ORDER BY t.team_auto_id ASC";
} else {
    $sql = "SELECT t.team_auto_id, t.team_id, t.team_name, t.problem_statement_id, t.theme,
                   CASE WHEN p.id IS NOT NULL THEN 1 ELSE 0 END AS scored
            FROM teams t
            LEFT JOIN phase2_scores p ON p.team_id = t.team_auto_id AND p.judge_id = :judge_id
            WHERE t.current_phase = 2
            ORDER BY t.team_auto_id ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute(['judge_id' => $judge_id]);
$teams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>SIH Judge Portal - Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen font-sans antialiased">

  <!-- Header -->
  <header class="bg-white border-b shadow-sm sticky top-0 z-20">
    <div class="max-w-7xl mx-auto flex items-center justify-between h-16 px-4">
      <h1 class="font-medium text-gray-800 text-sm sm:text-base">
        SIH Judge Portal GHRCE — <?= $currentPhase === 1 ? "Phase 1" : "Phase 2" ?> Evaluations
      </h1>
      <a href="logout.php" class="text-red-600 font-bold">Logout</a>
    </div>
  </header>

  <!-- Team Evaluations -->
  <section class="max-w-7xl mx-auto px-4 py-6">
    <h2 class="text-lg font-semibold text-gray-800 mb-4">
      <?= $currentPhase === 1 ? "Phase 1" : "Phase 2" ?> Team Evaluations
    </h2>

    <!-- Search -->
    <div class="mb-6">
      <input type="text" placeholder="Search teams..."
             class="w-full border rounded-lg px-4 py-3 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400" />
    </div>

    <!-- Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
      <?php foreach ($teams as $team): ?>
        <div class="bg-white rounded-xl shadow-sm border p-6 flex flex-col justify-between">
          <div>
            <div class="flex justify-between items-start mb-2">
              <div>
                <p class="text-gray-800 font-semibold"><?= htmlspecialchars($team['team_name']) ?></p>
                <p class="text-sm text-gray-500">Team ID: <?= htmlspecialchars($team['team_id']) ?></p>
                <p class="text-sm text-gray-500">Problem ID: <?= htmlspecialchars($team['problem_statement_id']) ?></p>
              </div>
              <?php if ($team['scored']): ?>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-full">Scored</span>
              <?php else: ?>
                <span class="text-xs font-medium text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">Pending</span>
              <?php endif; ?>
            </div>
            <p class="text-gray-600 text-sm mb-3"><?= htmlspecialchars($team['theme']) ?></p>
          </div>

          <?php if (!$team['scored']): ?>
            <button onclick="openModal(<?= $team['team_auto_id'] ?>)" 
              class="bg-orange-500 hover:bg-orange-600 text-white rounded-lg px-4 py-2 text-sm font-medium self-start">
              Submit Score
            </button>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Modal -->
  <div id="scoreModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-full max-w-lg">
      <h3 class="text-lg font-semibold mb-4">
        Submit <?= $currentPhase === 1 ? "Phase 1" : "Phase 2" ?> Score
      </h3>
      <form id="scoreForm" method="POST" action="<?= $currentPhase === 1 ? 'submit_phase1.php' : 'submit_phase2.php' ?>" class="space-y-3">
        <input type="hidden" name="team_id" id="modal_team_id">
        <input type="hidden" name="judge_id" value="<?= $judge_id ?>">

        <div class="grid grid-cols-1 gap-3">
          <?php if ($currentPhase === 1): ?>
            <input type="number" name="presentation" placeholder="Presentation (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="innovation" placeholder="Innovation (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="approach" placeholder="Solution Approach (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="feasibility" placeholder="Technical Feasibility (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="usability" placeholder="Usability/Impact (0-20)" max="20" min="0" required class="border p-2 rounded">
          <?php else: ?>
            <input type="number" name="prototype" placeholder="Prototype Development (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="teamwork" placeholder="Team Work (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="improvement" placeholder="Improvement (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="readiness" placeholder="Product Readiness (0-20)" max="20" min="0" required class="border p-2 rounded">
            <input type="number" name="scope" placeholder="Implementation Scope (0-20)" max="20" min="0" required class="border p-2 rounded">
          <?php endif; ?>
        </div>

        <div class="flex justify-end gap-3 mt-4">
          <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Submit</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    function openModal(teamId) {
      document.getElementById('modal_team_id').value = teamId;
      document.getElementById('scoreModal').classList.remove('hidden');
    }
    function closeModal() {
      document.getElementById('scoreModal').classList.add('hidden');
    }

    // Simple search
    const searchInput = document.querySelector('input[type="text"]');
    searchInput.addEventListener('input', function() {
      const query = this.value.toLowerCase();
      document.querySelectorAll('.grid > div').forEach(card => {
        const text = card.innerText.toLowerCase();
        card.style.display = text.includes(query) ? '' : 'none';
      });
    });
  </script>
</body>
</html>
