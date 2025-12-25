<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section id="hero" class="relative h-[500px] overflow-hidden rounded-xl">
    <div class="absolute inset-0">
        <img class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
             src="https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1200&q=80" alt="Speaking Practice">
        <img class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
             src="https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=1200&q=80" alt="Reading English books">
        <img class="hero-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000"
             src="https://images.unsplash.com/photo-1573497491208-6b1acb260507?auto=format&fit=crop&w=1200&q=80" alt="IELTS Study">
        <div class="absolute inset-0 bg-black/50"></div>
    </div>
    <div class="relative z-10 max-w-3xl mx-auto top-1/2 transform -translate-y-1/2 text-center px-4">
        <h1 class="text-5xl md:text-6xl font-extrabold text-white mb-4 drop-shadow-xl">
            Learn English Online Anywhere
        </h1>
        <p class="text-lg md:text-xl text-white mb-6 drop-shadow-md font-semibold">
            Join our professional courses and improve your English skills from home.
        </p>
        <a href="#courses" class="px-8 py-3 bg-[#0A2340]/80 text-[#E89460] rounded-lg font-bold hover:bg-[#0A2340]/90 transition">
            Get Started
        </a>
    </div>
</section>

<script>
const slides = document.querySelectorAll('.hero-slide');
let current = 0;
function showNextSlide() {
    slides.forEach(slide => slide.style.opacity = '0');
    slides[current].style.opacity = '1';
    current = (current + 1) % slides.length;
}
showNextSlide();
setInterval(showNextSlide, 3000);
</script>

<!-- Courses Section -->
<section id="courses" class="max-w-6xl mx-auto py-24 px-4">
    <h2 class="text-4xl md:text-5xl font-extrabold text-[#0A2340] mb-16 text-center">
        Explore Our English Courses
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
        <?php if(!empty($courses) && is_array($courses)): ?>
            <?php
            // Optional images array if no image in DB
            $fallbackImages = [
                'https://images.unsplash.com/photo-1529070538774-1843cb3265df',
                'https://images.unsplash.com/photo-1503676260728-1c00da094a0b',
                'https://images.unsplash.com/photo-1513258496099-48168024aec0',
                'https://images.unsplash.com/photo-1522202176988-66273c2fd55f',
                'https://images.unsplash.com/photo-1509062522246-3755977927d7',
            ];
            ?>
            <?php foreach($courses as $index => $course): ?>
                <?php
                    $imageUrl = $course['image_url'] ?? $fallbackImages[$index % count($fallbackImages)];
                ?>
                <div class="relative rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 aspect-[4/5]">
                    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('<?= esc($imageUrl) ?>');"></div>
                    <div class="absolute inset-0 bg-black/40"></div>
                    <div class="relative z-10 p-6 flex flex-col justify-between h-full text-center text-white">
                        <div>
                            <h3 class="text-xl md:text-2xl font-bold mb-2"><?= esc($course['title']) ?></h3>
                            <p class="text-sm md:text-base mb-2 line-clamp-3"><?= esc($course['description']) ?></p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <span class="inline-block px-4 py-1 bg-[#E89460] rounded-full font-semibold text-sm"><?= esc($course['duration']) ?></span>
                            <a href="<?= base_url("enroll/{$course['slug']}") ?>" 
                               class="px-4 py-2 bg-[#E89460] text-[#0A2340] rounded-full font-semibold hover:bg-[#F7B78E] transition">
                                Enroll Now
                            </a>
                            <a href="<?= base_url("courses/show/{$course['id']}") ?>" 
                               class="text-sm underline hover:text-[#F7B78E] transition">
                                Read More
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-gray-500 col-span-4">No courses available right now.</p>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
