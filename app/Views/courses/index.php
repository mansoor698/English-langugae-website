<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- ================= HERO SECTION ================= -->
<section class="relative bg-gradient-to-r from-[#0A2340] to-[#123a63] py-32">

    <div class="max-w-5xl mx-auto text-center px-6 relative z-10">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-6 leading-tight drop-shadow-lg">
            Master English with Our Expert Courses
        </h1>
        <p class="text-lg md:text-xl text-blue-100 mb-8 max-w-3xl mx-auto drop-shadow-sm">
            Start your journey from beginner to advanced level with engaging lessons, practical exercises, and real-life applications.
        </p>

        <a href="#courses" class="inline-block px-8 py-4 bg-[#E89460] text-[#0A2340] font-bold rounded-full shadow-lg hover:bg-[#F7B78E] transition transform hover:-translate-y-1">
            Browse Courses
        </a>
    </div>

    <!-- Optional subtle hero background shape -->
    <div class="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/4 w-[120%] h-full bg-gradient-to-tr from-[#123a63]/40 to-[#0A2340]/30 rounded-full blur-3xl pointer-events-none"></div>

</section>

<!-- ================= COURSES SECTION ================= -->
<section id="courses" class="bg-gray-50 py-24">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-3xl font-bold text-[#0A2340] mb-12 text-center">
            Our Courses
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">

            <?php if(!empty($courses) && is_array($courses)): ?>
                <?php foreach($courses as $course): ?>

                    <!-- ===== COURSE CARD ===== -->
                    <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-transform transform hover:-translate-y-2 flex flex-col overflow-hidden group">

                        <!-- IMAGE -->
                        <div class="relative h-44 w-full">
                            <img 
                                src="<?= base_url('uploads/courses/' . ($course['image'] ?? 'placeholder.png')) ?>" 
                                alt="<?= esc($course['title']) ?>" 
                                class="w-full h-full object-cover rounded-t-3xl"
                                loading="lazy"
                            >

                            <!-- Level Badge -->
                            <span class="absolute top-3 left-3 bg-black/50 text-white font-bold text-sm px-3 py-1 rounded-full">
                                <?= esc($course['level']) ?>
                            </span>
                        </div>

                        <!-- Card Content -->
                        <div class="p-6 flex flex-col flex-1">

                            <h3 class="text-xl font-semibold text-[#0A2340] mb-3 group-hover:text-[#E89460] transition">
                                <?= esc($course['title']) ?>
                            </h3>

                            <p class="text-gray-600 text-sm mb-5 line-clamp-3">
                                <?= esc($course['description']) ?>
                            </p>

                            <!-- Meta -->
                            <div class="flex justify-between mb-5">
                                <span class="bg-orange-100 text-orange-700 text-xs px-3 py-1 rounded-full">
                                    ⏳ <?= esc($course['duration']) ?>
                                </span>
                                <span class="bg-blue-100 text-blue-700 text-xs px-3 py-1 rounded-full">
                                    💲 <?= esc($course['fee']) ?>
                                </span>
                            </div>

                            <!-- Buttons -->
                            <div class="mt-auto space-y-2">

                                <a href="<?= base_url('enroll/'.$course['id']) ?>"
                                   class="block text-center bg-[#E89460] text-[#0A2340] py-2.5 rounded-xl font-semibold hover:bg-[#F7B78E] transition transform hover:-translate-y-0.5 shadow-md">
                                    Enroll Now
                                </a>

                                <a href="<?= base_url('courses/show/'.$course['id']) ?>"
                                   class="block text-center border border-[#0A2340] text-[#0A2340] py-2.5 rounded-xl font-semibold hover:bg-[#0A2340] hover:text-white transition transform hover:-translate-y-0.5">
                                    View Details
                                </a>

                            </div>
                        </div>

                    </div>

                <?php endforeach; ?>
            <?php else: ?>

                <!-- EMPTY STATE -->
                <div class="col-span-full text-center py-20">
                    <p class="text-gray-500 text-lg">
                        No courses available right now.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </div>
</section>

<?= $this->endSection() ?>
