<?php
include('dbconnection.php');
if(!isset($_GET['viewid'])) {
    echo "Invalid request";
    exit;
}
$vid = intval($_GET['viewid']);
$stmt = $mysqli->prepare("SELECT FirstName, LastName, Email, MobileNumber, Address, CreationDate FROM tblusers WHERE ID = ?");
$stmt->bind_param("i", $vid);
$stmt->execute();
$stmt->bind_result($fname, $lname, $email, $mobile, $address, $created);
$stmt->fetch();
$stmt->close();
?>
<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>User Details</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"></head>
<body>
<div class="container mt-4">
  <h2>User Details</h2>
  <table class="table table-bordered">
    <tr><th>First Name</th><td><?php echo htmlspecialchars($fname); ?></td>
        <th>Last Name</th><td><?php echo htmlspecialchars($lname); ?></td></tr>
    <tr><th>Email</th><td><?php echo htmlspecialchars($email); ?></td>
        <th>Mobile Number</th><td><?php echo htmlspecialchars($mobile); ?></td></tr>
    <tr><th>Address</th><td><?php echo nl2br(htmlspecialchars($address)); ?></td>
        <th>Creation Date</th><td><?php echo htmlspecialchars($created); ?></td></tr>
  </table>
  <a class="btn btn-secondary" href="index.php">Back</a>
</div>
</body>
</html>