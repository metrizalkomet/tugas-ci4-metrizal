<?= $this->include('partials/head'); ?>

<?= $this->include('partials/side_nav'); ?>
<h1>Edit Artikel</h1>

<hr>

<form action="/artikel/update/<?= $artikel['id']; ?>" method="post">

    <p>
        Judul
        <br>
        <input type="text" name="judul" value="<?= $artikel['judul']; ?>">
    </p>

    <p>
        Isi
        <br>
        <textarea name="isi" rows="5"><?= $artikel['isi']; ?></textarea>
    </p>

    <p>
        Status
        <br>

        <select name="status">
            <option value="Draft" <?= $artikel['status']=='Draft'?'selected':''; ?>>Draft</option>

            <option value="Publish" <?= $artikel['status']=='Publish'?'selected':''; ?>>Publish</option>

        </select>

    </p>

    <button type="submit">Update</button>

</form>

<br>

<a href="/artikel">Kembali</a>

<?= $this->include('partials/footer'); ?>