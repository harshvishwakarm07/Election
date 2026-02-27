<?php 
 $conn=mysqli_connect("localhost","root","","election") or die(mysqli_error($conn));
 $query= "SELECT * FROM registar";
 $result=mysqli_query($conn,$query) or die(mysqli_error($conn));
$sql= "SELECT * FROM election";
 $ans=mysqli_query($conn,$sql) or die(mysqli_error($conn));
 $rows=mysqli_fetch_assoc($ans)   
 
?>
<!doctype html>
<html lang="en">
  <head>
    <title>viwe voters</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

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
        <a class="nav_a" href="./admin_add_election.php">Add Election</a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="./add_candidate.php">Add Candidate</a>
      </li>
      <li class="nav_li">
        <a class="nav_a" href="./view_results.php">View Results</a>
      </li>
      
      <li class="nav_li">
        <a class="nav_a" href="./view_voters.php">View Voters</a>
      </li>
      
      <li class="nav_li">
        <a class="nav_a" href="logout.php">Logout</a>
      </li>
  </div>
</nav>
    </header>
      <!-- Navbar -->
      <section id="banner">
          <div class="container">
              <div class="row ">
                  <div class="cal-md-6 text-center  ">
                      <h1 class="bannerh1 text-center">view voters </h1>
                    </div>
                </div>
            </div>
        </section>

        <div class="box">
        <table class="table">
  <thead>
    <tr>
       <h1 class="text-center m-4"><?php echo $rows['name'];?></h1><?php ?>
      <th scope="col">Voterid</th>
      <th scope="col">Name</th>
      <th scope="col">Dob</th>
      <th scope="col">Address</th>
      <th scope="col">Gendar</th>
      <th scope="col">Gmail</th>
      <th scope="col">city</th>
      <th scope="col">stutas</th>
      <th scope="col">Approve  Rejected</th>   
    </tr>
  </thead>
  <?php 
     while($row=mysqli_fetch_assoc($result)) {
  ?>
  <tbody class="p-3">
    <tr>
      <th scope="row"><?php echo $row['voterid'];?></th>
      <td><?php echo $row['name'];?></td>
      <td><?php echo $row['dob'];?></td>
      <td><?php echo $row['address'];?></td>
      <td><?php echo $row['gendar'];?></td>
      <td><?php echo $row['gmail'];?></td>
      <td><?php echo $row['city'];?></td>
      <td><?php echo $row['stutas'];?></td>
      <form action="" method="post">
        <?php 
       if(isset($_POST['submit'])){
          $voterid=$_POST['voterid'];
         $update="UPDATE registar SET stutas ='Approve' WHERE voterid='$voterid'"; 
         $upans=mysqli_query($conn,$update) or die(mysqli_error($conn));
        }
        // if(isset($_POST['delete'])){
        //   $voterid=$_POST['voterid'];
        //  $deldate="DELETE FROM registar WHERE voterid='$voterid'"; 
        //  $deleteans=mysqli_query($conn,$deldate) or die(mysqli_error($conn));
        // }
        ?>
      <td>
        <input type="hidden" name="voterid" value="<?php echo $row['voterid']; ?>">
        <button type="submit"  name="submit"  class="btn btn-success">Approve</button>
        <!-- <button type="button"  name="delete"  class="btn btn-danger">Rejected</button> -->
      </td>
    </form>
    </tr>
  </tbody>
  <?php 
            } 
               ?>
</table>
        </div>
  

      <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  <script>
   $(document).ready(function(){
     $("#hide").click(function(){
    $("td").hide();
  });
});
  </script> 
  </body>
</html>