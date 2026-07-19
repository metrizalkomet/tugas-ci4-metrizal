<?= $this->include('partials/head'); ?>

<?= $this->include('partials/side_nav'); ?>

<h1>Daftar Artikel</h1>

<a href="/artikel/create" class="btn btn-primary mb-3">
    Tambah Artikel
</a>

<table class="table table-bordered">

    <thead>

    <tr>
        <th>No</th>
        <th>Judul</th>
        <th>Status</th>
        <th width="180">Aksi</th>
    </tr>

    </thead>

    <tbody>

    <?php $no=1; ?>

    <?php foreach($artikel as $a): ?>

    <tr>

        <td><?= $no++; ?></td>

        <td><?= $a['judul']; ?></td>

        <td><?= $a['status']; ?></td>

        <td>

            <a href="/artikel/edit/<?= $a['id']; ?>" class="btn btn-warning btn-sm">
                Edit
            </a>

            <a href="/artikel/delete/<?= $a['id']; ?>"
   class="btn btn-danger btn-sm tombol-hapus">
    Hapus
</a>

        </td>

    </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<?= $this->include('partials/footer'); ?>