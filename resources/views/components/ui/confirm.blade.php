{{-- Dialog konfirmasi global. Pakai: <form data-confirm="Pesan konfirmasi"> --}}
<dialog id="confirm-dialog" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-default p-0 text-muted shadow-xl backdrop:bg-black/40">
  <div class="p-6">
    <h2 class="mb-2 text-xl font-semibold text-muted">Konfirmasi</h2>
    <p class="mb-6 text-base text-subtle" data-confirm-message></p>
    <div class="flex justify-end gap-3">
      <button type="button" class="btn btn-subtle-neutral" data-confirm-cancel>Batal</button>
      <button type="button" class="btn btn-subtle-danger" data-confirm-yes>Ya, hapus</button>
    </div>
  </div>
</dialog>

<script>
  (() => {
    const confirmDialog = document.getElementById('confirm-dialog');

    // Form dengan atribut data-confirm menampilkan dialog dulu sebelum dikirim
    document.addEventListener('submit', (event) => {
      const form = event.target;
      if (!(form instanceof HTMLFormElement) || !form.dataset.confirm || form.dataset.confirmed) return;

      event.preventDefault();
      confirmDialog.querySelector('[data-confirm-message]').textContent = form.dataset.confirm;
      confirmDialog.querySelector('[data-confirm-yes]').textContent = form.dataset.confirmYes || 'Ya, hapus';
      confirmDialog.querySelector('[data-confirm-yes]').onclick = () => {
        confirmDialog.close();
        form.dataset.confirmed = '1';
        form.requestSubmit();
      };
      confirmDialog.querySelector('[data-confirm-cancel]').onclick = () => confirmDialog.close();
      confirmDialog.showModal();
    });

    document.addEventListener('click', (event) => {
      // Tombol dengan data-edit-dialog membuka dialog ubah nama (kategori / satuan)
      const trigger = event.target.closest('[data-edit-dialog]');
      if (trigger) {
        const dialog = document.querySelector(trigger.dataset.editDialog);
        const form = dialog.querySelector('form');
        form.action = trigger.dataset.action;
        form.elements['name'].value = trigger.dataset.name;
        dialog.showModal();
        form.elements['name'].focus();
        return;
      }

      // Tombol penutup dialog, atau klik di area gelap di luar dialog
      const closer = event.target.closest('[data-close-dialog]');
      if (closer) {
        closer.closest('dialog').close();
        return;
      }
      if (event.target instanceof HTMLDialogElement) {
        event.target.close();
      }
    });
  })();
</script>
