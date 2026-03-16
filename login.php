<?php
/**
 * Login Page
 */
require_once __DIR__ . '/config/app.php';

// If already logged in, redirect to dashboard
if (isLoggedIn()) {
    header('Location: /dashboard/');
    exit;
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Try database authentication first
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT id, email, password, name, role FROM users WHERE email = :email AND role = 'admin' LIMIT 1");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                header('Location: /dashboard/');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        } catch (Exception $e) {
            // Fallback: demo mode (when database is not configured)
            if ($email === 'admin@chicoslaspelotas.uy' && $password === 'admin123') {
                $_SESSION['user_id'] = 1;
                $_SESSION['user_email'] = $email;
                $_SESSION['user_name'] = 'Admin';
                $_SESSION['user_role'] = 'admin';
                header('Location: /dashboard/');
                exit;
            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true' }"
      :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?php echo e(APP_NAME); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: { 50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc', 400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca', 800: '#3730a3', 900: '#312e81' },
                    }
                }
            }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link href="/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-gray-50 dark:bg-gray-900 font-['Inter'] antialiased min-h-screen flex items-center justify-center transition-colors duration-300">

    <!-- Background decoration -->
    <div class="fixed inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-40 -right-40 w-80 h-80 bg-primary-500/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 w-full max-w-md mx-4">
        <!-- Dark mode toggle -->
        <div class="absolute -top-12 right-0">
            <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)"
                    class="p-2 rounded-xl bg-white dark:bg-gray-800 shadow-sm border border-gray-200 dark:border-gray-700 hover:scale-105 transition-transform">
                <span x-show="!darkMode" class="material-icons-round text-gray-500">dark_mode</span>
                <span x-show="darkMode" class="material-icons-round text-yellow-400">light_mode</span>
            </button>
        </div>

        <!-- Login Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl border border-gray-200 dark:border-gray-700 p-8 fade-in-up">
            <!-- Logo -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center mx-auto mb-4 shadow-lg shadow-primary-500/25">
                    <span class="material-icons-round text-white text-3xl">campaign</span>
                </div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Marketing Manager</h1>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Sign in to your admin account</p>
            </div>

            <?php if ($error): ?>
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-700 dark:text-red-300 text-sm font-medium flex items-center gap-2">
                <span class="material-icons-round text-lg">error_outline</span>
                <?php echo e($error); ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="/login.php" class="space-y-5">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Email address</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 material-icons-round text-gray-400 text-xl">mail</span>
                        <input type="email" id="email" name="email" required autocomplete="email"
                               value="<?php echo e($_POST['email'] ?? 'admin@chicoslaspelotas.uy'); ?>"
                               class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 text-sm transition-all duration-200"
                               placeholder="admin@example.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">Password</label>
                    <div class="relative" x-data="{ showPassword: false }">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 material-icons-round text-gray-400 text-xl">lock</span>
                        <input :type="showPassword ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password"
                               value="admin123"
                               class="w-full pl-11 pr-11 py-3 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-400 text-sm transition-all duration-200"
                               placeholder="Enter your password">
                        <button type="button" @click="showPassword = !showPassword"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                            <span x-show="!showPassword" class="material-icons-round text-xl">visibility</span>
                            <span x-show="showPassword" class="material-icons-round text-xl">visibility_off</span>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-primary-600 to-primary-700 hover:from-primary-700 hover:to-primary-800 text-white font-semibold text-sm shadow-lg shadow-primary-500/25 transition-all duration-200 hover:scale-[1.02] active:scale-[0.98]">
                    Sign in
                </button>
            </form>

            <!-- Demo credentials -->
            <div class="mt-6 p-3 rounded-xl bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700">
                <p class="text-xs text-gray-500 dark:text-gray-400 text-center">
                    <span class="font-semibold">Demo credentials:</span><br>
                    Email: admin@chicoslaspelotas.uy<br>
                    Password: admin123
                </p>
            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-xs text-gray-400 mt-6">&copy; <?php echo date('Y'); ?> Chicos Las Pelotas — Marketing Manager Pro</p>
    </div>

</body>
</html>
