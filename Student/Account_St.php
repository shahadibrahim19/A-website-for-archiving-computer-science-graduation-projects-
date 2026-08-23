

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student account </title>
      <link rel="stylesheet" href="Account_St.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

         <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
         <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
        
         <script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
        <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
       
           <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
       

</head>
<body>

         
  

         

    <!-- =============== Navigation ================ -->
  
  <div class="container">
            
    <?php
    include("../connect/connection.php");
    include("navigation.php");
    ?>
    <!-- =============== Navigation ================ -->
    <?php


$email=null;

$uname = $_GET['uname'];
    if (isset($_GET['uname'])) {

      $select_project_id = "select user_id from login where username like '$uname'";
      $select_project_id1 = mysqli_query($connect, $select_project_id);
      $raw=mysqli_fetch_array($select_project_id1);
      $user_id=$raw['user_id'];

      $select_user_info ="SELECT u.img, u.first_name ,u.about_me, u.last_name, u.specialization, l.email FROM  users u join login l on u.id=l.user_id and l.user_id=$user_id ";
      $user_info = mysqli_query($connect, $select_user_info);
      $raw=mysqli_fetch_array($user_info);
      $first_name= $raw["first_name"];
      $last_name= $raw["last_name"];
      $specialization = $raw["specialization"];
      $about_me= $raw["about_me"];
      $email= $raw["email"];
      $img= $raw["img"];
    }
    ?>
   
   
            <main class="main">

            <div class="topbar">
            <div class="toggle">
            <ion-icon name="menu-outline"></ion-icon>
             </div>
             <div class="name">
            <h2>Archiving Website</h2>
            </div>
            <div class="notify-con">
       
                <svg width="48" height="48" fill="none" xmlns="http://www.w3.org/2000/svg">
                   
                   <path d="M26 30h-4c0 1.1.9 2 2 2s2-.9 2-2zM31 27h-.5c-.7-.7-1.5-1.7-1.5-3v-3c0-2.8-2.2-5-5-5s-5 2.2-5 5v3c0 1.3-.8 2.3-1.5 3H17c-.6 0-1 .4-1 1s.4 1 1 1h14c.6 0 1-.4 1-1s-.4-1-1-1z" fill="#A4A8BD" />
                </svg>
               </div>
           </div>
           <div class="team">
            <div class="title-user">
           
            <h1>Student Informations</h1>
            </div>
            </div> 
           <div class="card"  >
            <div class="card-body">
                <div class="my-profile ">
                    <div class="box-avatar-0">
                      <span class="no-name-0" style="background-image: url(../img_users/<?php echo $img;?>);background-position: center; background-repeat: no-repeat;background-size: cover;" ></span>
                    </div>
                   
                        <div class="flex-row-2" >
                        <button><a href="editaccount.php?uname=<?php echo $uname; ?>">  Edit Account </a></button>
                           
                    </div>
                  </div> 
                  
                <div  class="info-user">
                      
                          
                            <div class="title">
                              <h2>Name:</h2>
                            <p><?php echo $first_name.' '.$last_name;?></p>
                           </div>
                          
                            <div class="title"> 
                              <h2> Major:</h2>
                            <p><?php echo $specialization;?></p>
                          </div>
                      
                           
                            <div class="title">
                              <h2> Email:</h2>
                            <p ><?php echo $email;?></p>
                          </div>
                       
                          
                            <div class="title">
                              <h2> About Me:</h2>
                            <p><?php echo $about_me;?></p>
                          </div>
              
            </div>
        </div>
 

           </main>


            <script src="student.js">


           </script>
           </body>
       




           </html>
-----------------------

