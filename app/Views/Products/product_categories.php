<?= $this->extend('private_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center mt-5">

        <div class="col-md-3">
            <div class="list-group shadow">

                <a href="<?= base_url('users') ?>" 
                   class="list-group-item list-group-item-action">
                   Users
                </a>

                <a href="<?= base_url('product_categories') ?>" 
                   class="list-group-item list-group-item-action">
                   Product Categories
                </a>

                <a href="<?= base_url('products') ?>" 
                   class="list-group-item list-group-item-action">
                   Products
                </a>

            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-body">

                    <form action="<?= base_url('product_categories') ?>" 
                          method="POST"
                          enctype="multipart/form-data">

                        <input type="hidden" name="id" value="<?= esc($record['id'] ?? '') ?>">

                        <div class="row py-2">
                            <div class="col">
                                <label>Category Name</label>
                                <input type="text" 
                                       class="form-control" 
                                       name="name"
                                       value="<?= esc($record['name'] ?? '') ?>">
                            </div>

                            <div class="col">
                                <label>Upload Image</label>
                                <input type="file" 
                                       class="form-control" 
                                       name="image">
                            </div>
                        </div>

                        <?php if (!empty($record['image'])): ?>
                            <div class="text-center py-2">
                                <img src="<?= base_url('images/product_categories/' . $record['image']) ?>" 
                                     width="120" 
                                     class="img-thumbnail">
                            </div>
                        <?php endif; ?>

                        <div class="row py-2">
                            <div class="col text-center">
                                <button type="submit" class="btn btn-dark">
                                    Save Changes
                                </button>
                            </div>
                        </div>

                    </form>

                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
