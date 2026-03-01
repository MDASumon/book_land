<?php
   include("function.php");
   $objbookadmin = new booklist();

   if(isset($_GET['id'])){
       $id = $_GET['id'];
       $book = $objbookadmin->display_data_by_id($id);
   }
?>

<!doctype html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net">
    <title>Book Details</title>
</head>
<body class="bg-light">
    <div class="container my-5">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px; margin:auto;">
            <h1 class="text-center mb-4" style="max-width: 600px; margin:auto;">Details The Book</h1>
            
            <div class="text-center mb-4">
                <!-- বড় করে ইমেজ দেখানোর জন্য -->
                <img src="upload/<?php echo $book['book_img']; ?>" class="img-fluid rounded shadow" style="max-height: 400px;">
            </div>

            <div class="details-text px-3">
                <h2 class="text-success">Name Of The Book: <?php echo $book['book_name']; ?></h2>
                <h4 class="text-muted mt-3">Writer/Publication: <?php echo $book['wp']; ?></h4>
                <p class="mt-2 text-secondary small">Book_ID: #<?php echo $book['id']; ?></p>
            </div>

           
        </div>
    </div>
     <div class="mt-4 text-center" style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
                <a href="index.php" style="
        background-color: #007bff; 
        color: white; 
        padding: 12px 40px; 
        text-decoration: none; 
        display: inline-block; 
        border-radius: 8px; 
        font-size: 22px; 
        font-weight: bold;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        border: none;
        transition: 0.3s;
    ">Bookland</a>
            </div>
</body>
</html>
