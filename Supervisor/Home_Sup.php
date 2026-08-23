<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
    
  <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="Home Style.css">
    
    <title>Archiving website</title>
</head>
<body>
<?php

$username=$_GET["uname"];

?>
    <header>
        <div class="dropdown">
            <button class="dropbtn"><i class="fa-solid fa-bars"></i></button>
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
    <section class="main">
        
    <div>
            <h2>Hello <?php echo $_GET["uname"]; ?>!<br>
            <span  id="typed-text" ></span>
           </h2>
            <h3>We're here to assist you in effectively and systematically documenting and storing your project.<br> Feel free to explore the website and make use of the tools and resources available to you</h3>
        </div>
        <div class="btns">
      <button class="btn"> <a href="All project page.php?uname=<?php echo $username; ?>"> Browse Projects <a></button>
     
    </div>  
    </section>
    

    <section class="cards" id="services">
        <h2 class="title">What you can do as Supervisor ?</h2>
        <div class="content">
            <div class="card">
                <div class="icon">
                    <i class="fa-solid fa-download"></i>
                </div>
                <div class="info">
                    <h3>Upload Projects</h3>
                    <p></p>
                </div>
            </div>
            <div class="card">
                <div class="icon">
                    <i class="fa-regular fa-pen-to-square"></i>
                </div>
                <div class="info">
                    <h3>Edit anytime </h3>
                    <p></p>
                </div>
            </div>
            <div class="card">
                <div class="icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <div class="info">
                    <h3>Manage Projects course</h3>
                    <p></p>
                </div>
            </div>
			
        </div>
    </section>

    

    <section class="about-us" id="aboutUs">
        <div class="container">
          <div class="about-content">
            <h2 class="title3">About Us</h2>
            <img src="imges/home.jpeg" alt="About Us Image">
            <p>
                We are students from Umm Al-Qura University, College of Computer Science in Jumum. We have created a website for archiving graduation projects for the Computer Science department's graduation project course. We aim to develop and enhance it to present it in the best possible way.
            </p>
             <a href="AboutUs page.html"> <button>Learn More</button></a>
          </div>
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
            <p>All Projects</p>
            <p>Usag</p>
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

document.addEventListener("DOMContentLoaded", function () {

    const textElement = document.getElementById('typed-text');

    const text = 'Welcome to our website for archiving graduation projects';
    const speed = 80;

    let index = 0;

    function typeText() {
        if (index < text.length) {
            textElement.textContent += text.charAt(index);
            index++;
            setTimeout(typeText, speed);
        }
    }

    typeText();

});

    </script>

</body>
</html>