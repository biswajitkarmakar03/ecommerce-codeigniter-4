<?= $this->extend('private_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center mt-5">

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

        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-body">

                    <h2>List of all registered users </h2>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($users as $user): ?>
                            <tr>
                                <td><?= $user['username'] ?></td>
                                <td><?= $user['email'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>

    </div>
</div>

<?= $this->endSection() ?>
