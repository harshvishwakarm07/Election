<?php
$conn= mysqli_connect("localhost","root","","election") or die(mysqli_error($conn));
 if(isset($_POST['input'])){ 
    $input =$_POST['input'];
    $sql="SELECT * FROM candidate  WHERE ename LIKE '{$input}%'";
    $result=mysqli_query($conn,$sql);
    if(mysqli_num_rows($result)>0){ 
        ?>
          <table class="table ml-5 pl-5">
  <tbody>
      <?php 
          while($row = mysqli_fetch_assoc($result)){?>
    <tr>
    <select class="form-control col-md-4" required>
    <option><?php echo $row['name']?></option>
    </select>
    </tr>
    <?php 
          }
    ?>
  </tbody>
<?php
}
else {
    echo '<h6 class="text-danger text-center mt-3">No data Found</h6>';
    
    }
     }

 
?>