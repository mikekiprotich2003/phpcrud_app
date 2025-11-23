<?php
include('dbconnection.php');

if(isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $contno = $_POST['contactno'];
    $email = $_POST['email'];
    $add = $_POST['address'];

    $stmt = $mysqli->prepare("INSERT INTO tblusers (FirstName, LastName, MobileNumber, Email, Address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $fname, $lname, $contno, $email, $add);

    if($stmt->execute()) {
        echo "<script>alert('You have successfully inserted the data');</script>";
        echo "<script type='text/javascript'> document.location ='index.php'; </script>";
        exit;
    } else {
        echo "<script>alert('Something Went Wrong. Please try again');</script>";
    }
    $stmt->close();
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Insert User</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h2>Fill Data</h2>
  <form method="POST">
    <div class="form-row">
      <div class="form-group col-md-6">
        <input name="fname" class="form-control" placeholder="First Name" required>
      </div>
      <div class="form-group col-md-6">
        <input name="lname" class="form-control" placeholder="Last Name" required>
      </div>
    </div>
    <div class="form-group">
      <input name="contactno" class="form-control" placeholder="Mobile Number" maxlength="15" pattern="[0-9]+" required>
    </div>
    <div class="form-group">
      <input name="email" type="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="form-group">
      <textarea name="address" class="form-control" placeholder="Address" required></textarea>
    </div>
    <button name="submit" class="btn btn-success">Submit</button>
    <a href="index.php" class="btn btn-secondary">View Records</a>
  </form>
</div>
</body>
</html>