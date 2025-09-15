<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller{

       public function __construct(){
        parent:: __construct();
        $this->load->database();
        $this->load->helper(array('url','form','text'));
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('home_model');
    }

      public function index(){
        $this->data['title']="landing page";
		$this->data['allblog']=$this->home_model->allblog();
        $this->data['page_name']="landingpage";
        $this->load->view('layout/index', $this->data);
    }

    public function about_us(){
        $this->data['title']="about us";
        $this->data['page_name']="about_us";
        $this->load->view('layout/index', $this->data);
    }

    public function signup(){
		if($_POST){
			$this->form_validation->set_rules('username', 'Username','required');
			$this->form_validation->set_rules('email','email','required|valid_email|callback_check_email_exists');
			$this->form_validation->set_rules('password','password','required');
			$this->form_validation->set_rules('passconf','confirm password','required|matches[password]');

			if($this->form_validation->run()==TRUE){
				$user_data=[
					'username'=>$this->input->post('username'),
					'email'=>$this->input->post('email'),
					'password'=>$this->hash($this->input->post('password'))
				];

				$email=$this->input->post('email');

				$insert=$this->home_model->createusers($user_data);

				if($insert){
					$this->session->set_flashdata('sent','registration successful');
					return redirect(base_url('home/login'));
				}
				else{
					echo " cannot insert";
				}

			}else{
				$this->data['title']="Signup";
				$this->data['page_name']="signup";
				$this->load->view('layout/index', $this->data);
			}

		}else{

		$this->data['title']="Signup";
		$this->data['page_name']="signup";
		$this->load->view('layout/index', $this->data);
	}
	}

    public function check_email_exists($email){
		$this->form_validation->set_message('check_email_exists','This email ' .$email. ' already exists');
		if($this->home_model->callback_check_email_exists($email)){
			return true;
		}else{
			return false;
		}
	}

    public function login(){
        $this->data['title']="login";
        $this->data['page_name']="login";
        $this->load->view('layout/index', $this->data);
    }

    public function user_login(){

		if($_POST){

			$this->form_validation->set_rules('email','email','required');
			$this->form_validation->set_rules('password','password','required');

			if($this->form_validation->run()===TRUE){
				$email=$this->input->post('email');
				$password=$this->hash($this->input->post('password'));

				$userExist = $this->home_model->blog_login($email,$password);

				if($userExist){

					$userExist=[
						'id'=>$userExist->id,
						'username'=>$userExist->username,
						'logged_in'=>TRUE
					];


					$this->session->set_userdata($userExist);
					return redirect(base_url('home'));

				}else{
					$this->session->set_flashdata('error','wrong user details');
				    return redirect(base_url('home/login'));
				}

			}else{
			$this->data['title']="Login";
		    $this->data['page_name']="login";
		    $this->load->view('layout/index', $this->data);
		
			}

			

		}else{
		$this->data['title']="Login";
		$this->data['page_name']="login";
		$this->load->view('layout/index', $this->data);

			// return redirect(base_url('home/login'));
		}
	}

	public function hash($string){
		return hash("sha512", $string . config_item('encryption_key'));
	}

    public function logout(){
		session_destroy();
		redirect(base_url('home'));
	}

	public function createblog(){
		$this->data['title']="create blog";
		//$this->data['createblog']=$this->home_model->createblog();
		$this->data['page_name']="createblog";
		$this->load->view('layout/index', $this->data);
	
	}

    public function upload_blog(){
		if($this->session->userdata('logged_in')==TRUE){
			if ($_POST) {
				//echo "<pre>"; print_r($_POST);die;
				$user_id=$this->session->id;
				$title=$this->input->post('title');
				$content=$this->input->post('content');
				//$user_id=$this->input->post('user_id');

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
				$this->session->set_flashdata('success','Post uploaded successfully');
				$insert_blog=$this->home_model->createblog($title, $content,$userfile,$user_id);
				$this->session->set_userdata('last_id',$insert_blog);

				//echo "<pre>"; print_r($data_array);die;

				return redirect('home/createblog');

			}else{
				return redirect('home/createblog');
			}}else{
				return redirect('home/login');
			}
		}

	public function blogpost($post_id){

		if($this->session->userdata('logged_in')== TRUE){
		
				$user_id=$this->session->id;

				$this->data['title']="view blog";

				$this->data['getblog']=$this->home_model->getsingleblog($post_id);

				$this->data['getusername']=$this->home_model->getusername($user_id);

				$this->data['getcomments']=$this->home_model->getcomments($post_id);

				//echo "<pre>", print_r($this->data['getblog']);die;

				$this->data['page_name']="viewblog";

				$this->load->view('layout/index',$this->data);
			}else{

			}
    }

	public function comments($id){
		if($this->session->userdata('logged_in')== TRUE){
			if($_POST){
				// die;
				$commentarray=[
					'user_id'=>$this->session->id,
					'post_id'=>$this->input->post('post_id'),
					'comments'=>$this->input->post('comments')
				];
				
				$this->session->set_flashdata('success','Comment uploaded successfully');
				$addcomment =$this->home_model->addcomments($commentarray);
				//echo "<pre>", print_r($commentarray);die;
				 return redirect('home/blogpost/'.$id);

			}else{
				return redirect('home/login/');
			}

		}else{
			return redirect('home/login/');
		}
	}

	public function managepost(){
			if($this->session->userdata('logged_in')==TRUE){
				$user_id=$this->session->id;

				$this->data['title']="manage post";
				$this->data['page_name']="managepost";
				$this->data['get_idpost']=$this->home_model->get_idpost($user_id);
				$this->load->view('layout/index',$this->data);
		}else{
			var_dump('you are not logged in');die;
			return redirect('home/login');
		}
	}

	public function delete($id){
		$delete=$this->home_model->deletepost($id);

		if($delete){
			$this->session->set_flashdata('success','post deleted successfully');
			return redirect('home/managepost');
		}else{
			$this->session->set_flashdata('error','post delete unsuccessful');
			return redirect('home/managepost');
		}
	}

	public function edit(){
    	$id=$this->uri->segment(3);
    	$this->data['single']=$this->home_model->editpost($id);
    	$this->data['title']="update";
    	$this->data['page_name']="editblog";
    	$this->load->view('layout/index',$this->data);
    }

 	public function update(){
    	if($_POST){

    		$post_id= $this->input->post('post_id');
    		$title= $this->input->post('title');
    		$content= $this->input->post('content');

    		$updatebox =$this->home_model->updatepost($post_id,$title,$content);
    		//echo "<pre>",print_r($updatebox);die;

        if($updatebox){
            $this->session->set_flashdata('updated','item has been updated');
            return redirect('home/managepost');

        }else{
            $this->session->set_flashdata('unsuccessful','item has not been updated');
            return redirect('home/managepost');
        }
        

    	}else{
    		echo "cannot update";
    	}
    }










    //  public function admin(){
    //     $this->data['title']="Admin login";
    //     $this->data['page_name']="admin_login";
    //     $this->load->view('layout/pages/admin_login',$this->data);
            
    // }

    // public function admin_login(){
  
    //     if ($_POST){
    //         $this->form_validation->set_rules('username', 'Username', 'required');
    //         $this->form_validation->set_rules('password', 'password', 'required');

    //         if($this->form_validation->run()===TRUE){
    //             $username=$this->input->post('username');
    //             $password=$this->input->post('password');
                
    //             $admin=$this->home_model->adminlogin($username,$password);
    //             if($admin){ 

    //               return redirect('admin');
                	

    //             }else{
    //               $this->session->set_flashdata('wrong','wrong user input' );
    //               return redirect('home/admin');
    //             }

    //         }else{
    //             $this->data['title']="Admin login";
    //             $this->data['page_name']="admin_login";
    //             $this->load->view('layout/pages/admin_login',$this->data);
    //         }

    //     }else{
    //     $this->data['title']="Admin login";
    //     $this->data['page_name']="admin_login";
    //     $this->load->view('layout/pages/admin_login',$this->data);
    // }
    // }



}