<?= $this->include('partials/head'); ?>

<?= $this->include('partials/side_nav'); ?>
<h1>Tambah Artikel</h1>

<hr>

<form action="/artikel/save" method="post">

    <p>
        Judul
        <br>
        <input type="text" name="judul" value="<?= old('judul'); ?>">

<font color="red">
<?= session('errors.judul') ?>
</font>
    </p>

    <p>
        Isi
        <br>
        <textarea name="isi" rows="5"></textarea>
    </p>

    <p>
        Status
        <br>

       <select name="status">
            <option value="Draft">Draft</option>
            <option value="Publish">Publish</option>
        </select>
        <br>

<font color="red">
<?= session('errors.status') ?>
</font>

    </p>

    <button type="submit">Simpan</button>

</form>

<br>

<a href="/artikel">Kembali</a>

<?= $this->include('partials/footer'); ?>