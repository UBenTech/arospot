<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Wi-Fi Billing' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .bg-primary { background-color: #2563eb; }
        .text-primary { color: #2563eb; }
        .ring-primary { ring-color: #2563eb; }
        /* Add more blue theme helpers as needed */
    </style>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div id="root">
        <?php echo $content; ?>
    </div>

    <script>
        AOS.init({
            duration: 800,
            once: true,
        });
    </script>
</body>
</html>
