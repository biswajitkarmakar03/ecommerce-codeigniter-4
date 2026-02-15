<?= $this->extend('private_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row">
        <div class="col-sm-10 mt-5">

        <h2>This is user dashboard</h2>

        </div>

        <div class="col-sm-2 mt-5">
            <a href="<?= base_url('profile') ?>" class="btn btn-dark">Edit Profile</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
