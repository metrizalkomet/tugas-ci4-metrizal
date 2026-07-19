<?= $this->include('partials/head'); ?>
<?= $this->include('partials/side_nav'); ?>
<h1>Tambah Feedback</h1>

<hr>

<form action="/feedback/save" method="post">

  <p>
    Nama
    <br>
    <input type="text" name="nama" value="<?= old('nama') ?>">

    <br>
    <font color="red">
        <?= session('errors.nama') ?>
    </font>
</p>

 <p>
    Email
    <br>
    <input type="email" name="email" value="<?= old('email') ?>">

    <br>
    <font color="red">
        <?= session('errors.email') ?>
    </font>
</p>

<p>
    Pesan
    <br>
    <textarea name="pesan" rows="5"><?= old('pesan') ?></textarea>

    <br>
    <font color="red">
        <?= session('errors.pesan') ?>
    </font>
</p>

    <button type="submit">Simpan</button>

</form>

<br>

<a href="/feedback">Kembali</a>

<?= $this->include('partials/footer'); ?>