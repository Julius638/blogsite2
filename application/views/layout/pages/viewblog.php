
<!-- start of the first section -->
<div class="container ">
	<div class="">

   
		<div class="col-lg-8 d-flex">
			<div class="container mt-4 justify-content-lg-center ">

            <!-- start of blog post -->
                <div class="justify-content-lg-center">
                    <h3 class="mb-3"><?= $getblog->title?></h3><hr>
                    <img class="img-fluid w-100 " src="<?=base_url("assets/uploads/".$getblog->image)?>" style="object-fit: cover; height: 500px">

                    <div class="container text-justify-center bg-light mt-4">
                        <p><?=$getblog->content?></p>

                        <div class="mb-3">
                            <!-- <span class="px-1">/</span> -->
                            <span><?= $getblog->created_at?></span>
                        </div>
                    </div>
                </div>
            <!-- end of blog post -->

                    <!-- start of posted comment -->
					<div class="bg-light mb-3" style="padding: 30px;">
                        <h3 class="mb-4">Comments</h3><hr>
                        <?php foreach($getcomments as $cont){ ?>
                        <div class="media mb-4">
                            <!-- <img src="img/user.jpg" alt="Image" class="img-fluid mr-3 mt-1" style="width: 45px;"> -->
                            <div class="media-body">
                                <h6><h5 ><?= $getusername->username?></h5> <small><i><?= $cont->created_at?></i></small></h6>
                                <p><?= $cont->comments?></p>
                                <button class="btn btn-sm btn-outline-secondary">Reply</button>
                            </div>
                        </div>
                        <?php }?>	
					</div>
                    <!-- end of posted comment -->

                    <!-- start of comment box -->
					<div class="bg-light mb-3" style="padding: 30px;">
                        <h3 class="mb-4">Leave a comment</h3>
                        <?php echo $this->session->flashdata('success')?> 
                        <form action="<?php echo base_url('home/comments/'.$getblog->id);?>" method="POST">
                            <input  type="hidden" name="post_id" value="<?=$getblog->id?>"> 
                            <div class="form-group">
                                <label for="message">Message *</label>
                                <textarea name="comments" cols="30" rows="5" class="form-control"></textarea>
                            </div>
                            <div class="form-group mb-0">
                                <input type="submit" value="Leave a comment" id="btnsubmit"
                                    class="btn btn-secondary font-weight-semi-bold py-2 px-3">
                            </div>
                        </form>
                    </div>
                    <!-- end of comment box -->

			</div>
		</div>

	</div>
</div>
<!-- end of the first section -->



<!-- 
<script>
 $(document).ready(function() {
	$('#btnsubmit').on('click', function(e) {
        e.preventDefault();
        var id = $('#id').val();
		if(id!=""){
			$("#butsave").attr("disabled", "disabled");
			$.ajax({
				url: "<?php echo base_url("home/comments");?>",
				type: "POST",
				data: {
					type: 1,
					id,
				},
				cache: false,
				success: function(res){
					if(res==true){
                        const x = confirm(' Item added cart! do wish to view cart?');
                        // if(x){
                        //     window.location = "<?=base_url('home/viewcart/')?>";
                        //   }else{
                        //     window.location = "<?=base_url('home/buyprod/')?>"+prod_id;
                        //   }
					}else if(res==false){
                          location.reload();
                        window.location = "<?= base_url('home/login')?>";

					}else if(res==400){
                         alert(' Please login or create an  account');
                         window.location = "<?=base_url('home/login')?>";
                    }


				}
			});
		}else if(id==""){
			 alert('unable to collect id');
            //$('#error').html('please fill all entries !');
		}

	});
});
</script> -->