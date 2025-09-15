<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
	public function __construct(){
        parent:: __construct();
        $this->load->database();
        $this->load->helper(array('url','form','text'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->model('home_model');
	}
	
	public function index()
	{
		$this->data['title']="landing page";
		$this->data['allblog']=$this->home_model->allblog();
		$this->data['page_name']="home";
		$this->load->view('layout/index',$this->data);
	}

	public function about_us(){
		$this->data['title']=" about us";
		$this->data['page_name']="about_us";
		$this->load->view('layout/index2',$this->data );
	}

	public function contact(){
		$this->data['title']=" contact us";
		$this->data['page_name']="contact";
		$this->load->view('layout/index2',$this->data);
	}

	// public function blog(){
	// 	$this->data['title']="blog";
	// 	$this->data['allblog']=$this->home_model->get_allblog();
	// 	//$this->data['singlecategory']=$this->home_model->getsinglecategory($id);
	// 	//echo "<pre>"; print_r($this->data['allblog']);die;
	// 	//$this->data['allblog']=$this->home_model->allblog();
	// 	$this->data['page_name']="blog";
	// 	$this->load->view('layout/index2', $this->data);
	// }

	public function signup(){
		if($_POST){
			$this->form_validation->set_rules('firstname', 'Firstname','required');
			$this->form_validation->set_rules('lastname', 'lastname','required');
			$this->form_validation->set_rules('email','email','required|valid_email|callback_check_email_exists');
			$this->form_validation->set_rules('password','password','required');
			$this->form_validation->set_rules('passconf','confirm password','required|matches[password]');

			if($this->form_validation->run()==TRUE){
				$user_data=[
					'firstname'=>$this->input->post('firstname'),
					'lastname'=>$this->input->post('lastname'),
					'email'=>$this->input->post('email'),
					'password'=>$this->hash($this->input->post('password'))
				];

				$email=$this->input->post('email');

				$insert=$this->home_model->createusers($user_data);

				if($insert){
					//$this->session->set_flashdata('sent','registration successful');
					return redirect(base_url('home/login'));
				}
				else{
					echo " cannot insert";
				}

			}else{
				$this->data['title']="Signup";
				$this->data['page_name']="signup";
				$this->load->view('layout/index2', $this->data);
			}

		}else{

		$this->data['title']="Signup";
		$this->data['page_name']="signup";
		$this->load->view('layout/index2', $this->data);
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
		$this->data['title']="Login";
		$this->data['page_name']="login";
		$this->load->view('layout/index2', $this->data);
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
						'firstname'=>$userExist->firstname,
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
		    $this->load->view('layout/index2', $this->data);
		
			}

			

		}else{
		$this->data['title']="Login";
		$this->data['page_name']="login";
		$this->load->view('layout/index2', $this->data);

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

	
    public function admin(){
        $this->data['title']="Admin login";
        $this->data['page_name']="Admin login";
        $this->load->view('layout/pages/admin_login',$this->data);
            
    }

    public function admin_login(){
  
        if ($_POST){
            $this->form_validation->set_rules('username', 'Username', 'required');
            $this->form_validation->set_rules('password', 'password', 'required');

            if($this->form_validation->run()===TRUE){
                $username=$this->input->post('username');
                $password=$this->input->post('password');
                
                $admin=$this->home_model->adminlogin($username,$password);
                if($admin){ 

                  return redirect('admin');
                	

                }else{
                  $this->session->set_flashdata('wrong','wrong user input' );
                  return redirect('home/admin');
                }

            }else{
                $this->data['title']="Admin login";
                $this->data['page_name']="Admin login";
                $this->load->view('layout/pages/admin_login',$this->data);
            }

        }else{
        $this->data['title']="Admin login";
        $this->data['page_name']="Admin login";
        $this->load->view('layout/pages/admin_login',$this->data);
    }
    }

    public function blogpost($id){
    	$this->data['title']="view blog";
    	$this->data['getblog']=$this->home_model->getsingleblog($id);
    	//echo "<pre>", print_r($this->data['getblog']);die;
    	$this->data['page_name']="viewblog";
    	$this->load->view('layout/index2',$this->data);
    }


}
