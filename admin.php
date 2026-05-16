<?php
session_start();
require_once 'db.php';

// ✅ Check super_admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'super_admin') {
    header("Location: login.php");
    exit;
}

$phaseStmt = $pdo->query("SELECT active_phase FROM phases_control WHERE id=1 LIMIT 1");
$currentPhase = (int)$phaseStmt->fetchColumn();

// ✅ Fetch rooms list
$rooms = $pdo->query("SELECT room_id, room_number FROM rooms ORDER BY room_number ASC")->fetchAll(PDO::FETCH_ASSOC);

// ✅ Fetch Phase 1 scored teams (current_phase=1)
$sql1 = "SELECT t.team_auto_id, t.team_id, t.team_name, t.theme, t.room_id,
                AVG(p.total_score) AS avg_score
         FROM teams t
         INNER JOIN phase1_scores p ON p.team_id = t.team_auto_id
         WHERE t.current_phase = 1
         GROUP BY t.team_auto_id, t.team_id, t.team_name, t.theme, t.room_id
         ORDER BY avg_score DESC";
$stmt1 = $pdo->query($sql1);
$scoredTeams = $stmt1->fetchAll(PDO::FETCH_ASSOC);

// ✅ Fetch Phase 2 teams
$sql2 = "SELECT t.team_auto_id, t.team_id, t.team_name, t.theme, t.room_id,
                AVG(p.total_score) AS avg_score
         FROM teams t
         LEFT JOIN phase2_scores p ON p.team_id = t.team_auto_id
         WHERE t.current_phase = 2
         GROUP BY t.team_auto_id, t.team_id, t.team_name, t.theme, t.room_id
         ORDER BY avg_score DESC";
$stmt2 = $pdo->query($sql2);
$phase2Teams = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// ✅ Handle session messages
$success = $_SESSION['success'] ?? null;
$errors = $_SESSION['errors'] ?? [];
unset($_SESSION['success'], $_SESSION['errors']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIH 2025 Admin Panel</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
  <div class="max-w-7xl mx-auto p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
      <h1 class="text-2xl font-bold">Admin Panel</h1>
      <a href="logout.php" class="px-4 py-2 bg-red-600 text-white rounded">Logout</a>
    </div>

    <!-- Alerts -->
    <?php if ($success): ?>
      <div class="mb-4 p-3 bg-green-100 text-green-700 rounded"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        <?php foreach ($errors as $err) echo "<p>".htmlspecialchars($err)."</p>"; ?>
      </div>
    <?php endif; ?>

    <!-- Tabs -->
    <div class="flex flex-wrap gap-2 mb-6">
      <button onclick="showForm('phaseControl')" class="tab px-4 py-2 bg-indigo-600 text-white rounded">Phase Control</button>
      <button onclick="showForm('teamsForm')" class="tab px-4 py-2 bg-blue-600 text-white rounded">Teams</button>
      <button onclick="showForm('roomsForm')" class="tab px-4 py-2 bg-green-600 text-white rounded">Rooms</button>
      <button onclick="showForm('scoredPhase1')" class="tab px-4 py-2 bg-purple-600 text-white rounded">Phase 1 Results</button>
      <button onclick="showForm('phase2Results')" class="tab px-4 py-2 bg-pink-600 text-white rounded">Phase 2 Results</button>
    </div>

    <!-- Phase Control -->
    <div id="phaseControl" class="form bg-white shadow-md rounded p-6 space-y-4">
      <h2 class="text-xl font-semibold">Competition Phase Control</h2>
      <p class="text-gray-700">Current Active Phase:
        <span class="font-bold text-blue-600">
          <?= $currentPhase === 1 ? 'Phase 1' : 'Phase 2' ?>
        </span>
      </p>
      <form method="POST" action="update_phase.php">
        <input type="hidden" name="new_phase" value="<?= $currentPhase === 1 ? 2 : 1 ?>">
        <button type="submit"
          class="px-4 py-2 rounded text-white <?= $currentPhase === 1 ? 'bg-purple-600' : 'bg-green-600' ?>">
          <?= $currentPhase === 1 ? 'End Phase 1 & Start Phase 2' : 'Reopen Phase 1' ?>
        </button>
      </form>
    </div>

    <!-- Teams Form -->
<form id="teamsForm" class="form hidden bg-white shadow-md rounded p-6 space-y-4" method="POST" action="insert_teams.php">
  <h2 class="text-xl font-semibold">Add Team</h2>
  <input type="text" name="team_id" placeholder="Team ID (e.g., SR2501)" class="w-full border p-2 rounded" required>
  <input type="text" name="team_name" placeholder="Team Name" class="w-full border p-2 rounded" required>
  <input type="number" name="problem_statement_id" placeholder="Problem Statement ID" class="w-full border p-2 rounded" required>
  <input type="text" name="theme" placeholder="Theme" class="w-full border p-2 rounded" required>

  <!-- Room Dropdown -->
  <label class="block text-gray-700 font-medium">Assign Room</label>
  <select name="room_id" class="w-full border p-2 rounded">
    <option value="">-- Select Room --</option>
    <?php foreach ($rooms as $room): ?>
      <option value="<?= $room['room_id'] ?>">
        <?= htmlspecialchars($room['room_number']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
</form>


    <!-- Rooms Form -->
    <form id="roomsForm" class="form hidden bg-white shadow-md rounded p-6 space-y-4" method="POST" action="insert_rooms.php">
      <h2 class="text-xl font-semibold">Add Room</h2>
      <input type="text" name="room_number" placeholder="Room Number" class="w-full border p-2 rounded" required>
      <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Save</button>
    </form>

    <!-- Phase 1 Results -->
    <div id="scoredPhase1" class="form hidden bg-white shadow-md rounded p-6 space-y-4">
      <h2 class="text-xl font-semibold">Scored Teams (Phase 1)</h2>
      <?php if (empty($scoredTeams)): ?>
        <p class="text-gray-500">No teams have been scored yet.</p>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="min-w-full border border-gray-200 text-sm">
            <thead>
              <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2 border">Team ID</th>
                <th class="px-4 py-2 border">Team Name</th>
                <th class="px-4 py-2 border">Theme</th>
                <th class="px-4 py-2 border">Average Score</th>
                <th class="px-4 py-2 border">Room</th>
                <th class="px-4 py-2 border">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($scoredTeams as $team): ?>
              <tr>
                <td class="px-4 py-2 border"><?= htmlspecialchars($team['team_id']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($team['team_name']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($team['theme']) ?></td>
                <td class="px-4 py-2 border font-semibold"><?= round($team['avg_score'], 2) ?></td>
                <td class="px-4 py-2 border">
                  <form method="POST" action="assign_room.php" class="flex items-center gap-2">
                    <input type="hidden" name="team_id" value="<?= $team['team_auto_id'] ?>">
                    <select name="room_id" class="border rounded p-1 text-sm">
                      <option value="">-- Select --</option>
                      <?php foreach ($rooms as $room): ?>
                        <option value="<?= $room['room_id'] ?>" <?= ($room['room_id'] == $team['room_id']) ? 'selected' : '' ?>>
                          <?= htmlspecialchars($room['room_number']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded text-xs">Save</button>
                  </form>
                </td>
                <td class="px-4 py-2 border">
                  <?php if ($currentPhase === 1): ?>
                    <form method="POST" action="send_to_phase2.php">
                      <input type="hidden" name="team_id" value="<?= $team['team_auto_id'] ?>">
                      <button type="submit" class="bg-purple-600 text-white px-3 py-1 rounded text-sm">
                        Send to Phase 2
                      </button>
                    </form>
                  <?php else: ?>
                    <span class="text-gray-400">Locked</span>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Phase 2 Results -->
    <div id="phase2Results" class="form hidden bg-white shadow-md rounded p-6 space-y-4">
      <h2 class="text-xl font-semibold">Teams in Phase 2</h2>
      <?php if (empty($phase2Teams)): ?>
        <p class="text-gray-500">No teams in Phase 2 yet.</p>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="min-w-full border border-gray-200 text-sm">
            <thead>
              <tr class="bg-gray-100 text-left">
                <th class="px-4 py-2 border">Team ID</th>
                <th class="px-4 py-2 border">Team Name</th>
                <th class="px-4 py-2 border">Theme</th>
                <th class="px-4 py-2 border">Average Phase 2 Score</th>
                <th class="px-4 py-2 border">Room</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($phase2Teams as $team): ?>
              <tr>
                <td class="px-4 py-2 border"><?= htmlspecialchars($team['team_id']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($team['team_name']) ?></td>
                <td class="px-4 py-2 border"><?= htmlspecialchars($team['theme']) ?></td>
                <td class="px-4 py-2 border font-semibold">
                  <?= $team['avg_score'] !== null ? round($team['avg_score'], 2) : 'Not Scored Yet' ?>
                </td>
                <td class="px-4 py-2 border">
                  <?php
                  $roomName = null;
                  foreach ($rooms as $room) {
                    if ($room['room_id'] == $team['room_id']) {
                      $roomName = $room['room_number'];
                      break;
                    }
                  }
                  echo $roomName ? htmlspecialchars($roomName) : '<span class="text-gray-400">Not Assigned</span>';
                  ?>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <script>
    function showForm(id) {
      document.querySelectorAll('.form').forEach(f => f.classList.add('hidden'));
      document.getElementById(id).classList.remove('hidden');
    }
  </script>
</body>
</html>
