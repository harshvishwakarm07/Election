<?php 
$con=mysqli_connect("localhost","root","","election")or die(mysqli_error($con));
if(isset($_POST['submit'])){
    $voterid=$_POST['voterid'];
    $vpassword=$_POST['password'];
    $cpass=$_POST['cpass'];
    $sql="SELECT *  FROM registar WHERE voterid='$voterid' AND password='$vpassword'";
    $result= mysqli_query($con,$sql)or die(mysqli_error($con));
    while($row=mysqli_fetch_assoc($result)){
//         echo $row['photo'].'<br>';
//         echo $row['name'].'<br>';
//         echo $row['dob'].'<br>';
//         echo $row['address'].'<br>';
//         echo $row['gendar'].'<br>';
//         echo $row['gmail'].'<br>';
//         echo $row['city'].'<br>';
//         echo $row['vote'].'<br>';
//     }
    
// }
?>
<!doctype html>
<html lang="en">
  <head>
    <title>Informetion</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
  </head>
  <body>
      <div class="card col-md-8">
  
      <img src="./Registarimg/<?php echo $row['photo'];?>" alt="" srcset="" class="col-md-2">
      <?php echo $row['name'].'<br>';
        echo $row['dob'].'<br>';
        echo $row['address'].'<br>';
        echo $row['gendar'].'<br>';
        echo $row['gmail'].'<br>';
        echo $row['city'].'<br>';
        echo $row['vote'].'<br>';
    }
    
}
?>
</div>

      
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
  </body>
</html>