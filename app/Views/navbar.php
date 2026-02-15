<?php $session = session(); ?>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">

    <a class="navbar-brand fw-bold" href="<?= base_url() ?>">Nyke</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarNav" aria-controls="navbarNav"
      aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">

      <ul class="navbar-nav mx-auto text-center">
        <li class="nav-item">
          <a class="nav-link" href="#">Collections</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Pricing</a>
        </li>
      </ul>

      <div class="d-flex align-items-center gap-3">

        <!-- <a href="#" class="position-relative text-dark">
          <i class="bi bi-cart3 fs-5"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
            2
          </span>
        </a> -->

        <?php if ($session->get('isLoggedIn')): ?>

          <a class="nav-link"
             href="<?= base_url($session->get('user_type') == 'admin' ? 'admin_dashboard' : 'user_dashboard') ?>">
             <?= esc($session->get('username')) ?>
          </a>
          <a href="<?= base_url('logout') ?>" class="text-dark fs-5 px-2 text-decoration-none">
            <i class="bi bi-person-circle"></i> Logout
          </a>
        <?php else: ?>
          <a href="<?= base_url('login') ?>" class="text-dark fs-5 px-2 text-decoration-none">
            <i class="bi bi-person-circle"></i> Login
          </a>
        <?php endif; ?>

      </div>
    </div>
  </div>
</nav>
