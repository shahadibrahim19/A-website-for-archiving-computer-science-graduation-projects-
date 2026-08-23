<div class="navigation">
<?php
$username=$_GET["uname"];
include"../connect/connection.php";
?>
<?php

if (isset($_GET['uname'])) {

    $select_project_id = "select user_id from login where username like '$username'";
    $select_project_id1 = mysqli_query($connect, $select_project_id);
    $raw=mysqli_fetch_array($select_project_id1);
    $user_id=$raw['user_id'];

    $select_user_info ="SELECT u.first_name ,u.contact_number,u.about_me, u.last_name, l.email FROM  users u join login l on u.id=l.user_id and l.user_id=$user_id ";
    $user_info = mysqli_query($connect, $select_user_info);
    $raw=mysqli_fetch_array($user_info);
    $first_name= $raw["first_name"];
    $last_name= $raw["last_name"];
    $contact_number= $raw["contact_number"];
    $about_me= $raw["about_me"];
    $email= $raw["email"];
    
  }

?>
            <ul>
                <li>
                    <a href="#">
                        <span class="icon">
                            <ion-icon name="person-circle-outline"></ion-icon>
                        </span>
                        <span class="title">Dr.<?php echo $first_name.' '.$last_name; ?></span>
                    </a>
                </li>

                <li>
                    <a href="Account_Sup.php?uname=<?php echo $username; ?>">
                        <span class="icon">
                            <ion-icon name="person-outline"></ion-icon>
                          </span>
                        <span class="title">Account</span>
                    </a>
                </li>

                <li>
                    <a href="Upload_Sup.php?uname=<?php echo $username; ?>">
                        <span class="icon">
                            <ion-icon name="cloud-upload-outline"></ion-icon>
                        </span>
                        <span class="title">Upload Projects</span>
                    </a>
                </li>

                <li>
                    <a href="Notification_Sup.php?uname=<?php echo $username; ?>">
                        <span class="icon">
                            <ion-icon name="notifications-outline"></ion-icon>
                        </span>
                        <span class="title">Notification</span>
                    </a>
                </li>
                   <li>
                    <a href="Home_Sup.php?uname=<?php echo $username; ?>">
                        <span class="icon">
                        <ion-icon name="home-outline"></ion-icon>
                        </span>
                        <span class="title">Home</span>
                    </a>
                </li>
                
                  <li style="margin-top: 100px;">
                    <a href="chatbot/bot.php">
                        <span class="icon">
                            <ion-icon name="alert-circle-outline"></ion-icon>
                        </span>
                        <span class="title">Help</span>
                    </a>
                </li>

                <li>
                    <a href="../index.php">
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="title">Sign Out</span>
                    </a>
                </li>
                

                

             
            </ul>
        </div>