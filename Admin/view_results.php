<?php 
 
 $conn=mysqli_connect("localhost","root","","election") or die(mysqli_error($conn));
 $query= "SELECT * FROM candidate";
 $result=mysqli_query($conn,$query) or die(mysqli_error($conn));
  
?>
<!doctype html>
<html lang="en">
  <head>
    <title>view result</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
     <!-- logo -->
     <link rel="icon" href="./img/vote-svgrepo-com.svg" type="image/icon type">
    <!-- logo -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
   
      <!-- css -->
  <link rel="stylesheet" href="../css/style.css">
  <!-- css -->
        <!-- Google fonts  -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <!-- Google fonts  -->
</head>
  <body>
         <!-- Navbar -->
         <header>
        <nav class="navbar navbar-expand-lg navbar-dark ">
  <a class="navbar-brand" href="#">Go vote</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav ml-auto">
      <li class="nav_li ">
        <a class="nav_a" href="#">Home <span class="sr-only"></span></a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="Login.php">User</a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="#">Admine</a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="#">About</a>
      </li>
  </div>
</nav>
    </header>
      <!-- Navbar -->
         <!--  -->
         <!-- <section id="banner">
       <div class="container">
        <div class="row">
          <div class="cal-md-6 text-center ">
                <h1 class="bannerh1">vote a candidate </h1>
          </div>
          <div class="rounded">
            <img src="./img/Box.png" class=" " alt="" srcset="" height="300px">
        </div>
    </div>
</div>
</section> -->
<!--  -->
<section>
    <div class="cal-md-6 text-center ">
        <h1 class="m-4 ">view result </h1>
    </div>
    <div class="container">
        <div class="row m-4 text-center  ">
        <table class="table">
  <thead>
    <tr>
       <h1 class="text-center "></h1>
      <th >Photo</th>
      <th >name</th>
      <th >party</th>
      <th >Election Name</th>
      <th >vote</th>
    </tr>
  </thead>
 <?php while($row=mysqli_fetch_array($result)){
  ?>
    <tbody>
    <tr class="">
      <td class="card ml-6 " height="100px" width="100px"> <img src="../candidateimg/<?php echo $row['photo'];?>"></td>
      <td><?php echo $row['name'];?></td>
      <td><?php echo $row['party'];?></td>
      <td><?php echo $row['ename'];?></td>
      <td><?php echo $row['vote'];?></td>
      <?php
    }?>

  </tr>
  </tbody>
  </table>
        </div>
     </div>
           
    </section>
       <!--Login  -->

<!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>