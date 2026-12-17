<?php
/** @var array<string, mixed> $b */
?>
<a href="<?= site_url('buku/' . $b['id']) ?>" class="block overflow-hidden rounded-xl border border-zinc-200">
  <img src="<?= base_url('covers/' . $b['cover']) ?>" alt="<?= esc($b['judul'], 'attr') ?>" class="h-44 w-full bg-zinc-100 object-cover">
  <div class="p-4">
    <h3 class="font-semibold"><?= esc($b['judul']) ?></h3>
    <p class="mt-1 text-sm text-zinc-500"><?= esc($b['penulis']) ?></p>
    <div class="mt-1 flex justify-between text-xs">
      <span class="text-zinc-500"><?= esc($b['kategori']) ?></span>
      <span class="<?= $b['stok'] > 0 ? 'text-green-700' : 'text-red-700' ?>"><?= $b['stok'] > 0 ? 'Tersedia ' . $b['stok'] : 'Habis' ?></span>
    </div>
  </div>
</a>
