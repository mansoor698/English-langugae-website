<?= $this->include('partials/navbar') ?>

<div class="max-w-3xl mx-auto py-10 px-4">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Add New Course</h1>

    <form action="<?= base_url('dashboard/admin/courses/store') ?>" method="POST" class="bg-gradient-to-r from-blue-50 via-white to-orange-50 p-8 rounded-xl shadow-lg space-y-6">
        <div>
            <label class="block mb-2 font-semibold text-gray-700">Title</label>
            <input type="text" name="title" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" required>
        </div>
        <div>
            <label class="block mb-2 font-semibold text-gray-700">Description</label>
            <textarea name="description" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent" required></textarea>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Category</label>
                <input type="text" name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
            </div>
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Level</label>
                <input type="text" name="level" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400 focus:border-transparent">
            </div>
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Duration</label>
                <input type="text" name="duration" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent" placeholder="e.g., 6 weeks">
            </div>
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Fee</label>
                <input type="number" name="fee" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-yellow-400 focus:border-transparent" placeholder="USD">
            </div>
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Start Date</label>
                <input type="date" name="start_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent">
            </div>
            <div>
                <label class="block mb-2 font-semibold text-gray-700">End Date</label>
                <input type="date" name="end_date" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400 focus:border-transparent bg-orange-50">
            </div>
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Mode</label>
                <select name="mode" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:border-transparent bg-white">
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                </select>
            </div>
        </div>
        <button type="submit" class="w-full md:w-auto px-6 py-2 bg-[#0A2340] text-white font-semibold rounded-lg hover:bg-[#E89460] transition-colors duration-300">Add Course</button>
    </form>
</div>

<?= $this->include('partials/footer') ?>
