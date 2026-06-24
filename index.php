
<!DOCTYPE html>
<html>
<head>
<title>JNIAT Home</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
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

.hero{
    text-align:center;
    padding:80px;
    background:#f4f4f4;
}

.btn{
    background:#003366;
    color:white;
    padding:10px 20px;
    text-decoration:none;
    border-radius:5px;
}

.features{
    display:flex;
    justify-content:center;
    gap:20px;
    padding:40px;
}

.card{
    border:1px solid #ddd;
    padding:20px;
    width:250px;
    text-align:center;
}

footer{
    background:#003366;
    color:white;
    text-align:center;
    padding:15px;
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

<section class="hero">
<h2>Journal Management System</h2>

<p>
JNIAT provides a platform for Authors,
Reviewers and Editors to manage research papers.
</p>

<br>

<a href="author.php" class="btn">
Submit Paper
</a>
</section>

<section class="features">

<div class="card">
<h3>Author Module</h3>
<p>Submit Research Papers</p>
</div>

<div class="card">
<h3>Reviewer Module</h3>
<p>Review Submitted Papers</p>
</div>

<div class="card">
<h3>Editor Module</h3>
<p>Approve or Reject Papers</p>
</div>

</section>

<footer>
<p>© 2026 JNIAT Journal Management System</p>
</footer>

</body>
</html>

