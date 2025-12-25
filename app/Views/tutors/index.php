<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="relative h-[450px] overflow-hidden rounded-xl bg-cover bg-center"
         style="background-image: url('https://images.unsplash.com/photo-1554774853-0e25b2c9cf9f?auto=format&fit=crop&w=1200&q=80');">
    <div class="absolute inset-0 bg-black/50"></div>
    <div class="relative z-10 max-w-3xl mx-auto top-1/2 transform -translate-y-1/2 text-center px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 drop-shadow-lg">
            Meet Our Expert Tutors
        </h1>
        <p class="text-lg md:text-xl text-gray-200 drop-shadow-md">
            Learn from highly qualified English tutors with years of experience.
        </p>
    </div>
</section>

<!-- Tutors Section -->
<section class="max-w-7xl mx-auto py-24 px-4">
    <h2 class="text-4xl md:text-5xl font-extrabold text-[#0A2340] mb-16 text-center">
        Our Tutors
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">

        <?php 
        // Define some sample images if tutor doesn't have one
        $defaultImages = [
            'https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1595152772835-219674b2a8a7?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1552058544-f2b08422138a?auto=format&fit=crop&w=600&q=80',
            'https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=600&q=80',
        ];
        ?>

        <?php if(!empty($tutors) && is_array($tutors)): ?>
            <?php foreach($tutors as $index => $tutor): ?>
                <div class="relative rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition transform hover:-translate-y-2 bg-white flex flex-col">

                    <!-- Tutor Image -->
                    <?php $image = $tutor['image_url'] ?? $defaultImages[$index % count($defaultImages)]; ?>
                    <div class="h-56 bg-cover bg-center" style="background-image: url('<?= esc($image) ?>');"></div>

                    <!-- Tutor Info -->
                    <div class="p-6 flex flex-col flex-1 text-center">
                        <h3 class="text-xl font-bold text-[#0A2340] mb-2"><?= esc($tutor['name']) ?></h3>
                        <span class="text-sm text-gray-500 mb-3"><?= esc($tutor['specialty']) ?></span>
                        <p class="text-gray-600 text-sm mb-4 line-clamp-3"><?= esc($tutor['bio']) ?></p>

                        <a href="<?= base_url("tutors/show/{$tutor['id']}") ?>"
                           class="mt-auto inline-block bg-[#E89460] text-[#0A2340] px-4 py-2 rounded-xl font-semibold hover:bg-[#F7B78E] transition shadow-md">
                            View Profile
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="text-center text-gray-500 col-span-4 text-lg">
                No tutors available right now.
            </p>
        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
