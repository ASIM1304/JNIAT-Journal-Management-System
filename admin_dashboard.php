

<?php
session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
    exit();
}

include("db_connect.php");

$authors = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM authors"));
$reviewers = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM reviewers"));
$editors = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM editors"));
?>

<!DOCTYPE html>
<html>
<head>
<title>JNIAT Admin Dashboard</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
    padding:20px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

h1{
    color:#003366;
}

.logout{
    background:red;
    color:white;
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
}

.cards{
    display:flex;
    gap:20px;
    margin-bottom:30px;
    flex-wrap:wrap;
}

.card{
    background:#003366;
    color:white;
    padding:20px;
    width:250px;
    text-align:center;
    border-radius:10px;
}

.card h2{
    font-size:35px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

table,th,td{
    border:1px solid #ddd;
}

th{
    background:#003366;
    color:white;
    padding:10px;
}

td{
    padding:8px;
    text-align:center;
}

.section-title{
    margin:20px 0 10px;
    color:#003366;
}
</style>

</head>
<body>

<div class="header">
    <h1>JNIAT Admin Dashboard</h1>

    <a href="logout.php" class="logout">
        Logout
    </a>
</div>

<div class="cards">

    <div class="card">
        <h2><?php echo $authors; ?></h2>
        <p>Total Authors</p>
    </div>

    <div class="card">
        <h2><?php echo $reviewers; ?></h2>
        <p>Total Reviews</p>
    </div>

    <div class="card">
        <h2><?php echo $editors; ?></h2>
        <p>Total Decisions</p>
    </div>

</div>

<h2 class="section-title">Authors List</h2>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Paper Title</th>
<th>Domain</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM authors");

while($row = mysqli_fetch_assoc($result))
{
echo "<tr>
<td>".$row['author_id']."</td>
<td>".$row['author_name']."</td>
<td>".$row['email']."</td>
<td>".$row['paper_title']."</td>
<td>".$row['domain']."</td>
</tr>";
}
?>
</table>

</body>
</html>

	