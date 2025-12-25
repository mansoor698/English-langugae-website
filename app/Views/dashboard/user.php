<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- PAGE BACKGROUND -->
<div class="bg-gray-100 min-h-screen">

<div class="max-w-7xl mx-auto py-12 px-4 flex gap-8">

    <!-- ================= SIDEBAR ================= -->
    <aside class="w-64 bg-gradient-to-b from-[#0A2340] to-[#123a63] text-white rounded-2xl p-6 shadow-lg hidden md:block">

        <h2 class="text-xl font-bold mb-8 tracking-wide">
            User Panel
        </h2>

        <nav class="space-y-3 text-sm">

            <a href="<?= base_url('dashboard') ?>"
               class="block px-4 py-2 rounded-lg bg-white/15 font-medium">
                Dashboard
            </a>

            <a href="<?= base_url('courses') ?>"
               class="block px-4 py-2 rounded-lg hover:bg-white/10 transition">
                Browse Courses
            </a>

            <a href="<?= base_url('profile') ?>"
               class="block px-4 py-2 rounded-lg hover:bg-white/10 transition">
                Profile Settings
            </a>

            <a href="<?= base_url('logout') ?>"
               class="block px-4 py-2 rounded-lg text-red-300 hover:bg-red-500/10 transition">
                Logout
            </a>

        </nav>
    </aside>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1">

        <!-- Header -->
        <div class="mb-10 bg-white rounded-2xl p-6 shadow-sm border border-gray-200">
            <h1 class="text-3xl font-bold text-[#0A2340]">
                Welcome, <?= esc(session()->get('name')) ?>
            </h1>
            <p class="text-gray-600 mt-1">
                Your learning dashboard overview
            </p>
        </div>

        <!-- ================= STATS CARDS ================= -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">

            <?php if (!empty($totalEnrolled)): ?>
                <div class="bg-gradient-to-r from-blue-500 to-blue-400 text-white rounded-2xl p-6 shadow">
                    <p class="text-sm opacity-90">Enrolled Courses</p>
                    <p class="text-4xl font-bold mt-2">
                        <?= $totalEnrolled ?>
                    </p>
                </div>
            <?php endif; ?>

            <?php if (!empty($completedCourses)): ?>
                <div class="bg-gradient-to-r from-green-500 to-green-400 text-white rounded-2xl p-6 shadow">
                    <p class="text-sm opacity-90">Completed Courses</p>
                    <p class="text-4xl font-bold mt-2">
                        <?= $completedCourses ?>
                    </p>
                </div>
            <?php endif; ?>

            <?php if (!empty($pendingCourses)): ?>
                <div class="bg-gradient-to-r from-orange-500 to-orange-400 text-white rounded-2xl p-6 shadow">
                    <p class="text-sm opacity-90">Pending Courses</p>
                    <p class="text-4xl font-bold mt-2">
                        <?= $pendingCourses ?>
                    </p>
                </div>
            <?php endif; ?>

        </div>

        <!-- ================= ENROLLED COURSES ================= -->
        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm">

            <div class="p-6 border-b">
                <h2 class="text-xl font-semibold text-[#0A2340]">
                    Your Enrolled Courses
                </h2>
            </div>

            <?php if (!empty($enrolledCourses)): ?>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-100 text-gray-700">
                            <tr>
                                <th class="px-6 py-3 text-left">Course</th>
                                <th class="px-6 py-3 text-left">Level</th>
                                <th class="px-6 py-3 text-left">Duration</th>
                                <th class="px-6 py-3 text-left">Fee</th>
                                <th class="px-6 py-3 text-left">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y">
                            <?php foreach ($enrolledCourses as $course): ?>
                                <tr class="hover:bg-gray-50">

                                    <td class="px-6 py-4 font-medium text-[#0A2340]">
                                        <?= esc($course['title']) ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?= esc($course['level']) ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?= esc($course['duration']) ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <?= esc($course['fee']) ?>
                                    </td>

                                    <td class="px-6 py-4">
                                        <a href="<?= base_url('courses/' . esc($course['slug'])) ?>"
                                           class="px-4 py-2 bg-[#0A2340] text-white rounded-lg text-xs hover:bg-[#123a63] transition">
                                            View
                                        </a>
                                    </td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php else: ?>

                <div class="p-10 text-center">
                    <p class="text-gray-600 mb-6">
                        You are not enrolled in any courses yet.
                    </p>
                    <a href="<?= base_url('courses') ?>"
                       class="px-6 py-3 bg-[#E89460] text-[#0A2340] rounded-lg font-semibold hover:bg-[#F7B78E] transition">
                        Browse Courses
                    </a>
                </div>

            <?php endif; ?>

        </div>

    </main>

</div>
</div>

<?= $this->endSection() ?>
