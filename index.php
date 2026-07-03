<?php

// Dynamic Data

$name = "Geetha Lakshmi";
$role = "Full Stack Aspirant | BCA Student";
$about = "Motivated BCA student seeking an opportunity to start my career as a Full Stack Developer in a reputable MNC.";

$skills = [
    "Python",
    "HTML5",
    "CSS3",
    "JavaScript",
    "PHP",
    "MySQL"
];

$education = [
    "course"=>"BCA",
    "college"=>"Theivanai Ammal College for Women, Villupuram",
    "year"=>"2025-2028",
    "current"=>"1st Year"
];

$contact = [
    "phone"=>"8220164793",
    "email"=>"geethalakshmigl7@gmail.com",
    "github"=>"https://github.com/geethab-dev",
    "linkedin"=>"https://linkedin.com/in/geetha-balan"
];

?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title><?php echo $name;?> Portfolio</title>

<style>

body{
font-family:Arial;
background:#07111f;
color:white;
margin:0;
}

header{
padding:20px;
background:black;
position:sticky;
top:0;
}

nav{
display:flex;
justify-content:space-between;
}

nav a{
color:white;
text-decoration:none;
margin-left:20px;
}

section{
padding:50px;
}

.card{
background:#1b263b;
padding:25px;
margin-top:20px;
border-radius:15px;
}

h2{
color:#00d9ff;
}

button{
padding:10px 20px;
border:none;
background:#00d9ff;
border-radius:8px;
cursor:pointer;
}

</style>

</head>

<body>

<header>

<nav>

<h2><?php echo $name;?></h2>

<div>
<a href="#about">About</a>
<a href="#skills">Skills</a>
<a href="#education">Education</a>
<a href="#contact">Contact</a>
</div>

</nav>

</header>

<section>

<h1>Hi I'm <?php echo $name;?></h1>

<h3><?php echo $role;?></h3>

<button onclick="showMessage()">
Click Me
</button>

<p id="msg"></p>

</section>

<section id="about">

<h2>About Me</h2>

<div class="card">

<p><?php echo $about;?></p>

</div>

</section>

<section id="skills">

<h2>Skills</h2>

<div class="card">

<ul>

<?php
foreach($skills as $skill)
{
echo "<li>$skill</li>";
}
?>

</ul>

</div>

</section>

<section id="education">

<h2>Education</h2>

<div class="card">

<h3><?php echo $education['course'];?></h3>

<p><?php echo $education['college'];?></p>

<p><?php echo $education['year'];?></p>

<p><?php echo $education['current'];?></p>

</div>

</section>

<section id="contact">

<h2>Contact</h2>

<div class="card">

<p>Phone:
<?php echo $contact['phone'];?>
</p>

<p>Email:
<?php echo $contact['email'];?>
</p>

<p>
<a href="<?php echo $contact['github'];?>">GitHub</a>
</p>

<p>
<a href="<?php echo $contact['linkedin'];?>">LinkedIn</a>
</p>

</div>

</section>

<script>

function showMessage()
{
document.getElementById("msg").innerHTML=
"Welcome to Geetha Portfolio";
}

</script>

</body>

</html>
