
<style>
    .bg-image-vertical {
position: relative;
overflow: hidden;
background-repeat: no-repeat;
background-position: right center;
background-size: auto 100%;
}

@media (min-width: 1025px) {
.h-custom-2 {
height: 100%;
}
}
</style>
<section class="vh-100">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6 text-black">

        <div class="px-5 ms-xl-4">
          <i class="fas fa-crow fa-2x me-3 pt-5 mt-xl-4" style="color: #709085;"></i>
          <span class="h1 fw-bold mb-0" style="letter-spacing: 1px;">Login</span>
          <div class="alert text-success">
          <?= $this->session->flashdata('sent');?>
          <div class=" text-danger"><?php echo $this->session->flashdata('error'); ?></div>
          </div>

        </div>

        <div class="d-flex align-items-center px-5 ms-xl-4  pt-5 pt-xl-0 mt-xl-n5">
        
         
    
          <form style="width: 23rem;" action="<?php echo base_url('home/user_login');?>" method="POST">

            <div data-mdb-input-init class="form-outline mb-4">
              <input type="email" name="email" id="form2Example18" class="form-control form-control-lg" />
              <label class="form-label" for="form2Example18">Email address</label>
              <div class="text-danger"><?php echo form_error('email')?></div>
            </div>

            <div data-mdb-input-init class="form-outline mb-4">
              <input type="password" name="password" id="form2Example28" class="form-control form-control-lg" />
              <label class="form-label" for="form2Example28">Password</label>
              <div class="text-danger"><?php echo form_error('password')?></div>
            </div>

            <div class="pt-1 mb-4">
              <button data-mdb-button-init data-mdb-ripple-init class="btn btn-secondary text-light btn-lg btn-block" type="submit">Login</button>
            </div>

            <p class="small mb-5 pb-lg-2"><a class="text-muted" href="#!">Forgot password?</a></p>
            <p>Don't have an account? <a href="<?=base_url('home/signup')?>" class="link-info">Register here</a></p>

          </form>

        </div>

      </div>
      <div class="col-sm-6 px-0 d-none d-sm-block">
        <img src="<?=base_url('assets/images/image1.jpg')?>"
          alt="Login image" class="w-100 vh-100" style="object-fit: cover; object-position: left;">
      </div>
    </div>
  </div>
</section>