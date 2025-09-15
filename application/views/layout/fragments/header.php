<html>
    <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="<?php base_url()?>assets/bootstrap/bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="<?php base_url()?>assets/javascript/jquery.js">
    <title>Blog Site</title>

    <style>
      *, body{
        font-family:  Arial, Helvetica, sans-serif;

      }
    </style>

    </head>
    <body>
        
    <section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
          <!-- <img src="<?=base_url()?>assets/images/image3.jpg" class=" col-lg-8" style=" margin:; padding: 0px; box-shadow: 5px 5px 5px grey; "> -->
					<!-- <h2 class="heading-section">Website menu #06</h2> -->
				</div>
			</div>
		</div>
		<div class="wrap bg-light">
			<div class="container">
				<div class="row justify-content-between">
						<div class="col">
							<p class="mb-0 phone"><span class="fa fa-phone"></span> <a href="#" class="text-dark">+00 1234 567</a></p>
						</div>
						<div class="col d-flex justify-content-end">
							<div class="social-media">
				    		<p class="mb-0 d-flex">
				    			<a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-facebook"><i class="sr-only">Facebook</i></span></a>
				    			<a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-twitter"><i class="sr-only">Twitter</i></span></a>
				    			<a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-instagram"><i class="sr-only">Instagram</i></span></a>
				    			<a href="#" class="d-flex align-items-center justify-content-center"><span class="fa fa-dribbble"><i class="sr-only">Dribbble</i></span></a>
				    		</p>
			        </div>
						</div>
				</div>
			</div>
		</div>
		<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	    	<a class="navbar-brand" href="<?= base_url('home')?>">Papermag <span>Magazine</span></a>
	    	<form action="#" class="searchform order-sm-start order-lg-last">
          <div class="form-group d-flex">
            <input type="text" class="form-control pl-3" placeholder="Search">
            <button type="submit" placeholder="" class="form-control search"><span class="fa fa-search"></span></button>
          </div>
        </form>
	      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="navbar-toggler-icon"></span> 
	      </button>
	      <div class="collapse navbar-collapse" id="navbarSupportedContent">
	        <ul class="navbar-nav m-auto mb-lg-0">

	        	<li class="nav-item text-light"><a href="<?=base_url('home/about_us/')?>" class="nav-link">About Us</a></li>

            <?php if($this->session->userdata('logged_in')==TRUE){ ?>

              <li class="nav-item text-light"><a href="<?=base_url('home/createblog/')?>" class="nav-link">Create Post</a></li>

              <li class="nav-item text-light"><a href="<?=base_url('home/managepost/')?>" class="nav-link">Manage Post</a></li>
              

             <div class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle text-light" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                     <?= "Hi  ".$this->session->username?>
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= base_url('home/logout/')?>" onclick="return confirm('Are you sure')">Log out</a></li>
                  </ul>
              </div>           

          <?php }else{?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Profile
          </a>

          <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
            <li><a class="dropdown-item" href="<?=base_url('home/login/')?>">Login</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?=base_url('home/signup/')?>">Register</a></li>
          </ul>

          <?php } ?>

        </li>
	        </ul>
	      </div>
	    </div>
	  </nav>
    </section>