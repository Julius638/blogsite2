<html>
    <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="<?php base_url()?>assets/bootstrap/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Admin Dashboard</title>

    </head>
    <body>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Dashboard</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="<?=base_url('admin')?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?=base_url('admin/createblog')?>">Create Blog</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?=base_url('home/editblog')?>">Edit Blog</a>
        </li>

        <li class="nav-item">
          <!-- <?php if($this->session->userdata('logged_in')==TRUE){?> 
               <p><?= "Hi".$this->session->userExists?></p> 
            <?php }else{?>
              <a class="nav-link" href="<?=base_url('home/signup')?>">Login/Signup</a>
          <?php }?> -->
          <a class="nav-link" href="<?=base_url("admin/logout")?>">Logout</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
