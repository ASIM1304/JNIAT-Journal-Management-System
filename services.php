
<!DOCTYPE html>
<html>
<head>
<title>JNIAT - Services</title>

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

.banner{
    background:#f4f4f4;
    text-align:center;
    padding:60px;
}

.banner h2{
    color:#003366;
}

.services{
    display:flex;
    flex-wrap:wrap;
    justify-content:center;
    gap:20px;
    padding:40px;
}

.card{
    width:300px;
    border:1px solid #ddd;
    padding:20px;
    border-radius:10px;
    text-align:center;
}

.card h3{
    color:#003366;
    margin-bottom:10px;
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

<section class="banner">
<h2>Our Services</h2>
<p>Complete Research Journal Management Solutions</p>
</section>

<section class="services">

<div class="card">
<h3>Paper Submission</h3>
<p>Authors can submit research papers online.</p>
</div>

<div class="card">
<h3>Paper Review</h3>
<p>Reviewers evaluate and provide feedback.</p>
</div>

<div class="card">
<h3>Editorial Decisions</h3>
<p>Editors approve or reject papers.</p>
</div>

<div class="card">
<h3>Publication Tracking</h3>
<p>Track paper status from submission to publication.</p>
</div>

<div class="card">
<h3>Admin Dashboard</h3>
<p>Monitor authors, reviews, and decisions.</p>
</div>

<div class="card">
<h3>Contact Support</h3>
<p>Get assistance regarding journal submissions.</p>
</div>

</section>

<footer>
<p>© 2026 JNIAT Journal Management System</p>
</footer>

</body>
</html>

