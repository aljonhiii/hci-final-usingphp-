<?php
session_start();

// Generate CSRF Token for the login form
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Extract error or success messages
$error = $_SESSION['error_message'] ?? '';
$success = $_SESSION['success_message'] ?? '';

// Clear them out so they don't stay on the screen on refresh
unset($_SESSION['error_message'], $_SESSION['success_message']);
?>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Barangay Connect ALJON REYES</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-900 flex flex-col min-h-screen">

    <header class="w-full max-w-7x2 mx-auto px-20 pt-6 pb-2">
        <a href="../index.php" class="inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity group">
            <span class="bg-black text-white font-extrabold text-2xl px-2 py-0.5 rounded-md tracking-tight group-hover:bg-gray-800 transition-colors">
                iM
            </span>
            <span class="text-gray-600 font-extrabold text-2xl tracking-tight">
                ISSUE
            </span>
        </a>
    </header>

    <body class="bg-gray-50 text-gray-900 flex flex-col min-h-screen">

    <main class="flex-grow flex items-center justify-center px-6 pb-12 pt-6">
        <div class="w-full max-w-md bg-white border border-gray-200 rounded-2xl shadow-xl p-8 transition-all">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold tracking-tight mb-2">Sign In</h1>
                <p class="text-gray-500 text-sm">Sign in to report and track community issues.</p>
            </div>

            <?php if ($error): ?>
                <div class="mb-6 p-3 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm text-center font-medium">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="mb-6 p-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm text-center font-medium">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form action="process_login.php" method="POST" class="space-y-6">
                
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-10 pr-4 py-3 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        
                        <input type="password" id="password" name="password" placeholder="Enter your password" required
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg pl-10 pr-10 py-3 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                        
                        <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-black transition">
                            <svg id="eye-icon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="w-full bg-black text-white px-6 py-3 rounded-lg text-sm font-bold hover:bg-gray-700 transition shadow-md transform hover:-translate-y-0.5">
                    Sign In
                </button>

                <div class="text-center mt-6">
                    <p class="text-sm text-gray-500">Don't have an account? <a href="register.php" class="text-black font-semibold hover:underline underline-offset-4">Register here</a></p>
                </div>
            </form>
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 max-w-full mt-auto pd-16">
        <div class="max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row justify-between text-sm">
            <div class="mb-10 md:mb-0 flex-1">
                <div class="flex items-center gap-1 mb-6">
                    <span class="bg-black text-white font-extrabold text-lg px-1.5 py-0.5 rounded tracking-tight">
                        iM
                    </span>
                    <span class="text-gray-600 font-extrabold text-lg tracking-tight">
                        ISSUE
                    </span>
                </div>
                <div class="flex space-x-4 text-gray-400">
                    <a href="#" class="hover:text-black transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg></a>
                    <a href="#" class="hover:text-black transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1v2h3v3h-3v6.95c5.05-.5 9-4.76 9-9.95z"/></svg></a>
                    <a href="#" class="hover:text-black transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8 1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25zM12 7a5 5 0 0 1 5 5 5 5 0 0 1-5 5 5 5 0 0 1-5-5 5 5 0 0 1 5-5zm0 2a3 3 0 0 0-3 3 3 3 0 0 0 3 3 3 3 0 0 0 3-3 3 3 0 0 0-3-3z"/></svg></a>
                    <a href="#" class="hover:text-black transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.58 7.19c-.23-.86-.91-1.54-1.77-1.77C18.25 5 12 5 12 5s-6.25 0-7.81.42c-.86.23-1.54.91-1.77 1.77C2 8.75 2 12 2 12s0 3.25.42 4.81c.23.86.91 1.54 1.77 1.77C5.75 19 12 19 12 19s6.25 0 7.81-.42c.86-.23 1.54-.91 1.77-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3-5.2 3z"/></svg></a>
                </div>
            </div>
            
            <div class="grid grid-cols-2 md:grid-cols-3 gap-8 md:gap-16">
                <div>
                    <h4 class="font-bold mb-4 text-gray-900">Contact Us</h4>
                    <ul class="space-y-3 text-gray-600">
                        <li>Address</li>
                        <li>Phone number</li>
                        <li>Office hour</li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-gray-900">Quick Links</h4>
                    <ul class="space-y-3 text-gray-600">
                        <li><a href="#" class="hover:text-black transition">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-black transition">Terms of Service</a></li>
                        <li><a href="#" class="hover:text-black transition">Help Center</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 text-gray-900">Follow Us</h4>
                    <ul class="space-y-3 text-gray-600">
                        <li><a href="#" class="hover:text-black transition">Facebook</a></li>
                        <li><a href="#" class="hover:text-black transition">Instagram</a></li>
                        <li><a href="#" class="hover:text-black transition">LinkedIn</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
            } else {
                passwordInput.type = 'password';
                eyeIcon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                `;
            }
        }
    </script>

</body>
</html>
