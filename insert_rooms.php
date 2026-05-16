<?php
session_start();
require_once 'db.php'; // must define $pdo with PDO connection

// Enable error reporting (for debugging)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$message = "";
$messageType = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $room_number = trim($_POST['room_number'] ?? '');

    if ($room_number === '') {
        $message = "❌ Please enter a valid room number.";
        $messageType = "error";
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO rooms (room_number)
                VALUES (:room_number)
            ");
            $stmt->execute([
                ':room_number' => $room_number
            ]);

            $message = "✅ Room '{$room_number}' added successfully!";
            $messageType = "success";
        } catch (PDOException $e) {
            if ($e->getCode() == "23000") { // duplicate entry
                $message = "❌ Room '{$room_number}' already exists.";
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
  <title>Add Room - SIH Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">

  <div class="w-full max-w-md bg-white p-6 rounded-lg shadow-md">
    <h1 class="text-2xl font-bold mb-4 text-center">Add New Room</h1>

    <?php if ($message): ?>
      <div class="mb-4 px-4 py-2 rounded 
        <?= $messageType === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' ?>">
        <?= htmlspecialchars($message) ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <input type="text" name="room_number" placeholder="Room Number (e.g., A101, Lab-1)"
             class="w-full border rounded p-2" required>

      <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 rounded">
        Save Room
      </button>
    </form>

    <div class="text-center mt-4">
      <a href="admin.php" class="text-blue-600 hover:underline">⬅ Back to Admin Panel</a>
    </div>
  </div>

</body>
</html>
