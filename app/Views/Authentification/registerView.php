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

    <?= form_open(route_to('registerProcess'), ['class' => 'login-form']) ?>

    <h3 class="login-head"><i class="bi bi-person me-2"></i>Register</h3>

    <div class="register-cols">

      <div class="row g-3">

        <!-- LEFT -->
        <div class="col-12 col-md-6">

          <div class="mb-3">
            <?= form_label('Name:', 'name', ['class' => 'form-label']) ?>
            <?= form_input('name', old('name') ?? '', ['class' => 'form-control', 'placeholder' => 'Insert your name']) ?>
            <p class="text-danger"><?= validation_show_error('name') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('First Name:', 'firstName', ['class' => 'form-label']) ?>
            <?= form_input('firstName', old('firstName') ?? '', ['class' => 'form-control']) ?>
            <p class="text-danger"><?= validation_show_error('firstName') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('Last Name:', 'lastName', ['class' => 'form-label']) ?>
            <?= form_input('lastName', old('lastName') ?? '', ['class' => 'form-control']) ?>
            <p class="text-danger"><?= validation_show_error('lastName') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('Gender:', 'gender', ['class' => 'form-label']) ?>

            <?php
            echo form_dropdown(
              'gender',
              [
                '' => 'Select gender',
                'M' => 'Masculino',
                'F' => 'Femenino'
              ],
              old('gender') ?? '',
              ['class' => 'form-control']
            );
            ?>

            <p class="text-danger"><?= validation_show_error('gender') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('Role:', 'role', ['class' => 'form-label']) ?>

            <?php
            echo form_dropdown(
              'role',
              [
                '' => 'Select role',
                'profesor' => 'Profesor',
                'alumno' => 'Alumno'
              ],
              old('role') ?? '',
              ['class' => 'form-control']
            );
            ?>

            <p class="text-danger"><?= validation_show_error('role') ?></p>
          </div>

        </div>

        <!-- RIGHT -->
        <div class="col-12 col-md-6">

          <div class="mb-3">
            <?= form_label('Birthday:', 'birthday', ['class' => 'form-label']) ?>
            <?= form_input([
              'type' => 'date',
              'name' => 'birthday',
              'value' => old('birthday') ?? '',
              'class' => 'form-control'
            ]) ?>
            <p class="text-danger"><?= validation_show_error('birthday') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('Phone:', 'phone') ?>
            <?= form_input('phone', old('phone') ?? '', ['class' => 'form-control']) ?>
            <p class="text-danger"><?= validation_show_error('phone') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('Password:', 'password') ?>
            <?= form_password('password', '', ['class' => 'form-control']) ?>
            <p class="text-danger"><?= validation_show_error('password') ?></p>
          </div>

          <div class="mb-3">
            <?= form_label('Confirm Password:', 'confirm_password') ?>
            <?= form_password('confirm_password', '', ['class' => 'form-control']) ?>
            <p class="text-danger"><?= validation_show_error('confirm_password') ?></p>
          </div>

        </div>

      </div>
    </div>

    <div class="mb-3 btn-container d-grid">
      <button type="submit" class="btn btn-primary btn-block">
        <i class="bi bi-box-arrow-in-right me-2 fs-5"></i> SIGN UP
      </button>
    </div>

    <div class="mb-3">
      <div class="utility">
       <p><a href="<?= route_to('loginForm') ?>">Login</a></p>
  <p><a href="<?= route_to('forgetForm') ?>">Forgot Password ?</a></p>
      </div>
    </div>

    <?= form_close() ?>

  </div>
</section>

<?= $this->endSection() ?>