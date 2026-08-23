<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
    
  <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="AllprojectsStyle.css">

    <?php include('../connect/connection.php'); ?>
    
    <title>Archiving website</title>
</head>
<body>
  <?php
$username=$_GET['uname'];
?>

  <header>
        <div class="dropdown">
            <button  class="dropbtn"><i class="fa-solid fa-bars"></i></button>
            <div class="dropdown-content">
              <a href="Account_Sup.php?uname=<?php echo $username; ?>"><span> <i class="fa-solid fa-user"></i> </span> Account</a>
              <a href="Upload_Sup.php?uname=<?php echo $username; ?>"> <span><i class="fa-solid fa-download"></i>  </span> Upload Projects</a>
              <a href="Notification_Sup.php?uname=<?php echo $username; ?>"><span><i class="fa-regular fa-bell"></i></span> Notification</a>
                <a href="Home_Sup.php?uname=<?php echo $username; ?>"><span> <i class="fa fa-home" aria-hidden="true"></i> <span> Home</a>
              <a href="../index.php"><span><i class="fa-solid fa-right-from-bracket"></i> </span>Log Out</a>
            
            </div>

          </div> 
      <a href="#" class="logo">Archiving Projects</a>
        <nav class="navigation1">
           <a href="Home_Sup.php?uname=<?php echo $_GET["uname"]; ?>">Home</a>  
            <a href="All project page.php?uname=<?php echo $_GET["uname"]; ?>">All projects</a> 
            <a href="AboutUs page.php?uname=<?php echo $username; ?>">About us</a>
            <a href="ContactUs page.php?uname=<?php echo $username; ?>">Contact us</a>
        </nav>
        <img src="imges/uqu.png" class="img" width="80px" height="80px">
   
</header>



  

<main>


    <section class="list-one">
        <h1>project</h1>
         <div class="slider-container">

        <button class="slider-arrow left" type="button">
            &#10094;
        </button>
        <div class="slider">
          
        <?php
$search=$_GET['textsearch'];
if($search!=null){
$select_project_id = "SELECT z.id ,z.name,z.img ,z.abstract FROM projects AS z WHERE z.name LIKE('%$search%') or z.project_type LIKE('%$search%') or z.supervisor LIKE('%$search%') or z.students LIKE('%$search%');";
$select_project_id1= mysqli_query($connect,$select_project_id);
while($raw=mysqli_fetch_array($select_project_id1)){
$name1= $raw["name"];
$img1= $raw["img"];
$abstract1= $raw["abstract"];
$poj_id=$raw['id'];

echo "
<div class='card'>
<img src='img/$img1' alt='Card Image'>
<div class='card-content'>
  <h2>$name1</h2>
  <p>$abstract1</p>
  </div>
  <a href='‏‏Project page.php?project_id=$poj_id&uname=$username' class='btn'>Learn More</a>
</div>


";
}}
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