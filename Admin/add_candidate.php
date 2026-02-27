<?php 
$conn = mysqli_connect("localhost", "root", "", "election") or die(mysqli_error($conn));
if (isset($_POST["submit"])) {
    $election = $_POST['election'];
    $name = $_POST['name'];
    $party = $_POST['party'];
    $mo = $_POST['mo'];
    $pic = $_FILES['photo']['name'];
    move_uploaded_file($_FILES['photo']['tmp_name'], "C:\wamp\www\Election\candidateimg\ ".$pic);
    $sql = "INSERT INTO candidate(ename, name, party, mo, photo) VALUES('{$election}', '{$name}', '{$party}', '{$mo}', '{$pic}')";
    mysqli_query($conn, $sql) or die(mysqli_error($conn));
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Add candidate</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>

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
        <a class="nav_a" href="view_results.php">View Results</a>
      </li>
      
      <li class="nav_li">
        <a class="nav_a" href="view_voters.php">View Voters</a>
      </li>
      
      <li class="nav_li">
        <a class="nav_a" href="logout.php">Logout</a>
      </li>
  </div>
</nav>
    </header> 
    <section id="banner">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center">
                    <h1 class="bannerh1">Online voting system</h1>
                    <p>Online voting systems are software platforms used to conduct votes and elections. As a digital platform, they eliminate the need for paper votes or gathering in person.</p>
                </div>
                <div class="rounded float-right">
                    <img src="./img/img1.png" alt="">
                </div>
            </div>
        </div>
    </section>
    <section><center>

        <div class="container mt-4">
            <h1 class="text-center mb-4">Add Candidate</h1>
            <form action="add_candidate.php" method="POST" enctype="multipart/form-data">
                <div class="form-group col-md-4">
                    <?php
                    $query = "SELECT * FROM election";
                    $result = mysqli_query($conn, $query);
                    if (mysqli_num_rows($result) > 0) { ?>
                        <select name="election" class="form-control">
                            <option value="">Select Election</option>
                            <?php while ($row = mysqli_fetch_array($result)) { ?>
                                <option value="<?php echo $row['name'];?>"><?php echo $row['name']; ?></option>
                                <?php } ?>
                            </select>
                            <?php } ?>
                        </div>
                        <div class="form-group col-md-4">
                            <input type="text" name="name" class="form-control" placeholder="Candidate Name">
                        </div>
                        <div class="form-group col-md-4">
                            <input type="text" name="party" class="form-control" placeholder="Party Name">
                        </div>
                        <div class="form-group col-md-4">
                            <input type="number" name="mo" class="form-control" placeholder="Mobile Number">
                        </div>
                        <div class="form-group col-md-4">
                            <input type="file" name="photo" accept="image/png, image/jpeg" class="form-control">
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary m-4">Submit</button>
                    </form>
                </div>
            </center>
            </section>
            <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>
</html>
