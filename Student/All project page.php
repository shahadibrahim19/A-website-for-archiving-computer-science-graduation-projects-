<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
    
  <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="AllprojectStyle.css">
    
    <title>Archiving website</title>
</head>
<body>
  <?php
  $studentname=$_GET["uname"];
  ?>


  <header>
  <div class="dropdown">
            <button class="dropbtn"><i class="fa-solid fa-bars"></i></button>
            <div class="dropdown-content">
              <a href="Account_st.php?uname=<?php echo $_GET["uname"]; ?>"><span> <i class="fa-solid fa-user"></i> </span> Account</a>
              <a href="Activity_St.php?uname=<?php echo $_GET["uname"]; ?>"> <span><i class="fa-solid fa-download"></i> </span>Your Activites</a>
                  <a href="Home_St.php?uname=<?php echo $_GET["uname"]; ?>"><span><i class="fa fa-home" aria-hidden="true"></i> </span> Home</a> 
              <a href="../index.php"><span><i class="fa-solid fa-right-from-bracket"></i> </span> Log Out</a>
            </div>
          </div>
    <a href="#" class="logo">Archiving Projects</a>
    <nav class="navigation1">
    <a href="Home_St.php?uname=<?php echo $_GET["uname"]; ?>">Home</a> 
        <a href="All project page.php?uname=<?php echo $_GET["uname"]; ?>">All projects</a> 
        <a href="../AboutUs page.html">About us</a>
        <a href="../ContactUs page.html">Contact us</a>
    </nav>
    <img src="imges/uqu.png" class="img" width="80px" height="80px">
</header>


<main>
<section class="main">
        
  <h3 class="title1">Browse  and  Saerch  all  projects</h3>
  

<div class="image-container">
  <img src="imges/archive.jpeg" alt="Card Image" class="image">
  <img src="imges/archiving.jpg" alt="Card Image" class="image">
  <img src="imges/Arcive.jpeg" alt="Card Image" class="image">
  <img src="imges/1archive.jpeg" alt="Card Image" class="image">
  
</div>

</section>
<sction>
<form action="search.php">
<div class="search-rectangle">

  <input type="text" placeholder="Search" name="textsearch" />
  <button type="submit" name="uname" value="<?php echo  $studentname; ?>">Search</button>
</div>
</form>
</sction>
<section class="list-one">
        <h1>Last project</h1>
         <div class="slider-container">
        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
          
        <?php
include"../connect/connection.php";
$select_project_id = "SELECT z.name,z.abstract,z.img,z.id FROM projects AS z JOIN notifications AS x on z.id=x.project_id AND x.status=1;";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
  $name1= $raw["name"];
  $img1= $raw["img"];
  $poj_id= $raw["id"];
  $abstract1= $raw["abstract"];

$words = explode(" ", $abstract1);
$first_10_words = array_slice($words, 0, 15);
$abstract1 = implode(" ", $first_10_words);

echo "
<div class='card'>
<img src='../Supervisor/img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2> $name1</h2>
  <p>$abstract1 </p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$studentname' class='btn'>Learn More</a>
</div>


";
}
?>
          </div>
            <button class="slider-arrow right" type="button">
            &#10095;
    </button>
    </div>
    </section>


    <section class="list-one">
        <h1>Artificial Intelligence</h1>
         <div class="slider-container">
        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
        <?php

$select_project_id = "SELECT z.name,z.abstract,z.img,z.id  FROM projects AS z JOIN notifications AS x on z.id=x.project_id AND x.status=1 AND z.project_type= 'Artificial Intelligence';";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
  $name1= $raw["name"];
$img1= $raw["img"];
$abstract1= $raw["abstract"];
$poj_id= $raw["id"];

$words = explode(" ", $abstract1);
$first_10_words = array_slice($words, 0, 15);
$abstract1 = implode(" ", $first_10_words);

echo "
<div class='card'>
<img src='../Supervisor/img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2>  $name1</h2>
  <p>$abstract1</p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$studentname' class='btn'>Learn More</a>
</div>


";
}
?>
          </div>
            <button class="slider-arrow right" type="button">
            &#10095;
    </button>
    </div>
    </section>



    <section class="list-one">
        <h1>Web Development</h1>
         <div class="slider-container">
        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
        <?php

$select_project_id = "SELECT z.name,z.abstract,z.img,z.id  FROM projects AS z JOIN notifications AS x on z.id=x.project_id AND x.status=1 AND z.project_type= 'Web Development';";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
  $name1= $raw["name"];
$img1= $raw["img"];
$abstract1= $raw["abstract"];
$poj_id= $raw["id"];

$words = explode(" ", $abstract1);
$first_10_words = array_slice($words, 0, 15);
$abstract1 = implode(" ", $first_10_words);

echo "
<div class='card'>
<img src='../Supervisor/img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2>  $name1</h2>
  <p>$abstract1</p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$studentname' class='btn'>Learn More</a>
</div>


";
}
?>
          </div>
            <button class="slider-arrow right" type="button">
            &#10095;
    </button>
    </div>
    </section>


    <section class="list-one">
        <h1>Mobile App Development</h1>
         <div class="slider-container">
        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
        <?php

$select_project_id = "SELECT z.name,z.abstract,z.img,z.id  FROM projects AS z JOIN notifications AS x on z.id=x.project_id AND x.status=1 AND z.project_type= 'Mobile App Development';";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
  $name1= $raw["name"];
$img1= $raw["img"];
$abstract1= $raw["abstract"];
$poj_id= $raw["id"];

$words = explode(" ", $abstract1);
$first_10_words = array_slice($words, 0, 15);
$abstract1 = implode(" ", $first_10_words);

echo "
<div class='card'>
<img src='../Supervisor/img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2>  $name1</h2>
  <p>$abstract1</p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$studentname' class='btn'>Learn More</a>
</div>

";
}
?>
          </div>
            <button class="slider-arrow right" type="button">
            &#10095;
    </button>
    </div>
    </section>

    <section class="list-one">
        <h1>Internet of Things </h1>
         <div class="slider-container">
        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
        <?php

$select_project_id = "SELECT z.name,z.abstract,z.img,z.id  FROM projects AS z JOIN notifications AS x on z.id=x.project_id AND x.status=1 AND z.project_type= 'Internet of Things ';";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
  $name1= $raw["name"];
$img1= $raw["img"];
$abstract1= $raw["abstract"];
$poj_id= $raw["id"];

$words = explode(" ", $abstract1);
$first_10_words = array_slice($words, 0, 15);
$abstract1 = implode(" ", $first_10_words);

echo "
<div class='card'>
<img src='../Supervisor/img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2>  $name1</h2>
  <p>$abstract1</p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$studentname' class='btn'>Learn More</a>

</div>
";
}
?>
          </div>
            <button class="slider-arrow right" type="button">
            &#10095;
    </button>
    </div>
    </section>

    <section class="list-one">
        <h1>Data Scince</h1>
         <div class="slider-container">
        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
        <?php

$select_project_id = "SELECT z.name,z.abstract,z.img,z.id  FROM projects AS z JOIN notifications AS x on z.id=x.project_id AND x.status=1 AND z.project_type= 'Data Scince';";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
  $name1= $raw["name"];
$img1= $raw["img"];
$abstract1= $raw["abstract"];
$poj_id= $raw["id"];

$words = explode(" ", $abstract1);
$first_10_words = array_slice($words, 0, 15);
$abstract1 = implode(" ", $first_10_words);

echo "
<div class='card'>
<img src='../Supervisor/img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2>  $name1</h2>
  <p>$abstract1</p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$studentname' class='btn'>Learn More</a>

</div>
";
}
?>
          </div>
            <button class="slider-arrow right" type="button">
            &#10095;
    </button>
    </div>
    </section>
</main>

 
    
    
    <footer>
      <div class="footer-container">
          <div class="footer-content">
              <h3>Made by :</h3>
                <p>Shahad</p>
              <p>Shuaa</p>
                 <p>Maha</p>
              <p>Weed</p>
              <p>Khulud </p>
           
            
            </div>
        <div class="footer-content">
          <h3>links</h3>
          <p>About Us</p>
          <p>Sign In</p>
          <p>Sign Up</p>
        </div>
        
        <div class="footer-content">
          <h3>Contact</h3>
          <p>Phone: 123-456-789</p>
          <p>Email: Archivingprojects@gmail.com</p>
        </div>
        <div class="footer-content">
          <h3>Follow Us</h3>
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-twitter"></i></a>
          <a href="#"><i class="fab fa-instagram"></i></a>
        </div>
      </div>
</footer>
    <script>
    

document.querySelectorAll(".slider-container").forEach(function (container) {

    const slider = container.querySelector(".slider");
    const next = container.querySelector(".slider-arrow.right");
    const prev = container.querySelector(".slider-arrow.left");

    next.addEventListener("click", function () {

        slider.scrollBy({
            left: 340,
            behavior: "smooth"
        });

    });


    prev.addEventListener("click", function () {

        slider.scrollBy({
            left: -340,
            behavior: "smooth"
        });

    });

});

const cards = document.querySelectorAll(".card");

const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add("show");
        } else {
            entry.target.classList.remove("show");
        }
    });
}, {
    threshold: 0.2
});

cards.forEach((card) => {
    observer.observe(card);
});



</script>
</body>
</html>