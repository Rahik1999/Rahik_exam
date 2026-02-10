<?php
   class Myconnet{
    private $db_connect;
    
     public function __construct(){
        $host='localhost';
        $username='root';
        $pass="";
        $dbname="blog";
   
    $this->db_connect= mysqli_connect($host,$username,$pass,$dbname);
     
     
  
     if(!$this->db_connect){
        echo "connection error";
     }
      
    }

    
    public function add_data($data){
        $title=$data['title'];
        $details=$data['details']; 
        $image=$_FILES['img']['name'];
        $tmp_name=$_FILES['img']['tmp_name'];
        $query= "INSERT INTO students('name','roll','image') VALUE ('$title',$details,'$img')";
    
    if(mysqli_query($this->db_connect,$query)){ 
        move_uploaded_file($tmp_name,'upload/'.$img);
        return "Information Added Successfully";
        }
    }
  
  }
?>
