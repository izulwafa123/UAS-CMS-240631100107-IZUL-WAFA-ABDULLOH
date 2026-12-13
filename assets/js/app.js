// Isi modal konfirmasi hapus dengan data barang yang dipilih.
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('modalHapus');
    if (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            var tombol = event.relatedTarget;
            document.getElementById('namaHapus').textContent = tombol.getAttribute('data-nama');
            document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-url'));
        });
    }

    // Pesan sukses hilang sendiri setelah beberapa detik.
    var flash = document.querySelector('.alert-success.flash');
    if (flash && window.bootstrap) {
        setTimeout(function () {
            bootstrap.Alert.getOrCreateInstance(flash).close();
        }, 5000);
    }
});
