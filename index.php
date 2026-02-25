<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barangay Connect - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Inter', sans-serif; } </style>
</head>
<body class="bg-white text-gray-900 overflow-x-hidden">

<nav class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100 max-w-full px-6 py-4 transition-all">
        <div class="max-w-7xl mx-auto w-full flex items-center justify-between relative">
            
            <div class="flex flex-1 justify-start">
<header class="w-full max-w-7x2 mx-auto px-2 pt-2 pb-2">
        <a href="index.php" class="inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity group">
            <span class="bg-black text-white font-extrabold text-2xl px-2 py-0.5 rounded-md tracking-tight group-hover:bg-gray-800 transition-colors">
                iM
            </span>
            <span class="text-gray-600 font-extrabold text-2xl tracking-tight">
                ISSUE
            </span>
        </a>
    </header>
            </div>

            <div class="hidden md:flex space-x-8 text-sm font-medium absolute left-1/2 transform -translate-x-1/2" id="nav-menu">
                <a href="about.php" class="text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">About</a>
                <a href="#why-us" class="nav-item text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">Why Us</a>
                <a href="#how-it-works" class="nav-item text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">How It Works</a>
                <a href="#feedback" class="nav-item text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">View</a>
            </div>

            <div class="flex flex-1 justify-end items-center space-x-4">
                <a href="login/login.php" class="bg-black text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-gray-800 transition">Login</a>
                <a href="login/register.php" class="bg-white text-black border border-gray-300 px-6 py-2 rounded-md text-sm font-medium hover:bg-gray-50 transition">Register</a>
            </div>
            
        </div>
    </nav>
    <section class="max-w-7xl mx-auto px-6 pt-16 pb-12 text-center md:text-left flex flex-col items-center">
        <div class="w-full text-left mb-8">
            <h1 class="text-5xl md:text-6xl font-extrabold uppercase tracking-tight mb-4">Barangay Connect</h1>
            <p class="text-gray-600 text-lg max-w-2xl mb-8">
                Together, let's keep our community safe. Report, track, and resolve concerns effortlessly through our transparent digital barangay platform.
            </p>
            <div class="flex space-x-4">
                <a href="#how-it-works" class="bg-black text-white px-8 py-3 rounded-md text-sm font-medium hover:bg-gray-800 transition shadow-lg">Get Started</a>
                <a href="about.php" class="bg-white border border-gray-300 text-black px-8 py-3 rounded-md text-sm font-medium hover:bg-gray-50 transition">Learn More</a>
            </div>
        </div>
        <div class="w-full mt-10 rounded-3xl overflow-hidden shadow-2xl h-64 md:h-[500px]">
            <img src="images/img_baranggay_hall.webp" alt="Community Illustration" class="w-full h-full object-cover">
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-8 mb-10">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center bg-gray-50 rounded-2xl py-8 shadow-sm border border-gray-100">
            <div><h4 class="text-3xl font-extrabold text-black">100%</h4><p class="text-gray-500 text-sm mt-1">Confidential</p></div>
            <div><h4 class="text-3xl font-extrabold text-black">24/7</h4><p class="text-gray-500 text-sm mt-1">System Access</p></div>
            <div><h4 class="text-3xl font-extrabold text-black">3</h4><p class="text-gray-500 text-sm mt-1">Lupon Stages</p></div>
            <div><h4 class="text-3xl font-extrabold text-black">1</h4><p class="text-gray-500 text-sm mt-1">Unified Community</p></div>
        </div>
    </section>

    <section id="why-us" class="max-w-7xl mx-auto px-6 py-20 scroll-mt-20">
        <h2 class="text-3xl font-bold mb-12">Why Use Our System?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="group cursor-pointer">
                <div class="bg-gray-100 h-48 rounded-xl mb-6 flex items-center justify-center overflow-hidden shadow-sm transition transform group-hover:-translate-y-2 group-hover:shadow-lg">
                    <img src="images/1.webp" alt="Easy Submission" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-lg mb-2 group-hover:text-blue-600 transition">Easy Submission</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Submit complaints or suggestions in minutes from your phone or computer. Attach photo evidence instantly.</p>
            </div>
            <div class="group cursor-pointer">
                <div class="bg-indigo-50 h-48 rounded-xl mb-6 flex items-center justify-center overflow-hidden shadow-sm transition transform group-hover:-translate-y-2 group-hover:shadow-lg">
                     <img src="images/traf.avif" alt="Transparent Tracking" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-lg mb-2 group-hover:text-blue-600 transition">Transparent Tracking</h3>
                <p class="text-gray-600 text-sm leading-relaxed">See real-time updates on the progress of your report through our interactive stepper timeline.</p>
            </div>
            <div class="group cursor-pointer">
                <div class="bg-gray-100 h-48 rounded-xl mb-6 flex items-center justify-center overflow-hidden shadow-sm transition transform group-hover:-translate-y-2 group-hover:shadow-lg">
                     <img src="images/lpgp.jpg" alt="Lupon Mediation" class="w-full h-full object-cover">
                </div>
                <h3 class="font-bold text-lg mb-2 group-hover:text-blue-600 transition">Lupon Mediation</h3>
                <p class="text-gray-600 text-sm leading-relaxed">Official disputes are handled fairly through the Lupon Tagapamayapa with automated hearing schedules.</p>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-16 scroll-mt-20">
        <div class="md:w-1/2">
            <h2 class="text-3xl font-bold mb-8">How It Works</h2>
            
            <div class="mb-6 flex items-start gap-4">
                <div class="bg-black text-white rounded-full w-8 h-8 flex items-center justify-center font-bold shrink-0">1</div>
                <div>
                    <h3 class="font-bold text-lg mb-1">A Simple & Transparent Process</h3>
                    <p class="text-gray-600 text-sm">From the moment you submit an issue to its resolution, every step is clear and trackable on your dashboard.</p>
                </div>
            </div>
            
            <div class="mb-6 flex items-start gap-4">
                <div class="bg-black text-white rounded-full w-8 h-8 flex items-center justify-center font-bold shrink-0">2</div>
                <div>
                    <h3 class="font-bold text-lg mb-1">Easy to use website</h3>
                    <p class="text-gray-600 text-sm">The system features color-coded categories and clean UI/UX that helps users of all ages navigate with ease.</p>
                </div>
            </div>

            <div class="mb-8 flex items-start gap-4">
                <div class="bg-black text-white rounded-full w-8 h-8 flex items-center justify-center font-bold shrink-0">3</div>
                <div>
                    <h3 class="font-bold text-lg mb-1">Fast & Secure</h3>
                    <p class="text-gray-600 text-sm">The system ensures the credibility and confidentiality of each user, hiding sensitive Lupon data from the public feed.</p>
                </div>
            </div>

            <div class="flex space-x-4 ml-12">
                <a href="login.php" class="bg-black text-white px-6 py-3 rounded-md text-sm font-medium hover:bg-gray-800 transition">Submit a report</a>
                <a href="login.php" class="bg-gray-200 text-black px-6 py-3 rounded-md text-sm font-medium hover:bg-gray-300 transition">Track your Report</a>
            </div>
        </div>
        <div class="md:w-1/2 bg-blue-50 rounded-3xl h-[450px] flex items-center justify-center overflow-hidden shadow-inner border border-blue-100">
            <img src="images/illus.jpg" alt="3D Checklist Illustration" class="w-full h-full object-cover hover:scale-105 transition duration-500">
        </div>
    </section>

    <section id="feedback" class="bg-gray-50 py-24 scroll-mt-10">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-12 text-center md:text-left">Community Feedback</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <p class="text-gray-700 font-medium mb-6 italic">"This system made reporting the broken streetlight so easy. The tracking feature is fantastic!"</p>
                    <div class="flex items-center gap-3">
                        <img src="https://placehold.co/100x100/1a1a1a/ffffff?text=MS" alt="Avatar" class="w-10 h-10 rounded-full">
                        <div><h4 class="font-bold text-sm">Maria Santos</h4><p class="text-xs text-gray-500">Zone 2 Resident</p></div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <p class="text-gray-700 font-medium mb-6 italic">"The Lupon process was handled very professionally. Thank you for helping us settle our boundary dispute."</p>
                    <div class="flex items-center gap-3">
                        <img src="https://placehold.co/100x100/1a1a1a/ffffff?text=PR" alt="Avatar" class="w-10 h-10 rounded-full">
                        <div><h4 class="font-bold text-sm">Pedro Reyes</h4><p class="text-xs text-gray-500">Business Owner</p></div>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition">
                    <p class="text-gray-700 font-medium mb-6 italic">"I love the transparency. Seeing the status update to 'In Progress' gives the community peace of mind."</p>
                    <div class="flex items-center gap-3">
                        <img src="https://placehold.co/100x100/1a1a1a/ffffff?text=AC" alt="Avatar" class="w-10 h-10 rounded-full">
                        <div><h4 class="font-bold text-sm">Ana Cruz</h4><p class="text-xs text-gray-500">Student</p></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-6 py-16 mb-20 flex flex-col md:flex-row justify-between items-center border-b border-gray-200 pb-20">
        <div class="mb-6 md:mb-0 text-center md:text-left">
            <h2 class="text-3xl font-bold mb-2">Ready to make a difference?</h2>
            <p class="text-gray-500">Join the platform and help improve our barangay today.</p>
        </div>
        <div class="flex space-x-4">
            <a href="login.php" class="bg-black text-white px-8 py-3 rounded-md text-sm font-medium hover:bg-gray-800 transition">Login</a>
            <a href="register.php" class="bg-gray-200 text-black px-8 py-3 rounded-md text-sm font-medium hover:bg-gray-300 transition">Register</a>
        </div>
    </section>

    <footer class="max-w-7xl mx-auto px-6 pb-12 flex flex-col md:flex-row justify-between text-sm">
        <div class="mb-10 md:mb-0">
            <a href="index.php" class="inline-flex items-center gap-1.5 hover:opacity-80 transition-opacity group">
            <span class="bg-black text-white font-extrabold text-2xl px-2 py-0.5 rounded-md tracking-tight group-hover:bg-gray-800 transition-colors">
                iM
            </span>
            <span class="text-gray-600 font-extrabold text-2xl tracking-tight">
                ISSUE
            </span>
        </a>
            <div class="flex space-x-4 text-gray-500">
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
    </footer>
<script>
        const sections = document.querySelectorAll("section");
        const navItems = document.querySelectorAll(".nav-item");

        window.addEventListener("scroll", () => {
            let current = "";
            const pageY = window.pageYOffset;
            
            sections.forEach((section) => {
                if (pageY >= section.offsetTop - 150) {
                    current = section.getAttribute("id");
                }
            });

            navItems.forEach((link) => {
                // Reset styling
                link.classList.remove("text-black", "border-black");
                link.classList.add("text-gray-500", "border-transparent");

                // Apply active underline styling
                if (link.getAttribute("href").includes(current)) {
                    link.classList.remove("text-gray-500", "border-transparent");
                    link.classList.add("text-black", "border-black");
                }
            });
        });
        </script>

</body>
</html>