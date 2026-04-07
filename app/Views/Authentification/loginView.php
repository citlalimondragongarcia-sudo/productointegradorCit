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
        <?= form_open(base_url(route_to('loginProcess')), ['class' => 'login-form']) ?>
          
          <h3 class="login-head"><i class="bi bi-person me-2"></i>Login</h3>

          <div class="mb-3">
            <?= form_label('Phone', 'phone', ['class' => 'form-label']); ?>
            <?= form_input(['type' => 'text', 'name' => 'phone', 'id'=>'phone', 'value'=>old('phone'), 'placeholder'=>'Insert your number phone', 'class' => 'form-control']); ?>
            <small id="phoneHelp" class="form-text text-muted"><p class="text-danger"><?= validation_show_error('phone') ?></p></small> 										
          </div>          
          
          <div class="mb-3">
            <?= form_label('Passw', 'password', ['class' => 'form-label']); ?>
            <?= form_input(['type' => 'password', 'name' => 'password', 'id'=>'password', 'value'=>old('password'), 'placeholder'=>'Insert your password', 'class' => 'form-control']); ?>
            <small id="passwordHelp" class="form-text text-muted"><p class="text-danger"><?= validation_show_error('password') ?></p></small> 										
          </div>  

          
          <div class="mb-3 btn-container d-grid">
            <button class="btn btn-primary btn-block"><i class="bi bi-box-arrow-in-right me-2 fs-5"></i>SIGN IN</button>
            <?php
            $data =
            [
              'type'  => 'button',
              'name'  => 'btnLogin',
              'id'    => 'btnLogin',
              'class' => 'btn btn-primary btn-block',
              'value' => 'SIGN IN'
            ];
            
              form_button($data) ?>

            <!-- <button class="btn btn-primary btn-block"><i class="bi bi-box-arrow-in-right me-2 fs-5"></i>SIGN IN</button> -->
          </div>
          <div class="mb-3">
            <div class="utility">
              <p><a href="<?= base_url(route_to('registerForm')) ?>" >Register</a></p>
              <p><a href="<?= base_url(route_to('forgetForm')) ?>" >Forgot Password ?</a></p>
            </div>
          </div>
          
        <!-- </form> -->
      </div>
    </section>
<?= $this->endSection() ?>

