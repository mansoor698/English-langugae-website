<?= $this->include('partials/navbar') ?>

<div class="flex min-h-screen bg-slate-100">

    <!-- ===================== -->
    <!-- SIDEBAR -->
    <!-- ===================== -->
    <aside class="w-64 bg-gradient-to-b from-indigo-700 to-indigo-600 text-white shadow-lg hidden md:block">

        <!-- Admin Profile -->
        <div class="p-6 border-b border-indigo-500">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full bg-white text-indigo-700 flex items-center justify-center font-bold text-lg">
                    A
                </div>
                <div>
                    <p class="font-semibold">Admin</p>
                    <p class="text-sm text-indigo-200">Administrator</p>
                </div>
            </div>
        </div>

        <!-- Menu -->
        <nav class="p-4 space-y-2 text-sm">

            <a href="<?= base_url('dashboard/admin') ?>"
               class="block px-4 py-2 rounded-lg bg-white/20 font-medium">
                Dashboard
            </a>

            <a href="<?= base_url('dashboard/admin/manage-courses') ?>"
               class="block px-4 py-2 rounded-lg hover:bg-white/10">
                Manage Courses
            </a>

            <a href="<?= base_url('dashboard/admin/courses/create') ?>"
               class="block px-4 py-2 rounded-lg hover:bg-white/10">
                Add Course
            </a>

            <a href="<?= base_url('logout') ?>"
               class="block px-4 py-2 rounded-lg text-red-200 hover:bg-red-500/20">
                Logout
            </a>

        </nav>
    </aside>

    <!-- ===================== -->
    <!-- MAIN CONTENT -->
    <!-- ===================== -->
    <main class="flex-1 p-8">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-slate-800">
                Admin Dashboard
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                System overview & statistics
            </p>
        </div>

        <!-- ===================== -->
        <!-- STAT CARDS -->
        <!-- ===================== -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

            <!-- Courses -->
            <div class="bg-orange-500 text-white rounded-xl p-6 shadow-md">
                <p class="text-sm opacity-90">Total Courses</p>
                <p class="text-3xl font-bold mt-2">
                    <?= esc($totalCourses) ?>
                </p>
            </div>

            <!-- Users -->
            <div class="bg-blue-600 text-white rounded-xl p-6 shadow-md">
                <p class="text-sm opacity-90">Total Users</p>
                <p class="text-3xl font-bold mt-2">
                    <?= esc($totalUsers) ?>
                </p>
            </div>

            <!-- Enrollments -->
            <div class="bg-green-600 text-white rounded-xl p-6 shadow-md">
                <p class="text-sm opacity-90">Total Enrollments</p>
                <p class="text-3xl font-bold mt-2">
                    <?= esc($totalEnrollments) ?>
                </p>
            </div>

        </div>

        <!-- ===================== -->
        <!-- QUICK ACTIONS -->
        <!-- ===================== -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">

            <a href="<?= base_url('dashboard/admin/manage-courses') ?>"
               class="bg-white border-l-4 border-indigo-600 rounded-xl p-6 shadow hover:shadow-md transition">
                <h3 class="font-semibold text-slate-800">Manage Courses</h3>
                <p class="text-sm text-slate-500 mt-2">
                    Update, delete & manage all courses
                </p>
            </a>

            <a href="<?= base_url('dashboard/admin/courses/create') ?>"
               class="bg-white border-l-4 border-green-600 rounded-xl p-6 shadow hover:shadow-md transition">
                <h3 class="font-semibold text-slate-800">Add New Course</h3>
                <p class="text-sm text-slate-500 mt-2">
                    Create and publish a new course
                </p>
            </a>

        </div>

        <!-- ===================== -->
        <!-- USERS & ENROLLMENTS -->
        <!-- ===================== -->
        <div class="bg-white rounded-xl shadow-md">

            <div class="p-6 border-b bg-indigo-50 rounded-t-xl">
                <h2 class="text-lg font-semibold text-indigo-800">
                    Users & Enrollments
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">

                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-3 text-left font-medium text-slate-600">ID</th>
                            <th class="px-6 py-3 text-left font-medium text-slate-600">Name</th>
                            <th class="px-6 py-3 text-left font-medium text-slate-600">Email</th>
                            <th class="px-6 py-3 text-left font-medium text-slate-600">Courses</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y">

                        <?php foreach ($users as $user): ?>
                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4"><?= esc($user['id']) ?></td>
                            <td class="px-6 py-4 font-medium"><?= esc($user['name']) ?></td>
                            <td class="px-6 py-4"><?= esc($user['email']) ?></td>

                            <td class="px-6 py-4">
                                <?php
                                    $enrolled = $enrollments
                                        ->where('user_id', $user['id'])
                                        ->join('courses', 'courses.id = enrollments.course_id')
                                        ->findAll();
                                ?>

                                <?php if ($enrolled): ?>
                                    <?php foreach ($enrolled as $course): ?>
                                        <span class="inline-block bg-indigo-100 text-indigo-700 px-2 py-1 rounded text-xs mr-1 mb-1">
                                            <?= esc($course['title']) ?>
                                        </span>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">No courses</span>
                                <?php endif; ?>
                            </td>

                        </tr>
                        <?php endforeach; ?>

                    </tbody>
                </table>
            </div>

        </div>

    </main>

</div>

<?= $this->include('partials/footer') ?>
