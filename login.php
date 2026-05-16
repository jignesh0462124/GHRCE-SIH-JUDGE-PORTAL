<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();

require_once 'db.php'; // $pdo should be defined here

// === If already logged in, redirect to role-based dashboard ===
if (isset($_SESSION['user_id'], $_SESSION['user_role'])) {
    switch ($_SESSION['user_role']) {
        case 'super_admin':
            header('Location: admin.php'); exit;
        case 'judge':
            header('Location: judge_dashboard.php'); exit;
        default:
            header('Location: user_dashboard.php'); exit;
    }
}

// === CONFIG ===
$PASSWORD_COLUMN = 'password';  // your column name
$AUTO_UPGRADE_TO_HASH = true;   // auto-upgrade plaintext to password_hash()

// Polyfill for PHP < 8 (str_starts_with)
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) {
        return $needle !== '' && strpos($haystack, $needle) === 0;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (filter_var($email, FILTER_VALIDATE_EMAIL) && $password !== '') {
        try {
            $sql = "SELECT id, `$PASSWORD_COLUMN` AS pw_hash, role FROM users WHERE email = ? LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                $pwHash = (string)$user['pw_hash'];
                $isValid = false;

                // detect if hashed or plaintext
                $looksHashed = preg_match('/^\$2y\$/', $pwHash) || str_starts_with($pwHash, '$argon2');

                if ($looksHashed) {
                    $isValid = password_verify($password, $pwHash);
                } else {
                    $isValid = hash_equals($pwHash, $password);
                }

                if ($isValid) {
                    // upgrade password if needed
                    if ($AUTO_UPGRADE_TO_HASH) {
                        if (!$looksHashed || password_needs_rehash($pwHash, PASSWORD_DEFAULT)) {
                            $newHash = password_hash($password, PASSWORD_DEFAULT);
                            $up = $pdo->prepare("UPDATE users SET `$PASSWORD_COLUMN` = ? WHERE id = ?");
                            $up->execute([$newHash, $user['id']]);
                        }
                    }

                    // setup session
                    session_regenerate_id(true);
                    $_SESSION['user_id']    = $user['id'];
                    $_SESSION['user_role']  = $user['role'];
                    $_SESSION['user_email'] = $email;

                    // redirect based on role
                    if ($user['role'] === 'super_admin') {
                        header('Location: admin.php'); exit;
                    } elseif ($user['role'] === 'judge') {
                        header('Location: judge_dashboard.php'); exit;
                    } else {
                        header('Location: user_dashboard.php'); exit;
                    }
                } else {
                    $error = 'Invalid email or password.';
                }
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (Throwable $e) {
            $error = 'Login failed: ' . $e->getMessage();
        }
    } else {
        $error = 'Please enter a valid email and password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>SIH Judge Portal GHRCE</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    .dot{width:10px;height:10px;border-radius:50%;display:inline-block;margin-right:6px}
    .dot.orange{background:#ffa500}.dot.red{background:#f44336}.dot.green{background:#4caf50}
    .dot.yellow{background:#ffd600}.dot.blue{background:#2196f3}
    .input-icon{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#6b7280}
    .eye-button{position:absolute;right:12px;top:50%;transform:translateY(-50%);background:transparent;border:0}
    .clip-top-left, .clip-bottom-right{position:absolute;width:120px;height:120px;border:1px solid #e5e7eb;border-radius:18px}
    .clip-top-left{top:-16px;left:-16px}
    .clip-bottom-right{bottom:-16px;right:-16px}
    .blur-circle{position:absolute;filter:blur(60px);opacity:.2;z-index:0}
    .blur-green{top:20px;right:10%;width:220px;height:220px;background:#7ED956}
    .blur-orange{bottom:40px;left:15%;width:200px;height:200px;background:#F8943D}
    .blur-orange-top{top:80px;left:5%;width:120px;height:120px;background:#F8943D}
    .blur-green-bottomleft{bottom:20px;left:2%;width:140px;height:140px;background:#7ED956}
  </style>
</head>
<body class="bg-white min-h-screen relative font-sans antialiased">
  <div class="blur-circle blur-green"></div>
  <div class="blur-circle blur-orange"></div>
  <div class="blur-circle blur-orange-top"></div>
  <div class="blur-circle blur-green-bottomleft"></div>

  <header class="flex items-center h-16 px-4 sm:px-6 md:px-8 border-b border-gray-100 bg-white z-20 relative">
    <div class="flex space-x-1.5 mr-3 sm:mr-4">
      <span class="dot orange"></span><span class="dot red"></span><span class="dot green"></span>
      <span class="dot yellow"></span><span class="dot blue"></span>
    </div>
    <h1 class="text-gray-900 font-bold text-md sm:text-base md:text-lg truncate">SIH Judge Portal GHRCE</h1>
  </header>

  <main class="flex flex-col-reverse md:flex-row justify-center items-center gap-12 px-4 sm:px-8 py-10 max-w-7xl mx-auto min-h-[calc(100vh-4rem)] relative z-10">
    <section class="relative bg-white w-full max-w-md shadow-lg rounded-2xl p-8 pt-20 pb-16 border border-gray-50 z-10 sm:p-10" aria-label="Login form">
      <div class="clip-top-left hidden md:block"></div>
      <div class="clip-bottom-right hidden md:block"></div>

      <h2 class="text-2xl sm:text-3xl font-semibold text-gray-900 mb-1">Welcome</h2>
      <p class="text-sm sm:text-base text-gray-800 mb-8">Sign in to SIH Judge Portal</p>

      <?php if (!empty($error)): ?>
        <div class="mb-4 text-red-600 font-semibold"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <form class="space-y-6" method="POST" novalidate>
        <div class="relative">
          <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25v7.5a2.25 2.25 0 002.25 2.25h13.5A2.25 2.25 0 0021 15.75v-7.5M3 8.25l8.25 4.5 8.25-4.5M3 8.25V6a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 6v2.25" />
          </svg>
          <input id="email" name="email" type="email" required placeholder="Email address"
            class="w-full border border-gray-200 rounded-full py-3 pl-12 pr-4 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
            autocomplete="username" aria-label="Email address"
            value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" />
        </div>

        <div class="relative">
          <svg class="input-icon w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c.41 0 .75.34.75.75v.75h-1.5v-.75c0-.41.34-.75.75-.75zm-3 0a3 3 0 016 0v3a3 3 0 11-6 0v-3z" />
          </svg>
          <input id="password" name="password" type="password" required placeholder="Password"
            class="w-full border border-gray-200 rounded-full py-3 pl-12 pr-12 placeholder-gray-400 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
            autocomplete="current-password" aria-label="Password" />
          <button type="button" tabindex="-1" class="eye-button" aria-label="Toggle password visibility" onclick="togglePasswordVisibility()">
            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
              <path stroke-linecap="round" stroke-linejoin="round" d="M3 12c0 3 4.5 7.5 9 7.5s9-4.5 9-7.5-4.5-7.5-9-7.5-9 4.5-9 7.5z" />
              <circle cx="12" cy="12" r="2.25" />
            </svg>
          </button>
        </div>

        <div class="flex items-center justify-between text-sm text-gray-700">
          <label for="remember" class="flex items-center cursor-pointer select-none">
            <input type="checkbox" id="remember" name="remember" class="mr-2 w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" />
            Remember me
          </label>
          <a href="#" class="text-blue-600 hover:underline focus:outline-none focus:ring-1 focus:ring-blue-400 rounded">Forgot password?</a>
        </div>

        <button type="submit" class="mt-6 w-full bg-blue-600 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 text-white font-semibold rounded-full py-3 transition-colors shadow-md">
          Sign in
        </button>
      </form>
    </section>

    <section class="flex-shrink-0 relative z-10 w-full max-w-xs sm:max-w-sm md:max-w-md flex justify-center mb-12 md:mb-0" aria-label="SIH logo">
      <a href="#" class="block w-full max-w-[260px] mx-auto lg:mx-0">
        <img src="https://i.ibb.co/dswLHf0d/unnamed-1-removebg-preview.png" alt="SIH Logo" class="w-full h-auto" />
      </a>
    </section>
  </main>

  <footer class="w-full text-center text-gray-900 text-base z-10 px-4 pb-6 sm:pb-8 relative">
    <p class="mb-2 font-semibold">Powered by</p>
    <a href="https://gdg.community.dev/ghrce-nagpur/" target="_blank" rel="noopener noreferrer" class="inline-flex justify-center items-center space-x-2">
      <img src="https://i.ibb.co/3yCchDf5/Copy-of-GDG-Professional-Horizontal-Light-1.png" alt="Google Developer Group Logo" class="h-16 w-auto" />
    </a>
  </footer>

  <script>
    function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
      const eyeIcon = document.getElementById('eye-icon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3l18 18M10.58 10.58a3 3 0 014.24 4.24M9.17 9.17a4.5 4.5 0 016.36 6.36M12 15a3 3 0 00-3-3m-7.5 3c1.39 5.56 7.11 8.62 12 8.62 1.17 0 3.64-.64 4.88-1.66M21 12c-2.39 6.06-9.51 9.65-15 8.15" />';
      } else {
        passwordInput.type = 'password';
        eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12c0 3 4.5 7.5 9 7.5s9-4.5 9-7.5-4.5-7.5-9-7.5-9 4.5-9 7.5z" /><circle cx="12" cy="12" r="2.25" />';
      }
    }
  </script>
</body>
</html>
