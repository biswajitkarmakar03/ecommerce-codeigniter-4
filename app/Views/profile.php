<?= $this->extend('public_layout') ?>
<?= $this->section('content') ?>

<div class="container">
    <div class="row justify-content-center mt-5">

        <div class="col-md-3">
            <div class="card shadow">
                <div class="card-body">
                    <strong>Profile</strong>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card shadow">
                <div class="card-body">

                    <form action="<?= base_url('profile/update') ?>" method="POST">

                        <div class="row py-2">
                            <div class="col">
                                <label>Country</label>
                                <input type="text" class="form-control"
                                    name="country"
                                    value="<?= esc($record['country'] ?? '') ?>">
                            </div>

                            <div class="col">
                                <label>State</label>
                                <input type="text" class="form-control"
                                    name="state"
                                    value="<?= esc($record['state'] ?? '') ?>">
                            </div>

                            <div class="col">
                                <label>District</label>
                                <input type="text" class="form-control"
                                    name="district"
                                    value="<?= esc($record['district'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row py-2">
                            <div class="col">
                                <label>Pincode</label>
                                <input type="text" class="form-control"
                                    name="pincode"
                                    value="<?= esc($record['pincode'] ?? '') ?>">
                            </div>

                            <div class="col">
                                <label>Mobile Number</label>
                                <input type="text" class="form-control"
                                    name="mobile"
                                    value="<?= esc($record['mobile'] ?? '') ?>">
                            </div>
                        </div>

                        <div class="row py-2">
                            <div class="col">
                                <label>Current Address</label>
                                <input type="text" class="form-control"
                                    name="local_address"
                                    value="<?= esc($record['local_address'] ?? '') ?>">
                            </div>

                            <div class="col">
                                <label>Permanent Address</label>
                                <input type="text" class="form-control"
                                    name="permanent_address"
                                    value="<?= esc($record['permanent_address'] ?? '') ?>">
                            </div>
                        </div>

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
