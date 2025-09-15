<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Home_model extends CI_Model{

    public function createusers($user_data){
        $this->db->insert('users', $user_data );
        return true;
    }

    // public function getusername(){
    //     $query=$this->db->get_where('users',);
    //     return $query->row();
    // }

    public function callback_check_email_exists($email){
        $query= $this->db->get_where('users', array('email'=>$email));
        if(empty($query->row_array())){
            return true;
        }else{
            return false;
        }
    }

    public function blog_login($email,$password){
        $query= $this->db->get_where('users', array('email'=>$email, 'password'=>$password));
        return $query->row();
    }

    public function adminlogin($username, $password){
        $query=$this->db->get_where('admin', array('username'=>$username, 'password'=>$password));

        return $query->row();
    }

    public function createblog($title,$content,$userfile,$user_id){
        $insert_arr = [
            'title'=>$title,
            'content'=>$content,
            'image'=>$userfile,
            'user_id'=>$user_id
        ];


        $this->db->insert('post',$insert_arr);
        $insertid = $this->db->insert_id();
        return $insertid;
    }

    // public function getusername(){
    //    // $this->db->limit(1);
    //     $this->db->select('1');
    //     $this->db->from('users');
    //     $this->db->join('comments','users.id=comments.user_id');
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    public function getusername($user_id){

        $this->db->select('*');
        $this->db->from('users');
        $this->db->join('comments','users.id=comments.user_id');
        $this->db->where('user_id',$user_id);
        $query=$this->db->get();
        // return $query->result();
        return $query->row();
    }

    public function categories(){
        $query=$this->db->get('categories');
        return $query->result();
    }

    public function getsinglecategory($id){
       
    }

    public function allblog(){
        $query=$this->db->get('post');
        return $query->result();
    }

    public function getsingleblog($post_id){
        $query=$this->db->get_where('post',array('id'=>$post_id));
        return $query->row();
    }

    public function get_idpost($user_id){
        $this->db->select('*');
        $this->db->from('post');
        $this->db->where('user_id',$user_id);
        $query = $this->db->get();
        return $query->result();
    }


    public function addcomments($commentarray){
        $this->db->insert('comments',$commentarray);
        $lastid=$this->db->insert_id();
        return $lastid;
    }

    public function getcomments($post_id){
    $this->db->select('*');
    $this->db->from('comments');
    $this->db->where('post_id',$post_id);
    $query = $this->db->get();
    return $query->result();
}

    public function deletepost($id){
        $this->db->where('id',$id);
        $this->db->delete('post');
        return true;
    }

    public function editpost($id){
        $query=$this->db->get_where('post',array('id'=>$id));
        return $query->row();
    }

    public function updatepost($blog_id,$title,$content){
        $blog_array=[
            'title'=>$title,
            'content'=>$content
        ];
        $this->db->where('id',$blog_id);
        return $this->db->update('post',$blog_array);
    }





}