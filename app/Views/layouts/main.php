<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= session('user_id') && session('role') === 'admin' ? 'Panel Admin | Perpustakaan' : 'Perpustakaan Digital' ?></title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen bg-white text-zinc-900">
  <?php if (session('user_id') && session('role') === 'admin'): ?>
    <div class="flex min-h-screen flex-col md:flex-row">
      <?= $this->include('partials/admin-sidebar') ?>
      <main class="min-w-0 flex-1"><?= $this->renderSection('content') ?></main>
    </div>
    <dialog id="admin-confirm-dialog" class="m-auto w-[min(100%-2rem,30rem)] rounded-xl border border-zinc-200 p-0 text-zinc-900 shadow-xl backdrop:bg-zinc-950/50">
      <div class="p-6">
        <h2 id="admin-confirm-title" class="text-base font-semibold">Konfirmasi</h2>
        <p id="admin-confirm-message" class="mt-2 text-sm leading-6 text-zinc-600"></p>
        <div class="mt-6 flex justify-end gap-2">
          <button id="admin-confirm-cancel" type="button" class="rounded-md border border-zinc-300 px-4 py-2 text-sm">Batal</button>
          <button id="admin-confirm-ok" type="button" class="rounded-md bg-zinc-900 px-4 py-2 text-sm font-medium text-white">Mengerti</button>
        </div>
      </div>
    </dialog>
    <script>
      (() => {
        const dialog = document.getElementById('admin-confirm-dialog');
        const title = document.getElementById('admin-confirm-title');
        const message = document.getElementById('admin-confirm-message');
        const cancel = document.getElementById('admin-confirm-cancel');
        const confirm = document.getElementById('admin-confirm-ok');
        let pendingForm = null;
        let blocked = false;

        document.addEventListener('submit', (event) => {
          const form = event.target;
          if (!(form instanceof HTMLFormElement) || !form.dataset.confirmMessage || form.dataset.confirmed === 'true') {
            return;
          }

          event.preventDefault();
          pendingForm = form;
          blocked = form.dataset.confirmBlocked === 'true';
          title.textContent = form.dataset.confirmTitle || 'Konfirmasi';
          message.textContent = form.dataset.confirmMessage;
          const destructive = form.dataset.confirmDanger === 'true' && !blocked;
          cancel.classList.toggle('hidden', blocked);
          confirm.textContent = blocked ? 'Mengerti' : (form.dataset.confirmLabel || (destructive ? 'Hapus' : 'Konfirmasi'));
          confirm.classList.toggle('bg-red-600', destructive);
          confirm.classList.toggle('bg-zinc-900', !destructive);
          confirm.classList.toggle('text-white', true);
          dialog.showModal();
        });

        cancel.addEventListener('click', () => dialog.close());
        confirm.addEventListener('click', () => {
          if (!blocked && pendingForm) {
            pendingForm.dataset.confirmed = 'true';
            pendingForm.requestSubmit();
          }
          pendingForm = null;
          dialog.close();
        });
        dialog.addEventListener('close', () => {
          pendingForm = null;
        });
      })();
    </script>
  <?php else: ?>
    <div class="flex min-h-screen flex-col">
      <?= $this->include('partials/navbar') ?>
      <main class="flex-1"><?= $this->renderSection('content') ?></main>
      <?= $this->include('partials/footer') ?>
    </div>
  <?php endif ?>
</body>
</html>
