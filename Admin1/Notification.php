<!DOCTYPE html>
<html lang="en">
  <?php
  include('../connect/connection.php');
  
  ?>
<head>
    <meta charset="UTF-8">
     <meta name="viewport" content ="width=device-width, initial-scale=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification </title>
    
     <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
     <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script><Style>
     /* =========== Google Fonts ============ */
@import url("https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap");

/* =============== Globals ============== */
* {
  font-family: "Ubuntu", sans-serif;
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

:root {
  --blue: #2a2185;
  --white: #fff;
  --gray: #f5f5f5;
  --black1: #222;
  --black2: #999;
}

body {
  min-height: 100vh;
  overflow-x: hidden;
}

.container {
  position: relative;
  width: 100%;
}

/* =============== Navigation ================ */
.navigation {
  position: fixed;
  width: 300px;
  height: 100%;
  background-color: #366b70;
  border-left: 10px solid #366b70;
  transition: 0.5s;
  overflow: hidden;
}
.navigation.active {
  width: 80px;
}

.navigation ul {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
}

.navigation ul li {
  position: relative;
  width: 100%;
  list-style: none;
  border-top-left-radius: 30px;
  border-bottom-left-radius: 30px;
}

.navigation ul li:hover,
.navigation ul li.hovered {
  background-color: var(--white);
}

.navigation ul li:nth-child(1) {
  margin-bottom: 40px;
  pointer-events: none;
}

.navigation ul li a {
  position: relative;
  display: block;
  width: 100%;
  display: flex;
  text-decoration: none;
  color: var(--white);
}
.navigation ul li:hover a,
.navigation ul li.hovered a {
  color: #366b70;
}

.navigation ul li a .icon {
  position: relative;
  display: block;
  min-width: 60px;
  height: 60px;
  line-height: 75px;
  text-align: center;
}
.navigation ul li a .icon ion-icon {
  font-size: 1.75rem;
}

.navigation ul li a .title {
  position: relative;
  display: block;
  padding: 0 10px;
  height: 60px;
  line-height: 60px;
  text-align: start;
  white-space: nowrap;
}

/* --------- curve outside ---------- */
.navigation ul li:hover a::before,
.navigation ul li.hovered a::before {
  content: "";
  position: absolute;
  right: 0;
  top: -50px;
  width: 50px;
  height: 50px;
  background-color: transparent;
  border-radius: 50%;
  box-shadow: 35px 35px 0 10px var(--white);
  pointer-events: none;
}
.navigation ul li:hover a::after,
.navigation ul li.hovered a::after {
  content: "";
  position: absolute;
  right: 0;
  bottom: -50px;
  width: 50px;
  height: 50px;
  background-color: transparent;
  border-radius: 50%;
  box-shadow: 35px -35px 0 10px var(--white);
  pointer-events: none;
}
.main {
  position: absolute;
  width: calc(100% - 300px);
  left: 300px;
  min-height: 100vh;
  background: var(--white);
  transition: 0.5s;
}
.main.active {
  width: calc(100% - 80px);
  left: 80px;
}

.topbar {
  width: 100%;
  height: 60px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 10px;
}

.toggle {
  position: relative;
  width: 60px;
  height: 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 2.5rem;
  cursor: pointer;
}
.name{
    position: relative;
  text-transform: uppercase;
  margin: 5px 10px;
  text-align: center;
  color: #1a5257 ;
}


.notifications-container {
  width: 100%;
  padding: 50px 10px;
}
.notification-link {
  text-decoration: none;
  display: block;
  color: inherit;
}

.notification-card {

   width: 100%;
  max-width: 850px;
  min-height: 105px;
  background-color: #f3f7f8;
  border: 1px solid #1a5257;
  border-radius: 10px;
  display: flex;
  align-items: center;
  padding: 15px 20px;
  margin: 20px auto;
  transition: 0.3s ease;
  cursor: pointer;
}

.notification-card:hover {
  transform: scale(1.02);
}

.notification-info h3 {
   margin: 0;
  font-size: 18px;
   color: #c5a154;
}

.notification-info p {
   margin: 5px 0;
  font-size: 14px;
  color: #1a5257;
}



@media (max-width: 1100px) {

    .navigation {
        width: 80px;
    }
    .toggle{
      display: none;
    }

    .main {
        width: calc(100% - 80px);
        left: 80px;
    }
}

@media (max-width: 600px) {


   .navigation {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #fff;
      box-shadow: 4px 0 12px rgba(0, 0, 0, 0.10);
    border: none;
    z-index: 1000;
    transform: translateX(-100%);
    transition: transform 0.3s ease;
    overflow-y: auto;
}


.navigation.active {
    width: 250px;
    height: 100vh;
    background: #fff;
    transform: translateX(0);
}


.navigation ul {
    position: relative;
    width: 100%;
    height: auto;
    padding: 70px 10px 20px;
    margin: 0;
    display: flex;
    flex-direction: column;
}


.navigation ul li {
    width: 100%;
    height: 55px;
    margin: 0 0 5px 0;
    padding: 0;
    border-radius: 10px;
    background: transparent;
}

.navigation ul li a {
    width: 100%;
    height: 55px;
    display: flex;
    align-items: center;
    padding: 0 15px;
    color: #366b70;
}


.navigation ul li a .icon {
    width: 40px;
    min-width: 40px;
    height: 55px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.navigation ul li a .icon ion-icon {
    font-size: 1.55rem;
}


.navigation ul li a .title {
    display: block;
    margin-left: 10px;
    font-size: 14px;
    white-space: nowrap;
}


.navigation ul li:hover {
    background: #f5f5f5;
}

.navigation ul li:hover a {
    color: #366b70;
}

.navigation ul li a::before,
.navigation ul li a::after {
    display: none !important;
}

.main {
    width: 100%;
    left: 0;
    padding: 0 10px;
}

.main.active {
    width: 100%;
    left: 0;
}
.toggle {
    position: relative;
  width: 60px;
  height: 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  font-size: 2.5rem;
  cursor: pointer;
}
 .name{
    font-size: 14px;
  }  
}









    </Style>
</head>
<body>
     <!-- =============== Navigation ================ -->
     <div class="container">
     <?php
    include('navigation.php');
    ?>
        
       


      

<div class="main">
    <div class="topbar">
        <div class="toggle">
            <ion-icon name="menu-outline"></ion-icon>
        </div>

        <div class="name">
            <h2>Archiving Website</h2>
        </div>
        <div>
            <img src="img/uqu.png" class="img" width="60px" height="60px" style="margin-top: 30px;">
        </div>
    </div>


     <div class="notifications-container">

<?php
$select_notifications = "
    SELECT notifications.*, projects.name, projects.supervisor
    FROM notifications
    JOIN projects
    ON projects.id = notifications.project_id
    WHERE notifications.status = 0
";

$result_notifications = mysqli_query($connect, $select_notifications);

if ($result_notifications && mysqli_num_rows($result_notifications) > 0) {

    while ($raw = mysqli_fetch_assoc($result_notifications)) {

        $project_name = $raw['name'];
        $supervisor = $raw['supervisor'];
        $project_id = $raw['project_id'];

        echo "
        <a href='project_info.php?project_id=$project_id' class='notification-link'>

            <div class='notification-card'>

                <div class='notification-info'>

                    <h3>New Project Submission</h3>

                    <p><strong>Project:</strong> $project_name</p>

                    <p><strong> From Supervisor:</strong> $supervisor</p>

                    <p>A new project has been submitted and is awaiting your approval.</p>

                </div>

            </div>

        </a>
        ";
    }
}

?>

</div>



     
     </div>
      
      </div>






    <script>
        // add hovered class to selected list item
let list = document.querySelectorAll(".navigation li");

function activeLink() {
list.forEach((item) => {
item.classList.remove("hovered");
});
this.classList.add("hovered");
}

list.forEach((item) => item.addEventListener("mouseover", activeLink));

// Menu Toggle
let toggle = document.querySelector(".toggle");
let navigation = document.querySelector(".navigation");
let main = document.querySelector(".main");

toggle.onclick = function () {
navigation.classList.toggle("active");
main.classList.toggle("active");
};
document.addEventListener("click", function (event) {
    if (
        window.innerWidth <= 768 &&
        navigation.classList.contains("active") &&
        !navigation.contains(event.target) &&
        !toggle.contains(event.target)
    ) {
        navigation.classList.remove("active");
        main.classList.remove("active");
    }
});
    </script>



</body>
</html>