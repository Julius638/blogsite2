<?php defined('BASEPATH') OR exit('No direct script access allowed');

	class Admin extends CI_Controller{
		
		public	function __construct(){
			parent::__construct();
			$this->load->database();
			$this->load->helper(array('url','form','text'));
			$this->load->library('form_validation');
			$this->load->library('session');
			$this->load->model('home_model');
		
		}

		public function index(){
			$this->data['title']="Dashboard";
			$this->load->view('layout/adindex', $this->data);
		}

		public function logout(){
		session_destroy();
		redirect(base_url('home/admin_login'));
	}


		public function createblog(){
			$this->data['title']="create blog";
			$this->data['categories']=$this->home_model->categories();
			$this->data['page_name']="createblog";
			$this->load->view('layout/adindex', $this->data);
	
		}

		public function upload_blog(){
			if ($_POST) {
				//echo "<pre>"; print_r($_POST);die;
				$blog_title=$this->input->post('blog_title');
				$sub_heading=$this->input->post('sub_heading');
				$paragraph=$this->input->post('paragraph');
				$category_id=$this->input->post('categories_id');

				//open file
				$config['upload_path']='./assets/uploads';
				$config['allowed_types']='gif|png|jpg|jpeg';
				$config['max_width']='80000';
				$config['max_height']='60000';
				$config['max_size']='70000';

				$this->load->library('upload',$config);
					if (!$this->upload->do_upload()) {
						$error= array('error' =>$this->upload->display_errors() );
						$userfile="no image uploaded";
					}else{
						$data=array('upload_data'=>$this->upload->data());
						$userfile= $_FILES['userfile']['name'];

					}
				//close file
				$this->session->set_flashdata('success','blog uploaded successfully');
				$insert_blog=$this->home_model->createblog($blog_title, $sub_heading, $paragraph,$userfile,$category_id);
				$this->session->set_userdata('last_id',$insert_blog);

				//echo "<pre>"; print_r($data_array);die;

				return redirect('admin/createblog');

			}else{
				return redirect('admin/createblog');
			}
		}
	

	public function manageblog(){
		$this->data['title']="manage blog";
		$this->data['page_name']="manageblog";
		$this->data['allblog']=$this->home_model->allblog();
		$this->load->view('layout/adindex',$this->data);
	}

	public function delete($id){
		$delete=$this->home_model->deleteblog($id);

		if($delete){
			$this->session->set_flashdata('success','blog deleted successfully');
			return redirect('admin/manageblog');
		}else{
			$this->session->set_flashdata('error','blog delete unsuccessful');
			return redirect('admin/manageblog');
		}
	}

    public function edit(){
    	$id=$this->uri->segment(3);
    	$this->data['single']=$this->home_model->editblog($id);
    	$this->data['title']="update";
    	$this->data['page_name']="edit";
    	$this->load->view('layout/adindex',$this->data);
    }	

    public function update(){
    	if($_POST){

    		$blog_id= $this->input->post('blog_id');
    		$blog_title= $this->input->post('blog_title');
    		$sub_heading= $this->input->post('sub_heading');
    		$paragraph= $this->input->post('paragraph');

    		$updatebox =$this->home_model->update_blog($blog_id,$blog_title,$sub_heading,$paragraph);
    		//echo "<pre>",print_r($updatebox);die;

        if($updatebox){
            $this->session->set_flashdata('updated','item has been updated');
            return redirect('admin/manageblog');

        }else{
            $this->session->set_flashdata('unsuccessful','item has not been updated');
            return redirect('admin/manageblog');
        }
        

    	}else{
    		echo "cannot update";
    	}
    }


}