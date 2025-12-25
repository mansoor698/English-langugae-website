<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="max-w-2xl mx-auto py-24 px-6">

    <!-- Enrollment Card -->
    <div class="bg-white shadow-2xl rounded-3xl p-10 border border-gray-200">

        <!-- Title -->
        <h1 class="text-3xl md:text-4xl font-extrabold text-[#0A2340] mb-3 text-center">
            Enroll in
        </h1>

        <p class="text-center text-lg text-[#E89460] font-semibold mb-8">
            <?= esc($course['title']) ?>
        </p>

        <!-- Flash Messages -->
        <?php if(session()->getFlashdata('success')): ?>
            <div class="bg-green-100 text-green-800 p-4 rounded-xl mb-6 text-center font-semibold">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-100 text-red-800 p-4 rounded-xl mb-6 text-center font-semibold">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <!-- Enrollment Form -->
        <form action="<?= base_url('enroll/submit') ?>" method="post" class="space-y-6">
            <?= csrf_field() ?>
            <input type="hidden" name="course_id" value="<?= esc($course['id']) ?>">

            <!-- Full Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                <input type="text" name="student_name" required placeholder="Enter your full name"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#E89460] focus:outline-none transition">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                <input type="email" name="student_email" required placeholder="Enter your email address"
                       class="w-full px-4 py-3 rounded-xl border border-gray-300 focus:ring-2 focus:ring-[#E89460] focus:outline-none transition">
            </div>

            <!-- Rules & Agreement -->
            <div class="bg-gray-50 p-4 rounded-xl border border-gray-200">
                <h3 class="font-semibold text-[#0A2340] mb-2">Rules & Regulations</h3>
                <ul class="list-disc list-inside text-gray-600 text-sm mb-3">
                    <li>Attendance is mandatory for all online sessions.</li>
                    <li>Complete the assignments and practice exercises regularly.</li>
                    <li>Respect tutors and fellow students during classes.</li>
                    <li>Abide by the course duration and deadlines.</li>
                </ul>
                <label class="inline-flex items-center">
                    <input type="checkbox" name="agree_rules" required class="form-checkbox h-5 w-5 text-[#E89460]">
                    <span class="ml-2 text-gray-700 text-sm">I agree to the rules and regulations</span>
                </label>
            </div>

            <!-- Payment Section -->
            <div class="text-center">
                <button type="submit"
                        class="w-full bg-[#0A2340] text-[#E89460] py-4 rounded-xl font-bold text-lg hover:bg-[#162B40] transition transform hover:scale-[1.02] shadow-lg">
                    Pay & Enroll ($<?= esc($course['fee']) ?>)
                </button>
            </div>
        </form>

        <!-- Back Link -->
        <div class="text-center mt-6">
            <a href="<?= base_url('courses') ?>"
               class="text-sm font-semibold text-[#0A2340] hover:text-[#E89460] transition">
                ← Back to Courses
            </a>
        </div>

    </div>

</section>

<?= $this->endSection() ?>
