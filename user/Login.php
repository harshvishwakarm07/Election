<?php
$conn=mysqli_connect("localhost","root","","election") or die(mysqli_error($conn));
if(isset($_POST["submit"])) {
   $voterid =$_POST["voterid"];
   $vpassword =$_POST["password"];
   $sql="SELECT *  FROM registar WHERE voterid='$voterid' AND password='$vpassword'";
   $result=mysqli_query($conn,$sql);
  if(mysqli_num_rows($result)> 0) {    
   while($row=mysqli_fetch_assoc($result)){
      $id=$row['voterid'];  
      $vp=$row['password'];
      $stutas=$row['stutas'];  
      $vote=$row['vote']; 

    } 
      if($stutas=="Approve"){
          if($vote=='notvote'){
              if($id==$voterid && $vpassword==$vp){ 
                  mysqli_query($conn,"UPDATE registar SET vote='voted' WHERE voterid='$voterid'");
                  header("location:election.php");
                 }
                  else{
                      echo '<script>alert("please enter carect password ");</.script>';
                      } 
           }else{
               echo '<script>alert("You are alredy '.$vote.' ");</script>';
                }
        }
    else{
         echo '<script>alert("Your application is '.$stutas.' ");</script>';
       }   
   }
  else{
   echo '<script>alert(" You are not  Registar Please Registar");</script>';
 }
} 

?>
<!doctype html>
<html lang="en">
  <head>
    <title>Login</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
     <!-- logo -->
     <link rel="icon" href="./img/vote-svgrepo-com.svg" type="image/icon type">
    <!-- logo -->

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
   
      <!-- css -->
  <link rel="stylesheet" href="./css/style.css">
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
        <a class="nav_a" href="index.php">Home <span class="sr-only"></span></a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="Login.php">User</a>
      </li>
       <li class="nav_li">
        <a class="nav_a" href="Result.php">Results</a>
      </li> 
      <li class="nav_li">
        <a class="nav_a" href="register.php">Registar</a>
      </li>
  </div>
</nav>
    </header>
      <!-- Navbar -->
          <!-- -->
         <section id="login_section">
       <div class="container"><center>

         <div class="row  d-flex align-items-center mt-4 rounded col-md-12 " id="banner"> 
           <div class=" text-center col  align-items-center rounded mt-4 " >
              <h3 class=""> Welcome  to.. </h3> 
              <p>Online voting systems are software platforms use to conduct votes and election. As a digital platform,they eliminate the need to cast your votes using paper or having <br> to gather in person.</p>
              
              <img src="./img/wired-flat-56-document (1).gif" class="ml-4 col-md-6"  alt="" srcset=""><br>
              <!-- <a href="#" ><button class="votingbtn">Login</button></a>     -->
            </div>
           
              <div class="rounded float-right col" >

                <div class="contaner card mt-4 col-md-10 ">
                  <h1 class="text-center mb-4 text-dark pt-4 mt-4">User Login</h1>
                  <form  id="form" action="" method="post"><center>
                    
                    <div class="form-group col-md-10  text-center ">
                      <input type="text" id="voterid" name="voterid" class="form-control" placeholder="Voterid"  Required>
                    </div>
                    <div class="form-group col-md-10 ">
                      <input type="password" name="password" class="form-control" id="password" placeholder="Password"  Required>
                    </div> 
                    <div class="form-group col-md-10  text-center ">
                      <button type="submit" name="submit" class="btn btn-primary  col-md-8" id="submit">Login</button><br>
                    </div>
                    <div class="form-group col-md-10 text-center ">
                      <a href="for_get_password.php">forget password</a>
                      <label class="text-dark text-center p-4">New user please<a href="register.php" class=" pb-4 mb-4 " >Registar</a></label>
                    </div>
                  </center>
                </form>
              </div>
            </div>   
          </div>
        </center>
      </div>
    </section>
    <!--  -->
    
    <!--Login  -->
    <!-- <section id="banner"><center>
      <div class="contaner card mt-4 col-md-4 ">
        <h1 class="text-center mb-4 text-dark p-4">User Login</h1>
        <form  id="form" action="" method="post">
                         <div class="form-group col-md-8 ">
                             <input type="text" id="voterid" name="voterid" class="form-control" placeholder="Voterid" Required>
                             </div>
                             <div class="form-group col-md-8">
                             <input type="password" name="password" class="form-control" id="password" placeholder="Password" Required>
                             </div>   
                             <button type="submit" name="submit" class="btn btn-primary m-4 col-md-6 " id="submit">Login</button><br>
                             <a href="">forget password</a>
                            <label class="text-dark p-4"> New user please<a href="register.php" class=" pb-4 mb-4 " >Registar</a></label>
                            </form>
                          </div>
        </div>
    </center>
    </section> -->
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>