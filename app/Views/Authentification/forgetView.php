<?= $this->extend('layouts/main_layout'); ?>

<?= $this->section('content') ?>
    <section class="material-half-bg">
      <div class="cover"></div>
    </section>
    <section class="login-content">
      <div class="logo">
        <?= $this->include('layouts/logo_layout'); ?>
      </div>
      <div class="login-box">
        <?= form_open(base_url(route_to('forgetProcess')), ['class' => 'login-form']) ?>

        <!-- <form class="login-form" action="index.html"> -->

          <h3 class="login-head"><i class="bi bi-person me-2"></i>Forgot </h3>

          <div class="mb-3">
            <?= form_label('Email:', 'email', ['class' => 'form-label']); ?>
            <?= form_input(['type' => 'email', 'name' => 'email', 'id'=>'email', 'value'=>old('email'), 'placeholder'=>'Insert your email', 'class' => 'form-control']); ?>
            <small id="phoneHelp" class="form-text text-muted"><p class="text-danger"><?= validation_show_error('email') ?></p></small> 										
          </div>

          
          <div class="mb-3 btn-container d-grid">
            <button class="btn btn-primary btn-block"><i class="bi bi-box-arrow-in-right me-2 fs-5"></i>FORGET</button>
            <?php
            $data =
            [
              'type'  => 'button',
              'name'  => 'btnForget',
              'id'    => 'btnForget',
              'class' => 'btn btn-primary btn-block',
              'value' => 'FORGET'
            ];
            
              form_button($data) ?>
          </div>
          
          <div class="mb-3">
            <div class="utility">

              <p><a href="<?= base_url(route_to('loginForm')) ?>" >Login</a></p>
              <p><a href="<?= base_url(route_to('registerForm')) ?>" >Register</a></p>
              
            </div>
          </div>
        <!-- </form> -->
      </div>
    </section>
<?= $this->endSection() ?>

