<?= $this->extend('private_layout') ?>
<?= $this->section('content') ?>


<div class="container">
    <div class="row mt-5">

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body">
                    <a href="<?= base_url('users') ?>" class="list-group-item">
                        Users
                    </a>
                </div>
            </div>
            <div class="card shadow">
                <div class="card-body">
                    <a href="<?= base_url('product_categories') ?>" class="list-group-item">
                        Product Categories
                    </a>
                </div>
            </div>
             <div class="card shadow">
                <div class="card-body">
                    <a href="<?= base_url('products') ?>" class="list-group-item">
                        Products
                    </a>
                </div>
            </div>
        </div>
        
    </div>
</div>

<?= $this->endSection() ?>
