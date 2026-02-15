<?= $this->extend('private_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row">
        <div class="col-sm-4 mt-5">

            <h2>This is admin dashboard</h2>

            <div class="list-group">
                <a href="<?= base_url('users') ?>" class="list-group-item">
                    Users
                </a>
            </div>

        </div>
    </div>
</div>

<?= $this->endSection() ?>
