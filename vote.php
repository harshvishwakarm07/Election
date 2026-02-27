<?php 
session_start();
$conn = mysqli_connect("localhost", "root", "", "election") or die(mysqli_error($conn));

if (!isset($_SESSION["number"])) {
    $_SESSION["number"] = 0;
}


if (isset($_POST["submit"])) {
    if (isset($_POST["candidate_id"])) {
        $candidate_id = $_POST["candidate_id"];
        $_SESSION["number"]++;
        $number = $_SESSION["number"];
        $sql = "UPDATE candidate SET vote = vote + 1 WHERE id = $candidate_id";
        mysqli_query($conn, $sql) or die(mysqli_error($conn));
        $updateVoter = "UPDATE registar SET vote = 'voted' WHERE voterid = '$voterid'";
        mysqli_query($conn, $updateVoter) or die(mysqli_error($conn));
        header("location:index.php");
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <title>Vote</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <!-- logo -->
    <link rel="icon" href="./img/vote-svgrepo-com.svg" type="image/icon type">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <!-- css -->
    <link rel="stylesheet" href="./css/style.css">
    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navbar -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark">
            <a class="navbar-brand" href="#">Go vote</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav_li">
                        <a class="nav_a" href="#">Home</a>
                    </li>
                    <li class="nav_li">
                        <a class="nav_a" href="Login.php">User</a>
                    </li>
                    <li class="nav_li">
                        <a class="nav_a" href="#">Admin</a>
                    </li>
                    <li class="nav_li">
                        <a class="nav_a" href="#">About</a>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    <!-- Navbar -->
    <!-- Banner -->
    <!-- <section id="banner">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center">
                    <h1 class="bannerh1">Vote a candidate</h1>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Banner -->
    <!-- Voting Section -->
    <section id="banner">
        <div class=" text-center">
            <h1 class="m-4 ">Vote Your Candidate</h1>
        </div>
        <div class="container card">
            <div class="row card m-4 text-center bg-white">
                <table class="table ">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Party</th>
                            <th>Vote</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $query = "SELECT * FROM candidate";
                        $ans = mysqli_query($conn, $query) or die(mysqli_error($conn));
                        while ($row = mysqli_fetch_assoc($ans)){ ?>
                            <tr class="p-4">
                                <td class="card ml-4 "  height="90px" width="100px">
                                    <img class="" src="./candidateimg/<?php echo $row['photo'];?>"></td>
                                    <td class="p-4"><?php echo $row['name'];?></td>
                                <td class="p-4"><?php echo $row['party'];?></td>
                                <td>
                                    <form action="" method="post">
                                        <input type="hidden" name="candidate_id" value="<?php echo $row['id'];?>">
                                        <button type="submit" name="submit" class="btn btn-success p-4">Vote</button>
                                        </form>
                                </td>
                            </tr>
                        <?php }  ?>
                    </tbody>
                </table>
             </div>
        </div>
    </section>
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
</body>
</html>