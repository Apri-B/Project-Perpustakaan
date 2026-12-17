<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Perpustakaan Digital</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="flex min-h-screen flex-col bg-white text-zinc-900">
  <?= $this->include('partials/navbar') ?>
  <main class="flex-1"><?= $this->renderSection('content') ?></main>
  <?= $this->include('partials/footer') ?>
</body>
</html>
