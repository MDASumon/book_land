<?php
class booklist{
private $conn;
public function __construct()
{
    $dbhost = 'localhost';
    $dbuser = 'root';
    $dbpass = "";
    $dbname = 'booklist_db';
    $this->conn=mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);
    if(!$this->conn){
        die("Database Connection Error");
    }
}
public function add_data($data){
    $std_name = $data['std_name'];
    $std_wp =$data['std_wp'];
    $std_img =$_FILES['std_img']['name'];
    $tmp_name = $_FILES['std_img']['tmp_name'];
   $query = "INSERT INTO books (book_name, wp, book_img) VALUES ('$std_name', '$std_wp', '$std_img')";
    if(mysqli_query($this->conn,$query)){
        move_uploaded_file($tmp_name,'upload/'.$std_img);
        return "Information Added Successfully";
    }


}
public function display_data(){
    $query ="SELECT * FROM BOOKS";
    if(mysqli_query($this->conn,$query)){
    $returndata = mysqli_query($this->conn,$query);
    return $returndata;
    }

}
}



?>