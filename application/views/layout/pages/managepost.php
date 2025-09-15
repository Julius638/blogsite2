<div class=" container  text-capitalize" style="margin-top: 110px; ">

	<!-- <h2 class="text-center">manage blog</h2> -->

	<div class="text-center text-success"><?= $this->session->flashdata('success')?></div>
	<div class="text-center text-danger"><?=$this->session->flashdata('error')?></div>

	<div class="text-center text-success"><?= $this->session->flashdata('updated')?></div>
	<div class="text-center text-danger"><?= $this->session->flashdata('unsuccessful')?></div>

	<table class="table table-striped w-100">
		
		<thead>
			 
                <th class="col-sm-6" scope="col">blog title</th>
                <!-- <th class="col-sm-4" scope="col">sub heading</th> -->
                <th class="col-sm-4 text-center" scope="col">action</th>

         
		</thead>

		<style type="text/css">
/*        .test{
           
        }*/
        .test{
            font-size: 12px;
            padding-top: 10px;
             white-space: inherit;
            height: 60px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

		<tbody>
			<?php foreach ( $get_idpost as $list) {?>
				<tr style="">
				<!-- <td class="container"><img src="<?= base_url("assets/uploads/".$list->image)?>" style="height=25px; width=25px;"></td> -->
				<td><b><?=$list->title?></b></td>
			 	
				<td>
					
					<a href="<?=base_url('home/edit/'.$list->id)?>" class="btn btn-secondary">edit</a>
					<a href="<?= base_url('home/delete/'.$list->id)?>" class="btn btn-danger" onclick="return confirm('Confirm to Delete Post')">delete</a>

				</td>
				<tr>

		    <?php }?>
		</tbody>

	</table>
	
</div>