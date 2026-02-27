<?php
$conn = mysqli_connect("localhost", "root", "", "election") or die(mysqli_error($conn));
if (isset($_POST["submit"])) {
  $name = $_POST['name'];
  $dob = $_POST['dob'];
  $voterid = $_POST['voterid'];
  $address = $_POST['address'];
  $gendar = $_POST['gendar'];
  $email = $_POST['email'];
  $city = $_POST['city'];
  $password = $_POST['password'];
  $cpass = $_POST['cpass'];
  $photo = $_FILES['photo']['name'];
  move_uploaded_file($_FILES['photo']['tmp_name'], "C:\wamp64\www\Election\Registarimg " . $photo);
  $sql = "INSERT INTO registar(name,dob,voterid,address,gendar,gmail,city,password,cpassword,photo,stutas,vote)VALUES('{$name}','{$dob}','{$voterid}','{$address}','{$gendar}','{$email}','{$city}','{$password}','{$cpass}','{$photo}','Panding','notvoted')";
  $result = mysqli_query($conn, $sql) or die(mysqli_error($conn));
  header("location:Login.php");
}
?>
<!doctype html>
<html lang="en">

<head>
  <title>Registration</title>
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
  <!-- google font  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- google font  -->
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
          <li class="nav_li ">
            <a class="nav_a" href="index.php">Home <span class="sr-only"></span></a>
          </li>
          <!-- <li class="nav_li">
        <a class="nav_a" href="Login.php">User</a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="#">Admine</a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="#">About</a> 
       </li> -->
      </div>
    </nav>
  </header>
  <!-- Navbar -->
   
  <!-- <section>
    <div class="container ">
      <div class="row d-flex text-center ">
        <div class="row  d-flex align-items-end justify-content-center mt-4 rounded col-md-12" id="banner">
           
          <img src="./img/wired-flat-245-edit-document.gif" class="col-md-4 ml-8" alt=""><br>
          <h4 class="bannerh1 text-center col-md-6">Online Election  Registration </h4>
          <div class=" d-flex justify-content-center ">
            <center>
            <div class="contaner mt-4 card col-md-6 ">
              <h1 class="text-center m-4 p-4 text-dark">User Registration</h1>
              <form action="register.php" method="post" enctype="multipart/form-data">
                <div class="row g-3 m-4">
                  <input type="text" class="form-control col-md-10 " name="voterid" placeholder="voter ID " required>
                  <input type="email" class="form-control col-md-10 mt-4 " id="inputstate" name="email" placeholder="Email" required>
                  <input type="text" class="form-control col-md-10 mt-4 " name="name" placeholder="Name" required>
                  <select id="inputState" class="form-control col-md-10 mt-4" placeholder="Gendar" name="gendar" required>
                    <option selected>Gendar</option>
                    <option>Mail</option>
                    <option>Femail</option>
                  </select>
                  <input type="date" class="form-control  col-md-10 mt-4 " name="dob" placeholder="DOB" required>
                  <input type="text" class="form-control col-md-10 mt-4 " id="inputAddress" name="address" placeholder="Address" required>
                  <input type="text" class="form-control col-md-10 mt-4 " id="inputcity" name="city" placeholder="city" required>
                  <input type="password" class="form-control col-md-10 mt-4 " id="inputPassword4" name="password" placeholder="Password"required>
                  <input type="password" class="form-control col-md-10 mt-4 " id="inputPassword4" name="cpass"  placeholder="Confirm Password" required>
                  <input type="file" name="photo" accept="image/png, image/jpeg" class="form-control col-md-10 mt-4">
                  <div class="text-center">
                    <button type="submit" class="votingbtn   m-4 pl-4 pr-4" name="submit">Registration</button>
                  </div>
                </div>
              </div>
            </form> 
          </center>
            </div>
          </div> 
        </div>
      </center>
  </section>
    -->
  <section id="banner">
    <center>
      <div class="row contaner mt-4 card col-md-6 ">
        <h1 class="text-center mb-4 p-4 text-dark">User Registration</h1>
        <form action="register.php" method="post" enctype="multipart/form-data">
          <div class="row col-md-8 ">
            <input type="text" class="form-control" name="voterid" placeholder="voter ID " required>
            <input type="email" class="form-control mt-4" id="inputstate" name="email" placeholder="Email" required>
            <div class="col">
            </div>
          </div>
          <div class="row g-3 m-4">
            <div class="col">
              <input type="text" class="form-control" name="name" placeholder="Name" required>

            </div>
            <div class="col">
              <select id="inputState" class="form-control" placeholder="Gendar" name="gendar" required>
                <option selected>Gendar</option>
                <option>Mail</option>
                <option>Femail</option>
              </select>
            </div>
            <div class="col">
              <input type="date" class="form-control" name="dob" placeholder="DOB" required>


            </div>
          </div>

          <div class="row g-3 m-4">
            <div class="col">
              <input type="text" class="form-control" id="inputAddress" name="address" placeholder="Address" required>
            </div>


            <div class="col">
              <input type="text" class="form-control" id="inputcity" name="city" placeholder="city" required>
            </div>
          </div>

          <div class="row g-3 m-4  ">
            <div class="col">
              <input type="password" class="form-control" id="inputPassword4" name="password" placeholder="Password"
                required>
            </div>
            <div class="col">
              <input type="password" class="form-control" id="inputPassword4" name="cpass"
                placeholder="Confirm Password" required>
            </div>
            <div class="col">
              <input type="file" name="photo" accept="image/png, image/jpeg" class="form-control">
            </div>
          </div>

          <button type="submit" class="votingbtn   m-4 pl-4 pr-4" name="submit">Registration</button>
      </div>
      </form>
      </div>
    </center>
  </section>
  </section>
  <!-- Navbar -->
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
  <script>
  </script>
</body>

</html>