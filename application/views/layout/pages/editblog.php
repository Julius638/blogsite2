<div class="container text-capitalize w-50" style="margin-top: 120px;">

	<form action="<?php echo base_url('home/update') ?>" method="POST" class=" form-group">
		<input type="hidden" name="post_id" value="<?=$single->id?>">

		<label>blog title</label>
		<input type="text" name="title" value="<?=$single->title?>" placeholder="Post Title" class="form-control mb-2" style="height: 70px;">

		<label>paragraph</label>
		<textarea name="content" value="<?=$single->content?>" row="30" column="30" class="form-control" placeholder="Enter Text" required></textarea>

		<button type="submit" class="btn btn-success">update</button>
	</form>


</div>