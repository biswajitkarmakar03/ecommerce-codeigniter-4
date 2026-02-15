<?= $this->extend('public_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body">

                    <h4 class="mb-4">Create an account</h4>                 

                    <form action="<?= base_url('register') ?>" method="POST">

                        <?php $validation = session('validation'); ?>

                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            
                            <input type="text" name="username" class="form-control <?= ($validation && $validation->hasError('username')) ? 'is-invalid' : '' ?>" value="<?= old('username') ?>">

                            <div class="invalid-feedback">
                                <?= $validation ? $validation->getError('username') : '' ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                name="email"
                                class="form-control <?= ($validation && $validation->hasError('email')) ? 'is-invalid' : '' ?>"
                                value="<?= old('email') ?>">

                            <div class="invalid-feedback">
                                <?= $validation ? $validation->getError('email') : '' ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password"
                                name="password"
                                class="form-control <?= ($validation && $validation->hasError('password')) ? 'is-invalid' : '' ?>">

                            <div class="invalid-feedback">
                                <?= $validation ? $validation->getError('password') : '' ?>
                            </div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark">
                                Register
                            </button>
                        </div>

                    </form>

                    <p class="pt-3 text-center">
                        Already have an account ? 
                        <a href="<?= base_url('login') ?>">Login</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
