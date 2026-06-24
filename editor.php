
<?php
include("db_connect.php");

if(isset($_POST['submit']))
{
    $editor_name = $_POST['editor_name'];
    $paper_title = $_POST['paper_title'];
    $reviewer_recommendation = $_POST['reviewer_recommendation'];
    $final_decision = $_POST['final_decision'];
    $remarks = $_POST['remarks'];

    $sql = "INSERT INTO editors
    (editor_name,paper_title,reviewer_recommendation,final_decision,remarks)
    VALUES
    ('$editor_name','$paper_title','$reviewer_recommendation','$final_decision','$remarks')";

    if($conn->query($sql)==TRUE)
    {
        echo "<script>alert('Decision Submitted Successfully');</script>";
    }
    else
    {
        echo "<script>alert('Error Occurred');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>JNIAT - Editor Module</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:#f4f4f4;
}

header{
    background:#003366;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
}

nav ul{
    list-style:none;
    display:flex;
}

nav ul li{
    margin-left:20px;
}

nav ul li a{
    color:white;
    text-decoration:none;
}

.container{
    width:80%;
    max-width:700px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:10px;
}

h2{
    text-align:center;
    color:#003366;
    margin-bottom:20px;
}

.form-group{
    margin-bottom:15px;
}

label{
    display:block;
    margin-bottom:5px;
}

input,
select,
textarea{
    width:100%;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

.btn{
    width:100%;
    padding:12px;
    background:#003366;
    color:white;
    border:none;
    cursor:pointer;
}

footer{
    background:#003366;
    color:white;
    text-align:center;
    padding:15px;
    margin-top:20px;
}
</style>

</head>
<body>

<header>
<h1>JNIAT</h1>

<nav>
<ul>
<li><a href="index.php">Home</a></li>
<li><a href="about.php">About</a></li>
<li><a href="services.php">Services</a></li>
<li><a href="author.php">Author</a></li>
<li><a href="reviewer.php">Reviewer</a></li>
<li><a href="editor.php">Editor</a></li>
<li><a href="contact.php">Contact</a></li>
<li><a href="login.php">Login</a></li>
</ul>
</nav>
</header>

<div class="container">

<h2>Editor Decision Form</h2>

<form method="POST">

<div class="form-group">
<label>Editor Name</label>
<input type="text" name="editor_name" required>
</div>

<div class="form-group">
<label>Paper Title</label>
<input type="text" name="paper_title" required>
</div>

<div class="form-group">
<label>Reviewer Recommendation</label>
<select name="reviewer_recommendation" required>
<option value="">Select Recommendation</option>
<option>Accepted</option>
<option>Minor Revision</option>
<option>Major Revision</option>
<option>Rejected</option>
</select>
</div>

<div class="form-group">
<label>Final Decision</label>
<select name="final_decision" required>
<option value="">Select Decision</option>
<option>Approve for Publication</option>
<option>Request Revision</option>
<option>Reject Paper</option>
</select>
</div>

<div class="form-group">
<label>Editor Remarks</label>
<textarea name="remarks" rows="5"></textarea>
</div>

<button type="submit" name="submit" class="btn">
Submit Decision
</button>

</form>

</div>

<footer>
<p>© 2026 JNIAT Journal Management System</p>
</footer>

</body>
</html>

