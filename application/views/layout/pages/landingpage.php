<!-- first section -->
<div class="container d-flex " style="margin-top: 30px ; margin-bottom: 50px;">
    <div class="row ">
    <div class=" text-justify col-sm-6">
        <h3>About us</h3><hr>
        <p>
          Our mission is to inspire and empower travelers to explore the world with confidence and authenticity.
           We want to inspire our readers to get off the beaten path and discover hidden gems around the world. 
           We're here to provide information, tips, and resources to help travelers make the most of their journeys. 
           We want our readers to embrace the local culture, experience the local cuisine, and create lasting memories that will last a lifetime."
  
        </p>
    </div>
    <img src="<?=base_url()?>assets/images/image6.jpg" class=" col-sm-6" style=" margin:; padding: 0px; box-shadow: 5px 5px 5px grey; ">
    </div>
</div>
<!--end of first section -->

<!-- second section
<div class="container pt-4 pb-4">
	<div class="row">
	<h4 class="font-weight-bold spanborder"><span>See Recent Posts</span><hr></h4>
		<div class="col-lg-6">
			<div class="card border-0 mb-4 box-shadow h-xl-300">              
                <div style="background-image: url('<?=base_url()?>assets/images/pic9.jpg'); height: 150px;    background-size: cover;    background-repeat: no-repeat;"></div>               
				<div class="card-body px-0 pb-0 d-flex flex-column align-items-start">
					<h2 class="h4 font-weight-bold">

					<a class="text-dark" href="<?=base_url('home/blogpost/'.$allblog[0]->id)?>"><?= $allblog[0]->title?></a>
					<a class="text-dark" href="<?=base_url('home/blogpost/'.$allblog->image)?>"><?= $allblog[0]->image?></a> 
					 <img class="img-fluid" src="<?=base_url("assets/uploads/".$allblog->image)?>" style="object-fit: cover;">

					</h2>
					<p class="card-text">
						<?=$allblog[0]->title?>
					</p>
					<div>
						<small class="d-block"><a class="text-muted" href="./author.html">Favid Rick</a></small>
						<small class="text-muted">Dec 12 &middot; 5 min read</small>
					</div>
				</div>
			</div>
		</div>

		<div class="col-lg-6">
			<div class="flex-md-row mb-4 box-shadow h-xl-300">
				<?php foreach($allblog as $cont){ ?>
				<div class="mb-3 d-flex align-items-center">
					

					<img height="80" src="<?= base_url("assets/uploads/".$cont->image)?>">
					<div class="pl-3">
						<h2 class="mb-2 h6 font-weight-bold">
						<a class="text-dark" href="<?=base_url('home/blogpost/'.$cont->id)?>"><?= $cont->title?></a>
						</h2>
						<div class="card-text text-muted small">
							 Jake Bittle in LOVE/HATE
						</div>
						<small class="text-muted">Dec 12 &middot; 5 min read</small>
					</div>
						
				</div>
					<?php }?>	
				</div>
			</div>
		</div>
	</div> 
</div>
 end of second section -->


<!-- start of third section -->
<div class="container mt-4">

	<div class="row justify-content-between">

	<!-- first content -->
		<div class="col-md-8">
			<h5 class="font-weight-bold spanborder"><span>All Stories</span><hr></h5>
				<?php foreach($allblog as $cont){?>
			<div class="mb-3 d-flex justify-content-between">
			
				<img height="200px" class="w-50" src="<?= base_url("assets/uploads/".$cont->image)?>" style="margin-right:15px;">
				<div class="pr-3">
					<h5 class="mb-1 h4 font-weight-bold">
					<a class="text-dark nav-link" href="<?=base_url('home/blogpost/'.$cont->id)?>"><?= $cont->title?></a>
					</h5>
					<p>
						<!-- <?=$cont->sub_heading?> -->
					</p>
					 <div class="card-text text-muted small">
						 <?= $cont->username?>
					</div> 
					<small class="text-muted"><?=$cont->created_at?> &middot; 5 min read</small>
				</div>
				
			</div>
			<?php } ?>
			
			<div class="row">
				<div class="col-12">
					<nav aria-label="Page navigation">
						<ul class="pagination justify-content-center">
						<li class="page-item disabled">
							<a class="page-link" href="#" aria-label="Previous">
							<span class="fa fa-angle-double-left" aria-hidden="true"></span>
							<span class="sr-only">Previous</span>
							</a>
						</li>
						<li class="page-item active"><a class="page-link" href="#">1</a></li>
						<li class="page-item"><a class="page-link" href="#">2</a></li>
						<li class="page-item"><a class="page-link" href="#">3</a></li>
						<li class="page-item">
							<a class="page-link" href="#" aria-label="Next">
							<span class="fa fa-angle-double-right" aria-hidden="true"></span>
							<span class="sr-only">Next</span>
							</a>
						</li>
						</ul>
					</nav>
				</div>
			</div> 

		</div>
		<!-- end of first content -->

		<!-- second content -->
		<div class="col-md-4 pl-4">
            <h5 class="font-weight-bold spanborder"><span>Popular</span><hr></h5>
			<ol class="list-featured">
			<?php foreach($allblog as $cont){?>
				<li>
				<span>
				<h6 class="font-weight-bold">
				<a href="<?=base_url('home/blogpost/'.$cont->id)?>" class="text-dark"><?= $cont->title?></a>
				</h6>
				<!-- <p class="text-muted">
					Jake Bittle in SCIENCE
				</p> -->
				</span>
				</li>
				<?php } ?>
			</ol>
		</div>
		<!-- end of second content -->


	</div>
	
</div>
<hr class="container " style="margin-top: 20px; ">
<!-- end of third section -->



 



<style type="text/css">
    
  .static-image{
    background:url('<?=base_url()?>assets/images/image4.jpg');
    height:500px;
    background-size: cover;
    background-attachment:fixed;
    margin-top:100px;
    //filter: brightness(35%);
    /* background-color: rgba(0, 0, 0, 0.7); Semi-transparent black background */
    opacity: 0.8;
    }

       .text-overlay {
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.7); /* Semi-transparent black background */
      color: white;
      padding: 20px;
      box-sizing: border-box;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
      height:500px;   
    }

</style>

	<div class="static-image bg-info" style="margin-bottom:60px;">
		<div class=" text-overlay text-capitalize"> 
			<h1> explore and read our blog</h1>
			<p>We want our readers to embrace the local culture, experience the local cuisine, and create lasting memories that will last a lifetime."
			</p>
		</div>

  	</div>


<div class="container d-flex">
	<div class="row justify-content-between">

			<div class="bg-light mb-3 pb-3 col-lg-6" style="padding: 30px;">
				<h3 class="mb-4">Leave a comment</h3>
				<form>
					<div class="form-group">
						<label for="name">Name *</label>
						<input type="text" class="form-control" id="name">
					</div>
					<div class="form-group">
						<label for="email">Email *</label>
						<input type="email" class="form-control" id="email">
					</div>

					<div class="form-group">
						<label for="message">Message *</label>
						<textarea id="message" cols="30" rows="5" class="form-control"></textarea>
					</div>
					<div class="form-group mb-0">
						<input type="submit" value="Leave a comment"
							class="btn btn-primary font-weight-semi-bold py-2 px-3">
					</div>
				</form>
			</div>
			<img src="<?=base_url()?>assets/images/image5.jpg" class=" col-sm-6" style=" margin:; padding: 0px; box-shadow: 5px 5px 5px grey; ">
	</div>


</div>



<hr class="container" style=" margin-top: 80px; " >