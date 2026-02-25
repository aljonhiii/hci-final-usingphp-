<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Barangay Connect</title>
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

            <div class="hidden md:flex space-x-8 text-sm font-medium absolute left-1/2 transform -translate-x-1/2">
                <a href="about.php" class="text-black border-b-2 border-black pb-1 transition">About</a>
                <a href="index.php#why-us" class="text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">Why Us</a>
                <a href="index.php#how-it-works" class="text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">How It Works</a>
                <a href="index.php#feedback" class="text-gray-500 hover:text-black border-b-2 border-transparent pb-1 transition">View</a>
            </div>

            <div class="flex flex-1 justify-end items-center space-x-4">
                <a href="login/login.php" class="bg-black text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-gray-800 transition">Login</a>
                <a href="login/register.php" class="bg-white text-black border border-gray-300 px-6 py-2 rounded-md text-sm font-medium hover:bg-gray-50 transition">Register</a>
            </div>
            
        </div>
    </nav>

    <section class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-16">
        <div class="md:w-1/2">
            <h2 class="text-5xl font-extrabold mb-6 tracking-tight">About Us</h2>
            <h3 class="font-bold text-sm uppercase tracking-widest mb-4 text-gray-500">Community Issue-Reporting System</h3>
            <p class="text-gray-600 text-lg leading-relaxed mb-6">
                The Community Issue Reporting System is a digital platform designed to help citizens report, track, and resolve community concerns efficiently.
            </p>
            <p class="text-gray-600 text-base leading-relaxed mb-8">
                This system provides a secure and organized way for barangay residents to submit issues such as garbage disposal, flooding, street problems, health concerns, noise disturbances, or disputes. By simulating the real barangay workflow, including the Lupon dispute resolution process, it ensures accountability, transparency, and community engagement.
            </p>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                    <h4 class="font-bold text-black mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                        Our Mission
                    </h4>
                    <p class="text-sm text-gray-600">To bridge the gap between barangay officials and residents through accessible digital governance.</p>
                </div>
                <div class="bg-gray-50 p-5 rounded-xl border border-gray-100">
                    <h4 class="font-bold text-black mb-2 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                        Our Vision
                    </h4>
                    <p class="text-sm text-gray-600">A peaceful, organized, and proactive community where every citizen's voice is heard and acted upon.</p>
                </div>
            </div>
        </div>
        <div class="md:w-1/2 h-[500px] rounded-3xl overflow-hidden shadow-2xl">
            <img src="images/br-hl.png" alt="Barangay Hall Building" class="w-full h-full object-cover">
        </div>
    </section>

    <section class="max-w-3xl mx-auto px-6 py-12 mb-24 border-b border-gray-200 pb-20">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold mb-4">Get in Touch</h2>
            <p class="text-gray-500">Have a question about the system? Send us a message.</p>
        </div>
        
        <form action="submit_contact.php" method="POST" class="space-y-6 bg-white border border-gray-200 p-8 md:p-10 rounded-2xl shadow-lg">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">First name</label>
                    <input type="text" name="first_name" placeholder="Aljon" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Last name</label>
                    <input type="text" name="last_name" placeholder="Reyes" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email address</label>
                <input type="email" name="email" placeholder="ae202403715@wmsu.edu.ph" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Your message</label>
                <textarea name="message" rows="5" placeholder="Enter your question or message" class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 focus:outline-none focus:border-black focus:ring-1 focus:ring-black transition focus:bg-white resize-none"></textarea>
            </div>
            <button type="submit" class="w-full bg-black text-white px-6 py-4 rounded-lg font-bold hover:bg-gray-800 transition shadow-md hover:shadow-lg transform hover:-translate-y-0.5">Send Message</button>
        </form>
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

</body>
</html>