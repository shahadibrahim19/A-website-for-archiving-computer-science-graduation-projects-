<!DOCTYPE html>
<html>
<head>
   <meta charset="UTF-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
  include('../connect/connection.php');
  
  ?>
  <script src="https://kit.fontawesome.com/65b37dc9d2.js" crossorigin="anonymous"></script>
  <title>Info Project</title>
  
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

    *{
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    scroll-behavior: smooth; 
}
body{
 
    background-color: #f0f0f0;
}

header {
    background-color: #fff;
    width: 100%;
    height: 80px;
    display: flex;
    justify-content: space-between;
   align-items: center;
    padding: 10px 20px ;
    
    box-shadow: 0 5px 25px rgba(1 1 1 / 15%);
}
.header img{
    margin-top: 30px;
}

.logo{
    text-decoration: none;
    color: #1a5257;
    text-transform: uppercase;
    font-weight: 500;
    font-size: 1.2em;
}

.navigation1 a{
    color: #1a5257;
    text-decoration: none;
    font-size: 1.1em;
    font-weight: 400;
    margin-left: 10px;
    
}

.navigation1 a:hover{
    color: #0e2a2c;
}

.main-btn {
    color: #2a8f99;
    background-color: #fff;
    text-decoration: none;
    font-size: 1.1em;
    font-weight: 600;
    display: inline-block;
    padding: 10px 15px;
    letter-spacing: 1px;
    border-radius: 10px;
   margin-left: 15px;
   justify-content: space-between;
    transition: 0.7s ease;
}
.main-btn i{
    margin-right: 10px;
}
.main-btn:hover {
    background-color: #1c5b61;
    transform: scale(1.1);
}
.dropdown {
    position: relative;
    display: inline-block;
  }
  
  .dropbtn {
    cursor: pointer;
    background-color: #2a8f99;
    color: #fff;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 16px;
  }
  
  .dropdown-content {
    display: none;
    position: absolute;
    background-color: #f9f9f9;
    min-width: 500px;
    box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
    z-index: 1;
  }
  
  .dropdown-content a {
    color: #1c5b61;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
  }
  
  .dropdown-content a:hover {
    background-color: #ddd;
  }
  
  .dropdown:hover .dropdown-content {
    display: block;
  }

.content{
  display: flex;

}
.image-section{
  margin-left: 50px;
  
}

.image-section span{
  color: #1c5b61;
  margin-top: 20px;
  
}
.image-section img {
    border-radius: 10px;
    color: #000;
    margin-top: 10px;
  width: 400px;
  height: 300px;
  flex: 0 0 auto;
  transition: 0.7s ease;
}
.image-section img:hover{
  transform: scale(1.1);
}
.line{
  width: 200px;
  height: 1px;
  background-color: #000;
  margin: 10px 0;
}
.info-section {
  
  margin-top: 30px;
  margin-left: 10px;
}

.info-section h2 {
  color: #1c5b61;
  font-size: 24px;
  margin-bottom: 1px;
  margin-left: 20px;
}


.info-section p {
  color: #000;
  margin-bottom: 5px;
}
.info-section p span{
  color: #1c5b61;
  
}
.Abstract h3{
  color: #1c5b61;
  margin-top: 30px;
  margin-left: 50px;
}
.Abstract p{
  color: #000;
  margin: 20px 50px;
}

.download-button  button {
  display: inline-block;
  padding: 5px 50px;
  background-color: #1c5b61;
  color: white;
  justify-items: center;
  margin: 30px 500px;
  border-radius: 10px;
  transition: 0.7s ease; 
}
.download-button  button:hover{
  background-color: #0d282b;
  transform: scale(1.1);
}


@media (max-width: 1023px) {


      header{
        padding: 12px 20px;
    }

    .navigation a{
        padding-left: 10px;
    }
  
    .content {
     
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .image-section {
        margin-left: 0;
        text-align: center;
    }

    .image-section img {
        width: 600px;
        max-width: 90%;
        height: auto;
    }

    .info-section {
        width: 90%;
        margin: 30px auto 0;
    }

    .info-section h2 {
        margin-left: 0;
        font-size: 22px;
    }

    .Abstract h3 {
        margin-left: 5%;
        margin-top: 30px;
    }

    .Abstract p {
        margin: 20px 5%;
    }

    .download-button {
        text-align: center;
    }

    .download-button button {
        margin: 30px auto;
    }


}  



/* =========================================================
   MOBILE — 641px
========================================================= */

@media (max-width: 641px) {

  
   body{
        font-size: 12px;
    }

   
   

  .navigation1 a {
    display: none;
   }
     /* DROPDOWN */

    .dropdown-content {
        min-width: 320px;
     
    }

    .dropdown-content a {
        padding: 10px 12px;
        font-size: 13px;
    }

  

    .content {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .image-section {
        width: 100%;
        margin-left: 0;
        text-align: center;
    }

    .image-section img {
        width: 90%;
        max-width: 400px;
        height: auto;
        margin-top: 10px;
    }

    .image-section img:hover {
        transform: none;
    }

    .info-section {
        width: 90%;
        margin: 25px auto 0;
    }

    .info-section h2 {
        font-size: 20px;
        margin-left: 0;
        margin-bottom: 10px;
    }

    .info-section p {
        font-size: 14px;
        margin-bottom: 8px;
    }

    .Abstract h3 {
        font-size: 20px;
        margin-left: 5%;
        margin-top: 25px;
    }

    .Abstract p {
        font-size: 14px;
        line-height: 1.7;
        margin: 15px 5%;
    }

    .download-button {
        width: 100%;
        text-align: center;
    }

    .download-button button {
        padding: 8px 40px;
        margin: 25px auto;
    }

    .download-button button:hover {
        transform: none;
    }
}
  </style>
</head>
<body>
<?php
$username=$_GET["uname"];
?>
<?php

$year=null;
$type=null;
$Students=null;
$Supervisor=null;
$Abstract =null;
$project_name =null;
$receivedMessage = $_GET['project_id'];
  
     if (isset($_GET['project_id'])) {
        $select_project_id = "select * from projects where id= $receivedMessage";
        $select_project_id1 = mysqli_query($connect, $select_project_id);
        $raw=mysqli_fetch_array($select_project_id1);

            $Supervisor=$raw['supervisor'];
            $Students = $raw['students'];
            $Abstract = $raw['abstract'];
            $year = $raw['project_year'];
            $type = $raw['project_type'];
            $project_name = $raw['name'];
            $down=$raw['id'];
            $img1= $raw["img"];
     }  
   
    
?>

  <header>
        <div class="dropdown">
            <button class="dropbtn"><i class="fa-solid fa-bars"></i></button>
            <div class="dropdown-content">
              <a href="Account_Sup.php?uname=<?php echo $username; ?>"><span> <i class="fa-solid fa-user"></i> </span> Account</a>
              <a href="Upload_Sup.php?uname=<?php echo $username; ?>"> <span><i class="fa-solid fa-download"></i>  </span> Upload Projects</a>
              <a href="Notification_Sup.php?uname=<?php echo $username; ?>"><span><i class="fa-regular fa-bell"></i></i></span> Notification</a>
               <a href="Home_Sup.php?uname=<?php echo $username; ?>"><span> <i class="fa fa-home" aria-hidden="true"></i> <span> Home</a> 
              <a href="#"><span><i class="fa-solid fa-right-from-bracket"></i> </span> Log Out</a>
            </div>
          </div>
        
        <a href="#" class="logo">Archiving Projects</a>
        <nav class="navigation1">
            <a href="Home_Sup.php?uname=<?php echo $username; ?>">Home</a> 
             <a href="All project page.php?uname=<?php echo $_GET["uname"]; ?>">All projects</a> 
            <a href="../AboutUs page.html">About us</a>
            <a href="../ContactUs page.html">Contact us</a>
        </nav>
        <img src="imges/uqu.png" class="img" width="80px" height="80px">
    </header>


    
  <div class="content">
    
    <div class="image-section">
      <span class="fa-regular fa-star"></span>
      <span class="fa-regular fa-star"></span>
      <span class="fa-regular fa-star"></span>
      <span class="fa-regular fa-star"></span>
      <span class="fa-regular fa-star"></span><br>
      <img src=<?php echo "img/$img1";  ?> alt="Project Image">
    </div>


    <div class="info-section">
      <h2><?php echo $project_name; ?></h2>
      <div className="Line" ></div>
      <br>
      <p>Supervisor name : <span>Dr.<?php echo $Supervisor; ?></span></p>
      
      <p>Students name : <span><?php echo $Students; ?></span></p>
      
      <p>Project type : <span><?php echo $type; ?></span></p>
      
      <p>project year : <span><?php echo $year; ?></span></p>
    </div>
  </div>
    <div class="Abstract">
      <h3>Abstract :</h3>
      <p><?php echo $Abstract; ?></p>      
    </div>
    <?php
    if(isset($_POST['down'])){
      $nameuser=$_GET['uname'];

      $select_project_id = "INSERT INTO activty(`id`,`nameuser`,`nameproject`) VALUES ($down,'$nameuser',' $project_name');";
      $select_project_id1 = mysqli_query($connect, $select_project_id);
      
    }

    ?>
    <form action="" method='post'>
    <div class="download-button">
      <button name='down'> Download Project file  <i class="fa-solid fa-download"></i> </button>
    </div>
    </form>
  
</body>
</html>

