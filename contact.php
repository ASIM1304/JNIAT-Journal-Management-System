
<?php
include("db_connect.php");

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contacts
    (name,email,subject,message)
    VALUES
    ('$name','$email','$subject','$message')";

    if($conn->query($sql)==TRUE)
    {
        echo "<script>alert('Message Sent Successfully');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>JNIAT - Contact Us</title>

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

.contact-info{
    margin-top:30px;
    text-align:center;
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

<h2>Contact Us</h2>

<form method="POST">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="form-group">
<label>Subject</label>
<input type="text" name="subject" required>
</div>

<div class="form-group">
<label>Message</label>
<textarea name="message" rows="5"></textarea>
</div>

<button type="submit" name="submit" class="btn">
Send Message
</button>

</form>

<div class="contact-info">
<h3>Contact Information</h3>
<p>Email: info@jniat.com</p>
<p>Phone: +91 9876543210</p>
<p>Location: Warangal, Telangana</p>
</div>

</div>

<footer>
<p>© 2026 JNIAT Journal Management System</p>
</footer>

</body>
</html>

