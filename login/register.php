<?php
session_start();

// Generate CSRF Token if it doesn't exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Extract old data and errors
$old = $_SESSION['form_data'] ?? [];
$server_error = $_SESSION['error_message'] ?? '';
unset($_SESSION['error_message']); 
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Barangay Connect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-gray-50 text-gray-900 flex flex-col min-h-screen">

    <header class="w-full max-w-7xl mx-auto px-6 pt-8 pb-2">
        <a href="../index.php" class="inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity group">
            <span class="bg-black text-white font-extrabold text-2xl px-2 py-0.5 rounded-md tracking-tight group-hover:bg-gray-800 transition-colors">iM</span>
            <span class="text-gray-600 font-extrabold text-2xl tracking-tight">ISSUE</span>
        </a>
    </header>

    <main class="flex-grow flex items-center justify-center px-12 pb-12 pt-6">
        <div class="w-full max-w-lg bg-white border border-gray-200 rounded-2xl shadow-xl p-4 md:p-6 transition-all mb-30">
            
            <div class="text-center mb-6">
                <h1 class="text-3xl font-extrabold tracking-tight mb-2">Sign Up</h1>
                <p class="text-gray-500 text-sm">Create your secure barangay account.</p>
            </div>

            <?php if ($server_error): ?>
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-600 rounded-lg text-sm text-center font-medium leading-relaxed">
                    <?= $server_error ?>
                </div>
            <?php endif; ?>

            <div class="flex items-center gap-2 mb-8">
                <div id="step-indicator-1" class="h-2 flex-1 rounded-full bg-green-500 transition-colors duration-300"></div>
                <div id="step-indicator-2" class="h-2 flex-1 rounded-full bg-gray-200 transition-colors duration-300"></div>
                <div id="step-indicator-3" class="h-2 flex-1 rounded-full bg-gray-200 transition-colors duration-300"></div>
            </div>

            <form id="registerForm" action="process_register.php" method="POST">
                
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                <div id="step1" class="space-y-5 transition-opacity duration-300">
                    <h2 class="text-lg font-bold border-b pb-2 mb-4">Step 1: Personal Identity</h2>
                    
                    <div class="grid grid-rows-3 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Last Name</label>
                            <input type="text" name="last_name" required pattern="[a-zA-Z\s\-ñÑ]+" title="Letters and spaces only." value="<?= htmlspecialchars($old['last_name'] ?? '') ?>" oninput="validateRealTime(this)"
                                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                            <p id="err_last_name" class="text-xs text-red-500 mt-1 hidden"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">First Name</label>
                            <input type="text" name="first_name" required pattern="[a-zA-Z\s\-ñÑ]+" title="Letters and spaces only." value="<?= htmlspecialchars($old['first_name'] ?? '') ?>" oninput="validateRealTime(this)"
                                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                            <p id="err_first_name" class="text-xs text-red-500 mt-1 hidden"></p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Middle Name <span class="text-gray-400 font-normal text-xs">(Optional)</span></label>
                            <input type="text</label>
                            <input type="text" name="middle_name" placeholder="Optional" value="<?= htmlspecialchars($old['middle_name'] ?? '') ?>" oninput="validateRealTime(this)"
                                class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                            <p id="err_middle_name" class="text-xs text-red-500 mt-1 hidden"></p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Birthday</label>
                        <input type="date" name="birthday" required max="<?= date('Y-m-d') ?>" title="Please select a valid date of birth." value="<?= htmlspecialchars($old['birthday'] ?? '') ?>" oninput="validateRealTime(this)"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white text-gray-600">
                        <p id="err_birthday" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                    <div class="pt-4">
                        <button type="button" onclick="nextStep(1)" class="w-full bg-black text-white px-6 py-3 rounded-lg text-sm font-bold tracking-wide hover:bg-gray-800 transition shadow-md">Next</button>
                    </div>
                </div>

                <div id="step2" class="space-y-5 hidden transition-opacity duration-300">
                    <h2 class="text-lg font-bold border-b pb-2 mb-4">Step 2: Residency & Contact</h2>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Purok / Zone</label>
                        <select id="purok" name="purok" required title="Please select your Purok." oninput="validateRealTime(this)" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white text-gray-700">
                            <option value="" disabled <?= empty($old['purok']) ? 'selected' : '' ?>>Select your Purok</option>
                            <option value="Purok 1" <?= ($old['purok'] ?? '') == 'Purok 1' ? 'selected' : '' ?>>Purok 1</option>
                            <option value="Purok 2" <?= ($old['purok'] ?? '') == 'Purok 2' ? 'selected' : '' ?>>Purok 2</option>
                            <option value="Purok 3" <?= ($old['purok'] ?? '') == 'Purok 3' ? 'selected' : '' ?>>Purok 3</option>
                            <option value="Purok 4" <?= ($old['purok'] ?? '') == 'Purok 4' ? 'selected' : '' ?>>Purok 4</option>
                            <option value="Purok 5" <?= ($old['purok'] ?? '') == 'Purok 5' ? 'selected' : '' ?>>Purok 5</option>
                            <option value="Purok 6" <?= ($old['purok'] ?? '') == 'Purok 6' ? 'selected' : '' ?>>Purok 6</option>
                            <option value="Purok 7" <?= ($old['purok'] ?? '') == 'Purok 7' ? 'selected' : '' ?>>Purok 7</option>
                        </select>
                        <p id="err_purok" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Street / House No. <span class="text-gray-400 font-normal text-xs">(Optional)</span></label>
                        <input type="text" id="street" name="street" placeholder="e.g., Blk 1 Lot 2, Macopa St." value="<?= htmlspecialchars($old['street'] ?? '') ?>" oninput="validateRealTime(this)"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                        <p id="err_street" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" id="phone_number" name="phone_number" placeholder="09123456789" required pattern="09[0-9]{9}" title="Must be an 11-digit number starting with 09" value="<?= htmlspecialchars($old['phone_number'] ?? '') ?>" oninput="validateRealTime(this)"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                        <p id="err_phone_number" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="button" onclick="prevStep(2)" class="w-1/3 bg-white text-black border border-gray-300 px-6 py-3 rounded-lg text-sm font-bold hover:bg-gray-50 transition">Back</button>
                        <button type="button" onclick="nextStep(2)" class="w-2/3 bg-black text-white px-6 py-3 rounded-lg text-sm font-bold hover:bg-gray-800 transition shadow-md">Next</button>
                    </div>
                </div>

                <div id="step3" class="space-y-5 hidden transition-opacity duration-300">
                    <h2 class="text-lg font-bold border-b pb-2 mb-4">Step 3: Account Security</h2>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" placeholder="juan@example.com" required title="Please enter a valid email." value="<?= htmlspecialchars($old['email'] ?? '') ?>" oninput="validateRealTime(this)"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                        <p id="err_email" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                   <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                        <input type="password" id="reg_password" name="password" placeholder="Create a strong password" required minlength="8" 
                            pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" 
                            title="Requires 1 uppercase, 1 lowercase, 1 number, and min 8 chars." 
                            oninput="validateRealTime(this); checkPasswordMatch();"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                        <p id="err_reg_password" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Type password again" required oninput="checkPasswordMatch()"
                            class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                        <p id="err_confirm_password" class="text-xs text-red-500 mt-1 hidden"></p>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="button" onclick="prevStep(3)" class="w-1/3 bg-white text-black border border-gray-300 px-6 py-3 rounded-lg text-sm font-bold hover:bg-gray-50 transition">Back</button>
                        <button type="submit" id="submitBtn" class="w-2/3 bg-blue-600 text-white px-6 py-3 rounded-lg text-sm font-bold hover:bg-blue-700 transition shadow-md transform hover:-translate-y-0.5">Create Account</button>
                    </div>
                </div>

                <div class="text-center mt-6">
                    <p class="text-sm text-gray-500">Already have an account? <a href="login.php" class="text-black font-semibold hover:underline underline-offset-4">Sign In</a></p>
                </div>

            </form>
        </div>
    </main>

  <footer class="bg-white border-t border-gray-200 max-w-full mt-auto">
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
        const totalSteps = 3;

        // --- REAL TIME VALIDATION LOGIC ---
        function validateRealTime(field) {
            const errorEl = document.getElementById('err_' + field.name);
            if (!errorEl) return true;

            if (!field.checkValidity()) {
                // Show Error text and add Red Border
                errorEl.classList.remove('hidden');
                field.classList.add('border-red-500', 'ring-1', 'ring-red-500', 'bg-red-50');
                field.classList.remove('focus:border-black', 'focus:ring-black');
                
                // Prioritize custom title messages, otherwise use default browser message
                if (field.validity.valueMissing) {
                    errorEl.innerText = "This field is required.";
                } else if ((field.validity.patternMismatch || field.validity.typeMismatch) && field.title) {
                    errorEl.innerText = field.title;
                } else {
                    errorEl.innerText = field.validationMessage;
                }
                return false;
            } else {
                // Hide Error text and restore normal Border
                errorEl.classList.add('hidden');
                field.classList.remove('border-red-500', 'ring-1', 'ring-red-500', 'bg-red-50');
                field.classList.add('focus:border-black', 'focus:ring-black');
                return true;
            }
        }

        function checkPasswordMatch() {
            const pwd = document.getElementById('reg_password');
            const confirm = document.getElementById('confirm_password');
            const errorEl = document.getElementById('err_confirm_password');

            // Only check if confirm password has been typed into
            if (confirm.value !== "") {
                if (pwd.value !== confirm.value) {
                    errorEl.innerText = "Passwords do not match.";
                    errorEl.classList.remove('hidden');
                    confirm.classList.add('border-red-500', 'ring-1', 'ring-red-500', 'bg-red-50');
                    return false;
                } else {
                    errorEl.classList.add('hidden');
                    confirm.classList.remove('border-red-500', 'ring-1', 'ring-red-500', 'bg-red-50');
                    return true;
                }
            }
            return false;
        }

        // --- NAVIGATION LOGIC ---
        function nextStep(currentStep) {
            const currentDiv = document.getElementById(`step${currentStep}`);
            const inputs = currentDiv.querySelectorAll('input, select');
            let isValid = true;

            // Run validation on all fields in this step before moving
            for (let input of inputs) {
                if (input.name === 'confirm_password') {
                    if (!checkPasswordMatch()) isValid = false;
                } else {
                    if (!validateRealTime(input)) isValid = false;
                }
            }

            if (isValid) {
                document.getElementById(`step${currentStep}`).classList.add('hidden');
                document.getElementById(`step${currentStep + 1}`).classList.remove('hidden');
                updateProgressBar(currentStep + 1);
            }
        }

        function prevStep(currentStep) {
            document.getElementById(`step${currentStep}`).classList.add('hidden');
            document.getElementById(`step${currentStep - 1}`).classList.remove('hidden');
            updateProgressBar(currentStep - 1);
        }

        // --- NEW SEGMENTED PROGRESS BAR LOGIC ---
        function updateProgressBar(step) {
            for (let i = 1; i <= totalSteps; i++) {
                const indicator = document.getElementById(`step-indicator-${i}`);
                if (i <= step) {
                    indicator.classList.remove('bg-gray-200');
                    indicator.classList.add('bg-green-500');
                } else {
                    indicator.classList.remove('bg-green-500');
                    indicator.classList.add('bg-gray-200');
                }
            }
        }

        // Final intercept on form submission
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            if (!checkPasswordMatch() || !validateRealTime(document.getElementById('reg_password'))) {
                e.preventDefault(); // Stop form submission if passwords are bad
            }
        });
    </script>

</body>
</html>