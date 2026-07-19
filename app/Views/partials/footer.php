</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(session()->getFlashdata('success')) : ?>

<script>

Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= session()->getFlashdata('success'); ?>',
    confirmButtonText: 'OK'
});

</script>

<?php endif; ?>

<script>
document.querySelectorAll('.tombol-hapus').forEach(function(button) {

    button.addEventListener('click', function(e) {

        e.preventDefault();

        const href = this.getAttribute('href');

        Swal.fire({
            title: 'Yakin?',
            text: 'Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {

            if (result.isConfirmed) {
                window.location.href = href;
            }

        });

    });

});
</script>

</body>
</html>