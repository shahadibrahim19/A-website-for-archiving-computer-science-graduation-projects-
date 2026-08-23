<div class="navigation">
        <ul>
            <li>
                <a href="">
                    <span class="icon">
                        <ion-icon name="person-circle-outline"></ion-icon>
                      </span>







                    <span class="title">
                        
                    <?php 
                    include("../connect/connection.php");
                     $uname = $_GET['uname'] ?? '' ;
                 if (isset($_GET['uname'])) {

                     
                     $select_project_id = "select user_id from login where username like '$uname'";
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
                     echo $first_name.' '.$last_name;
    
  }
                    
                  
                    ?>
                
                
                </span>
                </a>   
                    </li>
            <li>
                <?php
                echo "
                <a href='admind.php?uname=$uname'>
                    <span class='icon'>
                        <svg xmlns='http://www.w3.org/2000/svg' width='30'  hight= '40' fill='currentColor' class='bi bi-speedometer2' viewBox='0 0 16 16'>
                            <path d='M8 4a.5.5 0 0 1 .5.5V6a.5.5 0 0 1-1 0V4.5A.5.5 0 0 1 8 4zM3.732 5.732a.5.5 0 0 1 .707 0l.915.914a.5.5 0 1 1-.708.708l-.914-.915a.5.5 0 0 1 0-.707zM2 10a.5.5 0 0 1 .5-.5h1.586a.5.5 0 0 1 0 1H2.5A.5.5 0 0 1 2 10zm9.5 0a.5.5 0 0 1 .5-.5h1.5a.5.5 0 0 1 0 1H12a.5.5 0 0 1-.5-.5zm.754-4.246a.389.389 0 0 0-.527-.02L7.547 9.31a.91.91 0 1 0 1.302 1.258l3.434-4.297a.389.389 0 0 0-.029-.518z'/>
                            <path fill-rule='evenodd' d='M0 10a8 8 0 1 1 15.547 2.661c-.442 1.253-1.845 1.602-2.932 1.25C11.309 13.488 9.475 13 8 13c-1.474 0-3.31.488-4.615.911-1.087.352-2.49.003-2.932-1.25A7.988 7.988 0 0 1 0 10zm8-7a7 7 0 0 0-6.603 9.329c.203.575.923.876 1.68.63C4.397 12.533 6.358 12 8 12s3.604.532 4.923.96c.757.245 1.477-.056 1.68-.631A7 7 0 0 0 8 3z'/>
                          </svg>
                        
                      </span>
                    <span class='title'>Dashboard</span>
                </a>
                ";
                ?>
            </li>
            <li>
              <?php
              echo "<a href='Notification.php?uname=$uname'>
              <span class='icon'>
                  <ion-icon name='notifications-outline'></ion-icon>
              </span>
              <span class='title'>Notifications</span>
          </a>";
              ?>
          </li>
            <li>
              <?php
              echo "
              <a href='supervisor.php?uname=$uname'>
                  <span class='icon'>
                      <ion-icon name='person-outline'></ion-icon>
                  </span>
                  <span class='title'>Supervisors</span>
              </a>
              ";
              ?>
          </li>
          <li>
          <?php
              echo "
              <a href='students.php?uname=$uname'>
                <span class='icon'>
                    <ion-icon name='people-outline'></ion-icon>
                </span>
                <span class='title'>Students</span>
            </a>
              ";
              ?>
            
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