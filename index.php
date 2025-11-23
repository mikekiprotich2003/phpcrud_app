<?php
include('dbconnection.php');

if (isset($_GET['delid'])) {
    $rid = intval($_GET['delid']);
    $stmt = $mysqli->prepare("DELETE FROM tblusers WHERE ID = ?");
    $stmt->bind_param("i", $rid);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Data deleted');</script>";
    echo "<script>window.location.href = 'index.php'</script>";
    exit;
}

$result = $mysqli->query("SELECT * FROM tblusers ORDER BY ID DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>User Management</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>User Management</h2>
    <a href="insert.php" class="btn btn-secondary">Add New User</a>
  </div>

  <table class="table table-striped table-bordered">
    <thead>
      <tr>
        <th>#</th><th>Name</th><th>Email</th><th>Mobile</th><th>Created</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
<?php
$cnt = 1;
if($result->num_rows > 0) {
  while($row = $result->fetch_assoc()){
    echo "<tr>";
    echo "<td>" . $cnt . "</td>";
    echo "<td>" . htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) . "</td>";
    echo "<td>" . htmlspecialchars($row['Email']) . "</td>";
    echo "<td>" . htmlspecialchars($row['MobileNumber']) . "</td>";
    echo "<td>" . $row['CreationDate'] . "</td>";
    echo "<td>
            <a class='btn btn-sm btn-info' href='read.php?viewid=" . $row['ID'] . "'>View</a>
            <a class='btn btn-sm btn-warning' href='edit.php?editid=" . $row['ID'] . "'>Edit</a>
            <a class='btn btn-sm btn-danger' href='index.php?delid=" . $row['ID'] . "' onclick="return confirm('Do you really want to Delete ?');">Delete</a>
          </td>";
    echo "</tr>";
    $cnt++;
  }
} else {
  echo "<tr><td colspan='6' class='text-center text-danger'>No Record Found</td></tr>";
}
?>
    </tbody>
  </table>
</div>
</body>
</html>