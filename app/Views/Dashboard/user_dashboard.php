<?= $this->extend('private_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row">
        <div class="col-sm-10 mt-5">

        <h3>
            <?php $session = session(); ?>
            <a class="nav-link"
                href="<?= base_url($session->get('user_type') == 'admin' ? 'admin_dashboard' : 'user_dashboard') ?>">
                Welcome back <?= esc($session->get('username')) ?>!
            </a>
        </h3>

        </div>

        <div class="col-sm-2 mt-5">
            <a href="<?= base_url('profile') ?>" class="btn btn-dark">Edit Profile</a>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
