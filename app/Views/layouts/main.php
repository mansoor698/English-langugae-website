<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Spoken English Hub</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-100 text-gray-900">

    <!-- NAVBAR -->
    <?= $this->include('partials/navbar') ?>

    <!-- PAGE CONTENT -->
    <main class="min-h-screen">
        <?= $this->renderSection('content') ?>
    </main>

    <!-- FOOTER -->
    <?= $this->include('partials/footer') ?>

</body>
</html>
