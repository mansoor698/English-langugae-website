<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | Mansoor English Hub</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body class="bg-[#F2F4F8] flex flex-col items-center justify-center min-h-screen text-center font-sans">

    <!-- Main Card -->
    <div class="max-w-3xl bg-white p-12 rounded-3xl shadow-2xl">

        <h1 class="text-5xl font-extrabold text-[#0A2340] mb-6">
            Welcome to Mansoor English Hub
        </h1>

        <p class="text-[#334155] mb-8 text-lg leading-relaxed">
            Learn English online with professional instructors.  
            Improve your <strong>Speaking, Grammar, Vocabulary</strong> and
            <strong>Communication Skills</strong> from anywhere.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col md:flex-row justify-center gap-6">

            <?php if (!session()->get('logged_in')): ?>

                <a href="/register"
                   class="flex items-center justify-center gap-2 px-10 py-4 bg-[#E89460] text-white font-semibold rounded-2xl shadow-lg hover:bg-[#F7B78E] hover:text-[#0A2340] transform hover:scale-105 transition duration-300">
                    <i class="fas fa-user-plus"></i>
                    Join Now
                </a>

                <a href="/login"
                   class="flex items-center justify-center gap-2 px-10 py-4 bg-[#0A2340] text-white font-semibold rounded-2xl shadow-lg hover:bg-[#1E3A5F] transform hover:scale-105 transition duration-300">
                    <i class="fas fa-sign-in-alt"></i>
                    Student Login
                </a>

            <?php else: ?>

                <a href="/dashboard"
                   class="flex items-center justify-center gap-2 px-10 py-4 bg-[#0A2340] text-white font-semibold rounded-2xl shadow-lg hover:bg-[#E89460] hover:text-[#0A2340] transform hover:scale-105 transition duration-300">
                    <i class="fas fa-tachometer-alt"></i>
                    Go to Dashboard
                </a>

            <?php endif; ?>

        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-sm text-[#475569]">
        &copy; <?= date('Y') ?> Mansoor English Hub. All rights reserved.
    </footer>

</body>
</html>
