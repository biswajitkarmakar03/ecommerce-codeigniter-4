<?= $this->extend('public_layout') ?>
<?= $this->section('content') ?>

<div class="container m-5">
    <div class="row">
        <div class="col-md-4">

        </div>
        <div class="col-md-4 ps-2 py-5 mt-5 bg-danger text-white">
            <h1>This is Home Page</h1>    
        </div>
        <div class="col-md-4">
            <img src="<?= base_url() ?>/public/images/img1.jpg" alt="Image 1" class="w-100">
        </div>
    </div>
</div>

<?= $this->endSection('content') ?>