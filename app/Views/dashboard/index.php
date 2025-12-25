<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="max-w-7xl mx-auto py-20 px-4">
    <h1 class="text-4xl font-extrabold text-[#0A2340] mb-10 text-center">Admin Dashboard</h1>

    <div class="flex justify-between items-center mb-8">
        <div class="bg-[#E89460] text-white rounded-2xl p-6 shadow-lg text-center w-full mr-4">
            <h2 class="text-2xl font-bold"><?= $totalCourses ?></h2>
            <p>Total Courses</p>
        </div>
        <a href="/dashboard/courses/create" class="px-6 py-3 bg-[#0A2340] text-white rounded-xl font-bold hover:bg-[#E89460] transition shadow-lg">
            Create New Course
        </a>
    </div>

    <?php if(!empty($courses)): ?>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow-xl rounded-lg overflow-hidden">
                <thead class="bg-[#0A2340] text-white">
                    <tr>
                        <th class="py-3 px-6 text-left">Title</th>
                        <th class="py-3 px-6 text-left">Duration</th>
                        <th class="py-3 px-6 text-left">Fee</th>
                        <th class="py-3 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($courses as $course): ?>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="py-3 px-6 font-medium"><?= esc($course['title']) ?></td>
                            <td class="py-3 px-6"><?= esc($course['duration']) ?></td>
                            <td class="py-3 px-6">$<?= esc($course['fee']) ?></td>
                            <td class="py-3 px-6 text-center flex justify-center gap-2">
                                <a href="/courses/<?= esc($course['slug']) ?>" class="px-4 py-2 bg-blue-500 text-white rounded-xl hover:bg-blue-600 transition">View</a>
                                <a href="/dashboard/courses/edit/<?= esc($course['id']) ?>" class="px-4 py-2 bg-yellow-500 text-white rounded-xl hover:bg-yellow-600 transition">Edit</a>
                                <form action="/dashboard/courses/delete/<?= esc($course['id']) ?>" method="post" onsubmit="return confirm('Are you sure?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded-xl hover:bg-red-600 transition">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-gray-600 text-center">No courses added yet.</p>
    <?php endif; ?>
</section>

<?= $this->endSection() ?>
