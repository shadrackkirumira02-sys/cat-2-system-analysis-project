<?php
$conn = new mysqli("localhost", "root", "", "university");

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        button { padding: 5px 10px; }
    </style>
</head>
<body>

<h2>Student Applications</h2>

<table>
<tr>
    <th>ID</th>
    <th>Reg No</th>
    <th>Name</th>
    <th>Course</th>
    <th>Results</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()) { ?>
<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['reg_no']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['course']; ?></td>

    <td>
        <a href="uploads/<?php echo $row['results']; ?>" target="_blank">View</a>
    </td>

    <td><?php echo $row['status']; ?></td>

    <td>
        <a href="approve.php?id=<?php echo $row['id']; ?>">
            <button>Approve</button>
        </a>
        <a href="reject.php?id=<?php echo $row['id']; ?>">
            <button>Reject</button>
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>