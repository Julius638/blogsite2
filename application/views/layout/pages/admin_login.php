<link href="<?php base_url()?>assets/bootstrap/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container text-capitalize w-50" style="margin-top:60px; margin-bottom:50px; justify-content-center ">

    <h2 class="text-center"> <?php echo $title;?></h2>
    
        <!-- <?= $this->session->flashdata('sent');?> -->

    <?php echo $this->session->flashdata('error'); ?>

    <div class="login">
    <form action="<?php echo base_url('home/admin_login');?>" method="POST">
        <div class="form-group w-75">
            <label class="">Username</label>
            <input type="text" name="username" placeholder="Username" class="form-control mb-2">
            <div class="text-danger"><?php echo form_error('username')?></div>

            <label class="">Password</label>
            <input type="text" name="password" placeholder="Password" class="form-control mb-4">
            <div class="text-danger"><?php echo form_error('password')?></div>

            <button type="submit" class="btn btn-primary text-white w-100 text-center mt-2">Login</button>
        </div>
    </form>
 </div> 
</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script> 
