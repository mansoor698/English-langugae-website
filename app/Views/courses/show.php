<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="max-w-5xl mx-auto py-24 px-6">

    <!-- Card -->
    <div class="bg-white shadow-2xl rounded-3xl border border-gray-200 p-10 md:p-14">

        <!-- Title -->
        <h1 class="text-4xl md:text-5xl font-extrabold text-[#0A2340] mb-6 text-center">
            <?= esc($course['title']) ?>
        </h1>

        <!-- Subtitle -->
        <p class="text-center text-lg text-gray-500 mb-10">
            Advance your English skills with this carefully designed course
        </p>

        <!-- Description -->
        <p class="text-lg md:text-xl text-gray-700 mb-14 leading-relaxed text-center max-w-3xl mx-auto">
            <?= esc($course['description']) ?>
        </p>

        <!-- Course Info -->
        <div class="overflow-x-auto mb-14">
            <table class="w-full table-auto border border-gray-300 rounded-xl overflow-hidden">
                <tbody>
                    <tr class="bg-gray-100">
                        <td class="px-6 py-4 font-semibold text-gray-700">Category</td>
                        <td class="px-6 py-4 text-gray-800"><?= esc($course['category']) ?></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-gray-700">Level</td>
                        <td class="px-6 py-4 text-gray-800"><?= esc($course['level']) ?></td>
                    </tr>
                    <tr class="bg-gray-100">
                        <td class="px-6 py-4 font-semibold text-gray-700">Duration</td>
                        <td class="px-6 py-4 text-gray-800"><?= esc($course['duration']) ?></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-gray-700">Course Fee</td>
                        <td class="px-6 py-4 text-gray-800 font-bold">$<?= esc($course['fee']) ?></td>
                    </tr>
                    <tr class="bg-gray-100">
                        <td class="px-6 py-4 font-semibold text-gray-700">Start Date</td>
                        <td class="px-6 py-4 text-gray-800"><?= esc($course['start_date']) ?></td>
                    </tr>
                    <tr>
                        <td class="px-6 py-4 font-semibold text-gray-700">End Date</td>
                        <td class="px-6 py-4 text-gray-800"><?= esc($course['end_date']) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">

            <!-- Enroll Button -->
            <a href="<?= base_url('enroll/'.$course['id']) ?>"
               class="inline-flex justify-center items-center bg-[#E89460] text-[#0A2340]
                      px-10 py-4 rounded-2xl font-bold text-lg
                      hover:bg-[#F7B78E] hover:scale-[1.03] transition shadow-lg">
                Enroll Now
            </a>

            <!-- Back Button -->
            <a href="<?= base_url('courses') ?>"
               class="inline-flex justify-center items-center bg-gray-100 text-gray-800
                      px-10 py-4 rounded-2xl font-semibold
                      hover:bg-gray-200 transition">
                Back to Courses
            </a>

        </div>

    </div>

</section>

<?= $this->endSection() ?>
