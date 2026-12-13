<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($title ?? 'PAWPAL') ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;700&family=Figtree:wght@400;500;600&display=swap" rel="stylesheet">
    <?= app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']) ?>
</head>
<body>
    <?= $content ?? '' ?>
    <?= $scripts ?? '' ?>
</body>
</html>
