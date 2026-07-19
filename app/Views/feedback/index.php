<?= $this->include('partials/head'); ?>

<?= $this->include('partials/side_nav'); ?>

<h1>Daftar Feedback</h1>

<a href="/feedback/create" class="btn btn-primary mb-3">
    Tambah Feedback
</a>

<table class="table table-bordered">

    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Pesan</th>
        </tr>
    </thead>

    <tbody>

    <?php $no = 1; ?>

    <?php foreach($feedback as $f): ?>

    <tr>

        <td><?= $no++; ?></td>
        <td><?= $f['nama']; ?></td>
        <td><?= $f['email']; ?></td>
        <td><?= $f['pesan']; ?></td>

    </tr>

    <?php endforeach; ?>

    </tbody>

</table>

<?= $this->include('partials/footer'); ?>