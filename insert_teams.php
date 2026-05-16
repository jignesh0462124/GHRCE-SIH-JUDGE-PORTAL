<?php
session_start();
require_once 'db.php'; // must define $pdo with PDO connection

// Enable error reporting (for debugging during development)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$message = "";
$messageType = "";

// ✅ Fetch available rooms for dropdown
$rooms = $pdo->query("SELECT room_id, room_number FROM rooms ORDER BY room_number ASC")->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $team_id  = trim($_POST['team_id'] ?? '');
    $team_name = trim($_POST['team_name'] ?? '');
    $problem_statement_id = (int)($_POST['problem_statement_id'] ?? 0);
    $theme = trim($_POST['theme'] ?? '');
    $room_id = !empty($_POST['room_id']) ? (int)$_POST['room_id'] : null;
    $current_phase = 1;

    if ($team_id === '' || $team_name === '' || $problem_statement_id <= 0 || $theme === '') {
        $message = "❌ Please fill all fields correctly.";
        $messageType = "error";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO teams (team_id, team_name, problem_statement_id, theme, current_phase, room_id)
                VALUES (:team_id, :team_name, :problem_statement_id, :theme, :current_phase, :room_id)
            ");
            $stmt->execute([
                ':team_id' => $team_id,
                ':team_name' => $team_name,
                ':problem_statement_id' => $problem_statement_id,
                ':theme' => $theme,
                ':current_phase' => $current_phase,
                ':room_id' => $room_id
            ]);
            $message = "✅ Team '{$team_name}' added successfully!";
            $messageType = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") {
                $message = "❌ Team ID '{$team_id}' already exists.";
            } else {
                $message = "❌ Database error: " . $e->getMessage();
            }
            $messageType = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Team - SIH Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4 text-center">Add New Team</h1>

    <?php if ($message): ?>
      <div class="mb-4 px-4 py-2 rounded 
        <?= $messageType === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="text" name="team_id" placeholder="Team ID (e.g., SR2501)"
             class="w-full border rounded p-2" required>

      <input type="text" name="team_name" placeholder="Team Name"
             class="w-full border rounded p-2" required>

      <input type="number" name="problem_statement_id" placeholder="Problem Statement ID"
             class="w-full border rounded p-2" required>

      <input type="text" name="theme" placeholder="Theme"
             class="w-full border rounded p-2" required>

      <!-- Room Dropdown -->
      <select name="room_id" class="w-full border rounded p-2">
        <option value="">-- Assign Room (Optional) --</option>
        <?php foreach ($rooms as $room): ?>
          <option value="<?= $room['room_id'] ?>">
            <?= htmlspecialchars($room['room_number']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded">
        Save Team
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="admin.php" class="text-blue-600 hover:underline">⬅ Back to Admin Panel</a>
    </div>
  </div>

</body>
</html>
