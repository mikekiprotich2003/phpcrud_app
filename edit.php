<?php
include('dbconnection.php');

if(!isset($_GET['editid'])) {
    echo "Invalid request";
    exit;
}
$eid = intval($_GET['editid']);

if(isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contno = $_POST['contactno'];
    $email = $_POST['email'];
    $add = $_POST['address'];

    $stmt = $mysqli->prepare("UPDATE tblusers SET FirstName=?, LastName=?, MobileNumber=?, Email=?, Address=? WHERE ID=?");
    $stmt->bind_param("sssssi", $fname, $lname, $contno, $email, $add, $eid);

    if($stmt->execute()) {
        echo "<script>alert('You have successfully updated the data');</script>";
        echo "<script type='text/javascript'> document.location ='index.php'; </script>";
        exit;
    } else {
        echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
    $stmt->close();
}

$stmt = $mysqli->prepare("SELECT FirstName, LastName, MobileNumber, Email, Address FROM tblusers WHERE ID = ?");
$stmt->bind_param("i", $eid);
$stmt->execute();
$stmt->bind_result($fname, $lname, $mobile, $email, $address);
$stmt->fetch();
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Update User</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"></head>
<body>
<div class="container mt-4">
  <h2>Update</h2>
  <form method="POST">
    <div class="form-row">
      <div class="form-group col-md-6">
        <input name="fname" value="<?php echo htmlspecialchars($fname);?>" class="form-control" required>
      </div>
      <div class="form-group col-md-6">
        <input name="lname" value="<?php echo htmlspecialchars($lname);?>" class="form-control" required>
      </div>
    </div>
    <div class="form-group">
      <input name="contactno" value="<?php echo htmlspecialchars($mobile);?>" class="form-control" maxlength="15" pattern="[0-9]+" required>
    </div>
    <div class="form-group">
      <input name="email" value="<?php echo htmlspecialchars($email);?>" type="email" class="form-control" required>
    </div>
    <div class="form-group">
      <textarea name="address" class="form-control" required><?php echo htmlspecialchars($address);?></textarea>
    </div>
    <button name="submit" class="btn btn-success">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>
</body>
</html>