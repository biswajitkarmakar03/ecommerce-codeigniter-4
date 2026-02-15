<?= $this->extend('public_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-4 mt-5">
            <div class="card shadow">
                <div class="card-body">

                    <h4 class="mb-4">Welcome Back!</h4>

                    <?php $validation = session('validation'); ?>

                    <?php if(session()->getFlashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <?php if(session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= session()->getFlashdata('error') ?>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('login') ?>" method="POST">
                        
                        <?= csrf_field() ?>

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
                            <button type="submit" class="btn btn-dark"> Login </button>
                        </div> 

                    </form> 

                    <p class="pt-3 text-center">
                        Don't have an account? 
                        <a href="<?= base_url('register') ?>">Register</a>
                    </p>

                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
