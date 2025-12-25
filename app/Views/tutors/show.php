<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="max-w-4xl mx-auto py-24 px-6">
    <div class="bg-white rounded-3xl shadow-2xl p-8 md:p-12 text-center">
        <img src="<?= esc($tutor['image_url']) ?>" alt="<?= esc($tutor['name']) ?>" class="w-48 h-48 mx-auto rounded-full mb-6 object-cover">
        <h1 class="text-3xl font-bold text-[#0A2340] mb-2"><?= esc($tutor['name']) ?></h1>
        <span class="text-gray-500 mb-4 block"><?= esc($tutor['specialty']) ?></span>
        <p class="text-gray-700"><?= esc($tutor['bio']) ?></p>
        <a href="<?= base_url('tutors') ?>" class="mt-6 inline-block bg-[#E89460] text-[#0A2340] px-6 py-3 rounded-xl font-bold hover:bg-[#F7B78E] transition">
            Back to Tutors
        </a>
    </div>
</section>

<?= $this->endSection() ?>
