<?php
$conn = mysqli_connect("localhost", "root", "", "election") or die(mysqli_error($conn));
?>
<!doctype html>
<html lang="en">

<head>
  <title>Election</title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <!-- logo -->
  <link rel="icon" href="./img/vote-svgrepo-com.svg" type="image/icon type">
  <!-- logo -->

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">

  <!-- css -->
  <link rel="stylesheet" href="./css/style.css">
  <!-- css -->
  <!-- Google fonts  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
  <!-- Google fonts  -->
</head>

<body>
  <!-- Navbar -->
  <header>
    <nav class="navbar navbar-expand-lg navbar-dark ">
      <a class="navbar-brand" href="#">Go vote</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav_li">
            <a class="nav_a" href="Login.php">User</a>
          </li>
          <li class="nav_li">
            <a class="nav_a" href="election.php">Election</a>
          </li>
          <li class="nav_li">
            <a class="nav_a" href="#">Logout</a>
          </li>
      </div>
    </nav>
  </header>
  <!-- Navbar -->
  <!--  -->
  <!-- <section id="banner">
       <div class="container">
        <div class="row ">
        <div class="rounded float-right">
            <img src="./img/election (2).PNG"  class="" alt="" srcset="" style="margin-left:0;"   width="500px" height="400px">
          </div>
          <div class="cal-md-6 text-center  ">
                <h1 class="bannerh1">Select your Election</h1>  
          </div>
        </div>
      </div>
    </section> -->
  <!--  -->

  <!--Login  -->
  <section id="banner"><center>
             <div class="contaner mt-4 card col-md-4 ">

              <pre>  <h1 class="text-center mb-4 text-dark p-4"> Select Election</h1></pre>
                  <form action="vote.php" method="post">
                  <div class="form-group col-md-8 ">
                                  <?php 
                            $query= "SELECT * FROM election";
                            $result=mysqli_query($conn,$query);
                            if(mysqli_num_rows($result)> 0){?>  
                               <select  class="form-control" required><option>Election</option>
                             <?php while($row=mysqli_fetch_array($result)){ ?>
                                        <option value="" name="election"><?php echo $row["name"];?></option>;                                       
                                        <?php }?>
                                                </select>
                                                <?php }
                                                
                                           ?> 
                             </div>
                             <button type="submit" name="send" class="btn btn-primary m-4">Submit</button><br>
                            </div>
            </form>
        </div>
    </center>
    </section>>
  <!-- Optional JavaScript -->
  <!-- jQuery first, then Popper.js, then Bootstrap JS -->
  <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
    integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
    crossorigin="anonymous"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
    crossorigin="anonymous"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
    crossorigin="anonymous"></script>
</body>
</html>