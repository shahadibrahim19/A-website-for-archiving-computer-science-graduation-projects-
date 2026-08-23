

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dashboardstyle.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

         <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
         <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
        
         <script src="https://kit.fontawesome.com/b99e675b6e.js"></script>
        <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
       
           <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 

</head>
<body>
<?php
    include('../connect/connection.php');
 

$result = mysqli_query($connect, "SELECT COUNT(*) AS total FROM projects");
$projects_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($connect, "SELECT COUNT(*) AS total FROM login WHERE type='Student'");
$students_count = mysqli_fetch_assoc($result)['total'];

$result = mysqli_query($connect, "SELECT COUNT(*) AS total FROM login WHERE type='supervisor'");
$supervisors_count = mysqli_fetch_assoc($result)['total'];


$result = mysqli_query($connect, "SELECT COUNT(*) AS total FROM `like`");
$likes_count = mysqli_fetch_assoc($result)['total'];

    $select = "SELECT COUNT(*)as 'countt' FROM projects";
    $count1= mysqli_query($connect,$select);
    $fetch_count = mysqli_fetch_assoc($count1);
    $projects_count = $fetch_count['countt'];

    $select_users= "SELECT COUNT(*)as 'countt' FROM users";
    $count_users= mysqli_query($connect,$select_users);
    $fetch_count_users = mysqli_fetch_assoc($count_users);
    $users_count = $fetch_count_users['countt'];
    ?>
    <style>
  #value
  {
    counter-reset:num var(--num);
  }
  #value{
    animation:value 10s forwards ease-in-out;
  }
  #value::before
  {
    content:counter(num);
    -webkit-text-fill-color:#1a5257;
    -webkit-background-clip:text;
    background-clip:text;
    font-size: 50px;
  }
  @keyframes value{
    from{--num: 0;}
    to{--num:0;}
  }
    </style>
  <div class="container">
    <?php
    include('navigation.php');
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
              
                 <?php
                          $notification_query = "SELECT COUNT(*) AS total 
                           FROM notifications 
                           WHERE status = 0";

                          $notification_result = mysqli_query($connect, $notification_query);
                         $notification_data = mysqli_fetch_assoc($notification_result);

                         if ($notification_data['total'] > 0) {
                        echo "<span class='notification-dot'></span>";
                          }
                         ?>
           </div>
            </div>   
                   
                <!-- Main Content -->
    <div class="header-content">
        <!-- Header -->
        <div class="header-dashboard">
            <div>
                <h1>Dashboard</h1>
                <p class="header-subtitle">Welcome back, SHAHAD! Here's your overview.</p>
            </div>
            <div class="header-actions">
                <button class="btn-dash" >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    <span>Export</span>
                </button>
                <button  type="button" class="btn-dash btn-primary-dash" onclick="openModal()" >
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/>
                    </svg>
                    <span>Add notifications</span>
                </button>
            </div>
        </div>
     
     </div> 
     
      <div class="cards">

    <div class="card">
        <div class="card-top">
            <div class="title">
                <div class="icon-">
                 <ion-icon name="book-outline"></ion-icon>
                </div>
                <h3>Total Projects</h3>
            </div>

          
        </div>

        <h4><?php echo $projects_count; ?>  </h4>
        <p>from last week</p>
    </div>

    <div class="card">
       
         <div class="card-top">
            <div class="title">
                <div class="icon-">
                      <ion-icon name='people-outline'></ion-icon>
                </div>
                <h3>Students</h3>
            </div>

        </div>

         <h4><?php echo $students_count; ?> </h4>
        <p>from last week</p>
    </div>

    <div class="card">
       
         <div class="card-top">
            <div class="title">
                <div class="icon-">
                      <ion-icon name='person-outline'></ion-icon>
                </div>
                <h3>Supervisors</h3>
            </div>

            <i class="fa-solid fa-circle-info info"></i>
        </div>

        <h4><?php echo $supervisors_count; ?> </h4>
        <p>from last week</p>
    </div>

    <div class="card-acc">
     
            <div class="card-top">
                <div class="title">
                    <div class="icon-">
                      
              <ion-icon name="star-outline"></ion-icon>
                    </div>
                    <h3> Average Rating</h3>
                </div>
    
         </div>
        <h4><?php echo $likes_count; ?></h4>
        <p>from last week</p>
    </div>    

</div> 
   
    
                 
 <div class="container-2">
     <div class="sec-left"> 
         <div class="card-bar-chart">

    <header>
        <div class="title-chart">
        <h2>Project Publishing & downloaded Activity</h2>
        <p>overview of project publishing and download across the platform </p>
       </div>
    </header>
   
    <div class="chart-container">
        <canvas id="activityChart"></canvas>
    </div>

   </div>
   </div>
                              
        <div class="sec-right">
    <div class="card-pie-chart">

    <header>
        <div class="title-chart">
            <h2>Projects by Field</h2>
            <p>Distribution of projects across computer Science fields</p>
        </div>
    </header>

 
    <div class="pie-container">
        <canvas id="pie-legend"></canvas>
    </div>


  
    <div class="pie-legend">

        <div class="pie-legend-item">
            <span class="dot" style="background:#e56b9a;"></span>
            <span class="category-name">Artificial Intelligence</span>
            <span class="percentage">75%</span>
        </div>

        <div class="pie-legend-item">
            <span class="dot" style="background:#f3a6c2;"></span>
            <span class="category-name">Internet of things</span>
            <span class="percentage">15%</span>
        </div>

        <div class="pie-legend-item">
            <span class="dot" style="background:#a45de5;"></span>
            <span class="category-name">Web Development</span>
            <span class="percentage">35%</span>
        </div>

        <div class="pie-legend-item">
            <span class="dot" style="background:#7255e8;"></span>
            <span class="category-name">Mobile Application Development</span>
            <span class="percentage">90%</span>
        </div>

        <div class="pie-legend-item">
            <span class="dot" style="background:#3eb8b5;"></span>
            <span class="category-name">Data Science</span>
            <span class="percentage">35%</span>
        </div>

    </div>

</div>      
</div>                   

</div>


                                    
                            
                         
                          
                          
<div class="container-3">
    <div class="table-section">
     <div class="section-header">
        <div>
        <div class="section-title"><h2>Projects Overview</h2></div>
        <div class="section-subtitle"><p>Overview of projects status and academic fields across the platform </p></div>
        </div>
     <button class="btn-dash btn-primary-dash">View All</button>
     </div>
    <div class="table-wrapper">
                                                                       
    <table id="myTable"  class="table" >
                               
                                       
     <thead>
    <tr>
     <th>Projects Name</th>
    <th>Supervisor</th>
    <th>Project Type</th>
    <th>Date</th>
    <th>Status</th>
    <th class="text-right">Actions</th>
    </tr>
     </thead>
     <tbody>
                                            


                                            <?php
                                        include('../connect/connection.php');
                                        $select = "select * from projects ";

                                        $select2 = mysqli_query($connect, $select);
                                        $id=null;
                                        $status = null;

                                        while($raw=mysqli_fetch_array($select2)){
                                          $id = $raw['id'];
                                          #$status = $raw['status'];
                                          $name_proj = $raw['name'];
                                          $supervis_name = $raw['supervisor'];
                                          $project_type = $raw['project_type'];
                                          $project_year = $raw['project_year'];

                                          $select3 = "select email from login where username='$supervis_name'";
                                          $select_project_name= mysqli_query($connect,$select3);
                                          $fetch_name = mysqli_fetch_assoc($select_project_name);
                                          if($fetch_name!=0){
                                          $email = $fetch_name["email"];
                                          
                                          $select4 = "select count(project_id) as project_id from notifications where project_id=$id";
                                          $select_status= mysqli_query($connect,$select4);
                                          $fetch_status = mysqli_fetch_assoc($select_status);
                                          $status = $fetch_status["project_id"];

                                          if($status !=0){
                                          $select4 = "select * from notifications where project_id=$id";
                                     
                                  
                                          $select_status= mysqli_query($connect,$select4);
                                          $fetch_status = mysqli_fetch_assoc($select_status);
                                          $status = $fetch_status["status"];

                                          if($status==1){
                                            echo "
                                           <tr>
                                                <td>
                                                <div class='name-project'>
                                               <a href='project_info.php?project_id=$id' > <p> $name_proj </p></a>
                                                </div>
                                                </td>

                                                <td>
                                                <div class='member'>
                                                  
                                                    <div class='member-info'>
                                                        <div class='title'> Dr.$supervis_name</div>
                                                        <div class='email'> 
                                                         <a href='#'>$email</a>
                                                         </div>
                                                    </div>
                                                    </div>
                                                </td>
                                                   <td>
                                                   <div class='project-major'>
                                                    <p> $project_type </p>
                                                    </div>
                                                </td> 
                                                <td>
                                                   
                                                    <p> $project_year</p>
                                                 
                                                </td>  
                                                    <td>
                                                        <span class='status-text'>
                                                         Active
                                                        </span>
                                                      </td>
                                               
                                                <td class='action btn'>
                                                  
                                                    <button> Delete </button>
                                    
                                                   
                                                   
                                                </td>
                                            </tr>
                                        ";

                                          }elseif($status==3){
                                            echo "
                                            <tr>
                                            <td>
                                            <div class='name-project'>
                                         
                                           <a href='project_info.php?project_id=$id' > <p> $name_proj </p></a>
                                            </div>
                                            </td>

                                            <td>
                                            <div class='member'>
                                             
                                                <div class='member-info'>
                                                    <div class='title'> Dr.$supervis_name</div>
                                                    <div class='email'> 
                                                     <a href='#'>$email</a>
                                                     </div>
                                                </div>
                                                </div>
                                            </td>
                                               <td>
                                                    <div class='project-major'>
                                                    <p> $project_type </p>
                                                   </div>
                                                </td> 
                                            <td>
                                                <p> $project_year</p>
                                               
                                            </td>  
                                                <td>
                                                    <span class='status-text red'>
                                                    In Active
                                                    </span>
                                                  </td>
                                           
                                            <td class='action btn'>
                                              
                                                <button> Delete </button>
                                               
                                            </td>
                                        </tr>
                                        ";
                                          


                                        }elseif($status==0){
                                            echo "
                                            <tr>
                                            <td>
                                            <div class='name-project'>
                                         
                                           <a href='project_info.php?project_id=$id' > <p> $name_proj </p></a>
                                            </div>
                                            </td>

                                            <td>
                                            <div class='member'>
                                             
                                                <div class='member-info'>
                                                    <div class='title'> Dr.$supervis_name</div>
                                                    <div class='email'> 
                                                     <a href='#'>$email</a>
                                                     </div>
                                                </div>
                                                </div>
                                            </td>
                                               <td>
                                                   <div class='project-major'>
                                                    <p> $project_type </p>
                                                   </div>
                                                </td> 
                                            <td>
                                                <p> $project_year</p>
                                               
                                            </td>  
                                                <td>
                                                    <span class='status-text pen'>
                                                    Pending
                                                    </span>
                                                  </td>
                                           
                                            <td class='action btn'>
                                              
                                                <button> Delete</button>
                                               
                                            </td>
                                        </tr>
                                        ";
                                          


                                        }
                                        }
                                        }
                                        }
                                        ?>

                                         </tbody>
                                        </table>
 <div id="myModal" class="modl">
<div class="m-content">
 <h2>send notification</h2>
           
<form class="cf">
  <div class="half left cf">
    <input type="text" id="input-name" placeholder="Name">
    <input type="email" id="input-email" placeholder="Email address">

   

    <input type="date" id="checkin-date" name="checkin" required >
  
    <select id="room-selection" name="room_preference"  required >
        <option value="">Send to</option>
        <option value="Supervisors">Supervisors</option>
        <option value="Students">Students</option>
        <option value="All Users">ALL Users</option>
    </select>
    </div>
 
  <div class="half right cf">
    <input type="text" id="input-subject" placeholder="Subject">
    <textarea name="message" type="text" id="input-message" placeholder="Message"></textarea>
  </div>  
  <button class="submit" type="submit" value="Submit" id="input-submit"> Submit</button>
</form> 
<div class="clos" onclick="closeModal()" ><a href="#">Close</a></div>
</div>
</div>
                
                                  
                    </main>
                    </body>

                    <script src="dashboardjavascript.js"  >



                    </script> 
                    </html>



