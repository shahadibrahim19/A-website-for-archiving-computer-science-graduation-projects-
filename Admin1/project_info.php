<!DOCTYPE html>
<html>
<?php
  include('../connect/connection.php');
  
  ?>
   <meta charset="UTF-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1.0">
<head>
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
  width: 100%;
  max-width: 100%;
  overflow-x: hidden;
    background-color: #f0f0f0;
}

header {
    background-color: #fff;
    width: 100%;
    height: 80px;
    display: flex;
    justify-content: space-between;
    padding: 10px 20px ;
    box-shadow: 0 5px 25px rgba(1 1 1 / 15%);
}


.logo{
    text-decoration: none;
    color: #1a5257;
    text-transform: uppercase;
    font-weight: 500;
    font-size: 1.2em;
    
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
  margin: 40px;
  border-radius: 10px;
  transition: 0.7s ease; 
}
.download-button  button:hover{
  background-color: #0d282b;
  transform: scale(1.1);
}
.download-button{
    margin: auto;
    width: 100%;
    margin-left: 22%;
}

@media (max-width: 1100px) {

    .content {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .image-section {
        margin-left: 0;
        text-align: center;
        width: 100%;
    }

    .image-section img {
        width: 80%;
        max-width: 500px;
        height: auto;
    }

    .info-section {
        margin: 30px 40px 0;
        width: calc(100% - 80px);
    }

    .info-section h2 {
        margin-left: 0;
        font-size: 23px;
    }

    .Abstract h3 {
        margin-left: 40px;
    }

    .Abstract p {
        margin: 20px 40px;
        line-height: 1.6;
    }

    .download-button {
        margin: 20px auto;
        width: 100%;
        text-align: center;
    }

    .download-button button {
        margin: 20px;
    }
}


/* =========================================================
   MOBILE - 640px and below
========================================================= */

@media (max-width: 640px) {

    header {
        height: 70px;
        padding: 10px 15px;
        align-items: center;
    }

    .logo {
        font-size: 1em;
    }

    .content {
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .image-section {
        margin-left: 0;
        width: 100%;
        text-align: center;
    }

    .image-section span {
        display: block;
        margin-top: 15px;
    }

    .image-section img {
        width: calc(100% - 30px);
        max-width: 400px;
        height: auto;
        margin-top: 10px;
    }

    .image-section img:hover {
        transform: none;
    }

    .info-section {
        margin: 25px 20px 0;
        width: calc(100% - 40px);
    }

    .info-section h2 {
        margin-left: 0;
        font-size: 20px;
        line-height: 1.4;
    }

    .info-section p {
        font-size: 14px;
        line-height: 1.6;
        margin-bottom: 8px;
    }

    .Abstract h3 {
        margin: 25px 20px 0;
        font-size: 19px;
    }

    .Abstract p {
        margin: 15px 20px;
        font-size: 14px;
        line-height: 1.7;
        text-align: justify;
    }

    .download-button {
        width: 100%;
        margin: 20px 0 30px;
        text-align: center;
    }

    .download-button button {
        padding: 8px 35px;
        margin: 10px auto;
        font-size: 14px;
    }

    .download-button button:hover {
        transform: none;
    }
}
  </style>
</head>
<body>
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
                $img = $raw['img'];

                
            
            
            
        }



    
    ?>
  <header>
        
        <a href="#" class="logo"> Project </a>
 
    </header>


    
  <div class="content">
    
    <div class="image-section">
   
      <img src=<?php echo "../Supervisor/img/$img"; ?> alt="Project Image">
    </div>

    <div class="info-section">
      <h2><?php echo $project_name; ?></h2>
     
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
    <div class="download-button">
        <form method='post'>
        <button name="Accept" > Accept  <i class="fa-solid fa-download" ></i> </button>
      <button name="Refusal"> Refusal  <i class="fa-solid fa-download"></i> </button>   
      <button> view Project file  <i class="fa-solid fa-download"></i> </button>
     
      </form>
    </div>

  <?php
  
  
  
  if(isset($_POST['Accept'])){
    $sql = "UPDATE notifications SET status = 1 WHERE project_id = $receivedMessage";

    if ($connect->query($sql) === TRUE) {
        echo "تم تحديث الحالة بنجاح.";
    } else {
        echo "حدث خطأ أثناء تحديث الحالة: " . $conn->error;
    }

  }
  if(isset($_POST['Refusal'])){
    $sql = "UPDATE notifications SET status = 3 WHERE project_id = $receivedMessage";

    if ($connect->query($sql) === TRUE) {
        echo "تم تحديث الحالة بنجاح.";
    } else {
        echo "حدث خطأ أثناء تحديث الحالة: " . $conn->error;
    }

  }
  ?>
</body>
</html>

