<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title><?= esc($title ?? 'Gallery') ?></title>
<link rel="stylesheet" href="/assets/css/gallery.css">
</head>
<body>
  <?= $this->renderSection('content') ?>
  <?= $this->renderSection('scripts') ?>
</body>
</html>
