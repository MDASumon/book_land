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
public function display_data_by_id($id){
    $query ="SELECT * FROM books WHERE  id= $id";
    $result = mysqli_query($this->conn, $query);
    if($result){
        return mysqli_fetch_assoc($result);
    }
    if(mysqli_query($this->conn,$query)){
    $returndata = mysqli_query($this->conn,$query);
    return $returndata;
    $studentdata = mysqli_fetch_assoc($returndata);
    return $studentdata;
    }

}
public function update_data($data){
    $std_name = $data['u_std_name'];
    $std_wp =$data['u_std_wp'];
    $idno=$data['std_id'];
    $std_img = $_FILES['u_std_img']['name'];
    $tmp_name =$_FILES['u_std_img']['tmp_name'];

    $query = "UPDATE books SET book_name='$std_name', wp='$std_wp', book_img='$std_img' WHERE id=$idno";
    if(mysqli_query($this->conn, $query)){
        move_uploaded_file($tmp_name, 'upload/'.$std_img);
        return"Information Updated Successfully";
    }

}



}



?>