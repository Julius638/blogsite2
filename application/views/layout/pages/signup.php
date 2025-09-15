<!-- <div class="container w-50 text-capitalize " style="margin-top:60px; margin-bottom:50px;">

    <div class=" row">
        <div class=" col-md-6">
            <h2 class=" text-center"> <?php echo $title;?></h2>
            <div class="alert text-success"> 
                <?php echo $this->session->flashdata('sent')?>
            </div>

            <form action="<?= base_url('home/signup')?>" method="POST">
                <div class=" form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="username" class="form-control">
                    <div class=" text-danger"><?php echo form_error('username')?></div>
                        
                    <label>Email</label>
                    <input type="email" name="email" placeholder="email" class="form-control">
                    <div class=" text-danger"><?php echo form_error('email')?></div>
                        
                    <label>Password</label>
                    <input type="password" name="password" placeholder="password" class="form-control">
                    <div class=" text-danger"><?php echo form_error('password')?></div>
                    
                    <label>Confirm password</label>
                    <input type="password" name="passconf" placeholder="Re-type password" class="form-control">
                    <div class=" text-danger"><?php echo form_error('passconf')?></div>

                    
                    <button type="submit" class="btn btn-primary text-white w-100 text-center mt-4">Sign up</button>  
                </div>
            </form>
             <p>already have an account?<a id="signup" href="<?=base_url('home/login')?>"> Login here..</a></p>
        </div>

        <div class="col-md-6">
            <img src="<?=base_url()?>assets/images/Mobile login-pana.png" class="w-100" style="position:relative; top:60px;">

        </div>

    </div>

</div>

<style type="text/css">
    #signup{
        text-decoration: none;
        color: black;
    }
</style> -->


<section class="text-capitalize" style="background-color: #eee;">
  <div class="container">
    <div class="row d-flex justify-content-center align-items-center ">
      <div class="col-lg-12 col-xl-11">
        <div class="card text-black" style="border-radius: 25px;">
          <div class="card-body p-md-5">
            <div class="row justify-content-center">
              <div class="col-md-10 col-lg-6 col-xl-5 order-2 order-lg-1">

              <div class="alert text-success">  
               <?php echo $this->session->flashdata('sent')?> 
               <?php  $this->session->unset_userdata('sent')?>
              </div>

                <p class="text-center h1 fw-bold mb-5 mx-1 mx-md-4 ">Blog Signup</p>

                <form class="mx-1 mx-md-4" action="<?=base_url('home/signup')?>" method="POST">

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-user fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="text" name="username" class="form-control" />
                      <label class="form-label" for="form3Example1c">Username</label>
                      <div class=" text-danger"> <?php echo form_error('username');?></div>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-envelope fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="email" name="email" class="form-control" />
                      <label class="form-label" for="form3Example3c">Your Email</label>
                      <div class="text-danger"><?php echo form_error('email')?></div>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-lock fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="password" name="password" class="form-control" />
                      <label class="form-label" for="form3Example4c">Password</label>
                      <div class="text-danger"><?php echo form_error('password')?></div>
                    </div>
                  </div>

                  <div class="d-flex flex-row align-items-center mb-4">
                    <i class="fas fa-key fa-lg me-3 fa-fw"></i>
                    <div data-mdb-input-init class="form-outline flex-fill mb-0">
                      <input type="password" name="passconf" class="form-control" />
                      <label class="form-label" for="form3Example4cd">Repeat your password</label>
                      <div class="text-danger"><?php echo form_error('passconf')?></div>
                    </div>
                  </div>

                  <div class="form-check d-flex justify-content-center mb-5">
                    <input class="form-check-input me-2" type="checkbox" value="" id="form2Example3c" />
                    <label class="form-check-label" for="form2Example3">
                      I agree all statements in <a href="#!">Terms of service</a>
                    </label>
                  </div>

                  <div class="d-flex justify-content-center mx-4 mb-3 mb-lg-4">
                    <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-secondary btn-lg">Register</button>
                  </div>

                  <div class="container"><p>Already have an account?<a id="login" href="<?=base_url('home/login')?>"> Login here..</a></p></div>

                </form>

              </div>
              <div class="col-md-10 col-lg-6 col-xl-7 d-flex align-items-center order-1 order-lg-2">

                <img src="<?=base_url()?>assets/images/image1.jpg"
                  class="img-fluid" alt="Sample image">

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>