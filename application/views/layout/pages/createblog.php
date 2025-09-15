 

<div class="container w-50"  style="">
    <?php echo form_open_multipart('home/upload_blog')?>
    <div class=" text-success text-center"><?php echo $this->session->flashdata('success')?></div>
        
        <div class="form-group">
            <label for="exampleFormControlInput1">Post Title</label>
            <input type="text" name="title" class="form-control" id="exampleFormControlInput1" placeholder="Post Title" required>
        </div>

        <div class="form-group">
            <label for="exampleFormControlInput1">Upload Image</label>
            <input type="file" name="userfile" class="form-control" id="exampleFormControlInput1" placeholder="" required>
        </div>

        <div class="form-group">
            <label for="exampleFormControlTextarea1">Post</label>
            <textarea class="form-control" name="content" id="exampleFormControlTextarea1" rows="3" required></textarea>
        </div>

        <button type="submit" class="btn btn-secondary text-white w-100 text-center mt-4">upload</button>
    </form>

</div>

