<?= $this->include('partials/navbar') ?>

<div class="max-w-3xl mx-auto py-12 px-6">
    <div class="bg-white shadow-2xl rounded-3xl p-10 border-t-4 border-[#E89460]">
        <h1 class="text-4xl font-extrabold text-[#0A2340] mb-12 text-center">Edit Course</h1>

        <form action="<?= base_url('dashboard/admin/courses/update/' . $course['id']) ?>" method="POST" class="space-y-6">
            <!-- Title -->
            <div>
                <label class="block mb-2 font-semibold text-[#0A2340]">Title</label>
                <input type="text" name="title" value="<?= esc($course['title']) ?>" 
                       class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E89460] focus:border-[#0A2340] bg-[#f9f9f9]" required>
            </div>

            <!-- Description -->
            <div>
                <label class="block mb-2 font-semibold text-[#0A2340]">Description</label>
                <textarea name="description" rows="4"
                          class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E89460] focus:border-[#0A2340] bg-[#f9f9f9]" required><?= esc($course['description']) ?></textarea>
            </div>

            <!-- Fee and Duration -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block mb-2 font-semibold text-[#0A2340]">Fee ($)</label>
                    <input type="number" name="fee" value="<?= esc($course['fee']) ?>" 
                           class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0A2340] focus:border-[#E89460] bg-[#f9f9f9]" required>
                </div>
                <div>
                    <label class="block mb-2 font-semibold text-[#0A2340]">Duration</label>
                    <input type="text" name="duration" value="<?= esc($course['duration']) ?>" 
                           class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#0A2340] focus:border-[#E89460] bg-[#f9f9f9]" required>
                </div>
            </div>

            <!-- Start and End Date -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block mb-2 font-semibold text-[#0A2340]">Start Date</label>
                    <input type="date" name="start_date" value="<?= esc($course['start_date']) ?>" 
                           class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E89460] focus:border-[#0A2340] bg-[#f9f9f9]">
                </div>
                <div>
                    <label class="block mb-2 font-semibold text-[#0A2340]">End Date</label>
                    <input type="date" name="end_date" value="<?= esc($course['end_date']) ?>" 
                           class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E89460] focus:border-[#0A2340] bg-[#f9f9f9]">
                </div>
            </div>

            <!-- Category and Level -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block mb-2 font-semibold text-[#0A2340]">Category</label>
                    <input type="text" name="category" value="<?= esc($course['category']) ?>" 
                           class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E89460] focus:border-[#0A2340] bg-[#f9f9f9]">
                </div>
                <div>
                    <label class="block mb-2 font-semibold text-[#0A2340]">Level</label>
                    <input type="text" name="level" value="<?= esc($course['level']) ?>" 
                           class="w-full px-5 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#E89460] focus:border-[#0A2340] bg-[#f9f9f9]">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="text-center">
                <button type="submit" 
                        class="px-12 py-3 bg-gradient-to-r from-[#0A2340] to-[#E89460] text-white font-bold rounded-2xl hover:from-[#E89460] hover:to-[#0A2340] transition-all duration-300 shadow-lg">
                    Update Course
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->include('partials/footer') ?>
