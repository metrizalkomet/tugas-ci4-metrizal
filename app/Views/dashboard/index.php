<?= $this->include('partials/head'); ?>

<?= $this->include('partials/side_nav'); ?>

<h1>Dashboard</h1>

<div class="row">

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4>Jumlah Artikel</h4>
                <h2><?= $jumlahArtikel; ?></h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4>Jumlah Feedback</h4>
                <h2><?= $jumlahFeedback; ?></h2>
            </div>
        </div>
    </div>

</div>

<?= $this->include('partials/footer'); ?>