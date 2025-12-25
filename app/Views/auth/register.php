<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | CI4 Auth</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#E6E6E6] flex items-center justify-center min-h-screen font-sans">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-10">
        <h2 class="text-3xl font-extrabold text-center text-[#0A2340] mb-6">Create Your Account</h2>

        <!-- Flash Message -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-[#FBC89E] text-[#0A2340] p-3 rounded mb-4 text-center">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/register-save" enctype="multipart/form-data" class="space-y-6">
            

            <!-- Name -->
            <div>
                <label class="block text-[#0A2340] mb-1 font-semibold">Name</label>
                <input type="text" name="name" placeholder="Your Name" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#E89460]">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-[#0A2340] mb-1 font-semibold">Email</label>
                <input type="email" name="email" placeholder="you@example.com" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#E89460]">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-[#0A2340] mb-1 font-semibold">Password</label>
                <input type="password" name="password" placeholder="Your Password" required
                       class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#E89460]">
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full bg-[#E89460] text-white font-bold py-3 rounded-2xl hover:bg-[#F7B78E] hover:text-[#0A2340] shadow-lg transform hover:scale-105 transition duration-300">
                Register
            </button>
        </form>

        <p class="text-center text-[#0A2340] mt-6">
            Already have an account? 
            <a href="/login" class="text-[#E89460] font-semibold hover:underline">Login</a>
        </p>
    </div>

</body>
</html>
