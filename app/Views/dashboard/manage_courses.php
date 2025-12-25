<?= $this->include('partials/navbar') ?>

<div class="max-w-7xl mx-auto py-10 px-4">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">Manage Courses</h1>
        <a href="<?= base_url('dashboard/admin/courses/create') ?>" 
           class="px-6 py-2 bg-[#0A2340] text-white rounded hover:bg-[#E89460] transition">
           Add New Course
        </a>
    </div>

    <table class="w-full table-auto border border-gray-300 rounded-lg overflow-hidden shadow">
        <thead class="bg-[#0A2340] text-white">
            <tr>
                <th class="px-4 py-2">#</th>
                <th class="px-4 py-2">Title</th>
                <th class="px-4 py-2">Category</th>
                <th class="px-4 py-2">Level</th>
                <th class="px-4 py-2">Duration</th>
                <th class="px-4 py-2">Fee</th>
                <th class="px-4 py-2">Start Date</th>
                <th class="px-4 py-2">End Date</th>
                
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white">
            <?php foreach($courses as $course): ?>
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-2"><?= $course['id'] ?></td>
                <td class="px-4 py-2"><?= esc($course['title']) ?></td>
                <td class="px-4 py-2"><?= esc($course['category']) ?></td>
                <td class="px-4 py-2"><?= esc($course['level']) ?></td>
                <td class="px-4 py-2"><?= esc($course['duration']) ?></td>
                <td class="px-4 py-2">$<?= esc($course['fee']) ?></td>
                <td class="px-4 py-2"><?= esc($course['start_date']) ?></td>
                <td class="px-4 py-2"><?= esc($course['end_date']) ?></td>
                
                <td class="px-4 py-2 flex gap-2">
                    <a href="<?= base_url("dashboard/admin/courses/edit/{$course['id']}") ?>" 
                       class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">Edit</a>
                    <a href="<?= base_url("dashboard/admin/courses/delete/{$course['id']}") ?>" 
                       onclick="return confirm('Are you sure to delete this course?')"
                       class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->include('partials/footer') ?>
