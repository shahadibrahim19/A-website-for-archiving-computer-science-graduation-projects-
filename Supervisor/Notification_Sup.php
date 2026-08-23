<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <!-- ====== ionicons ======= -->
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

.cards{
  padding-top:60px;
}
.card {
 width: 100%;
  max-width: 850px;
  min-height: 100px;
  background-color: #f3f7f8;
  border: 1px solid #1a5257;
  border-radius: 10px;
  display: flex;
  align-items: center;
  padding: 25px 20px;
  margin: 0 auto 20px;
  transition: 0.3s ease;
  cursor: pointer;

}

.card:hover {

  transform: scale(1.03);

}
 


.card-info h3 {

  margin: 0;
  font-size: 18px;
  color: #c5a154;

}

.card-info p {

  margin: 5px 0;
  font-size: 14px;
  color: #1a5257;

}



#card4 {

  background-color: #DB0000;
 

}



@media (max-width: 1023px) {


   .main {
        width: calc(100% - 80px);
        left: 80px;
    }

    .navigation {
        width: 80px;
    }

    .toggle {
        display: none;
    }

   .card {

        width: 90%;
        max-width: 850px;
        margin: 35px auto 20px;
        padding: 22px 18px;

}
}
 @media (max-width: 641px) {

     .navigation {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #fff;
    border: none;
  box-shadow: 4px 0 12px rgba(0, 0, 0, 0.10);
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

   .card {

        width: calc(100% - 30px);
        max-width: none;
        min-height: 120px;
        padding: 18px 15px;
        margin: 30px auto 20px;
      

    }



    .card-info {

        min-width: 0;

    }

    .card-info h3 {

        font-size: 16px;
        margin-bottom: 7px;

    }

    .card-info p {

        font-size: 13px;
        margin: 4px 0;

    }

  

 }


    </Style>
</head>
<body>
     <!-- =============== Navigation ================ -->
     <div class="container">
     <?php
include("navigation.php");
?>
        </div>
        

<div class="main">
    <div class="topbar">
        <div class="toggle">
            <ion-icon name="menu-outline"></ion-icon>
        </div>

        <div class="name">
            <h2>Archiving Website</h2>
        </div>
        <div>
            <img src="imges/uqu.png" class="img" width="60px" height="60px" style="margin-top: 30px;">
        </div>
    </div>
    


    <?php

include"../connect/connection.php";                
$select = "select * from notifications ";

$select2 = mysqli_query($connect, $select);
$id=null;
$status = null;
 ?>
 <div class="cards">
 <?php
while($raw=mysqli_fetch_array($select2)){
  $id = $raw['project_id'];
  $status = $raw['status'];

  $select3 = "select name from projects where id=$id";
  $select_project_name= mysqli_query($connect,$select3);
  $fetch_name = mysqli_fetch_assoc($select_project_name);
  $name = $fetch_name["name"];
  if($status==1){
    echo "  
  
    <div class='card' id='card2'>
    <div class='card-info'>
    <h3>Accept Upload Projects</h3>
    <p>Name project: $name</p>
    <p>your Project have Uploaded in Archiving Website</p>
    </div>
    
  </div>";

  }elseif($status==0){
    echo " 
    
     <div class='card' id='card3'>
    <div class='card-info'>
      <h3>Project in progress</h3>
      <p>Name project: $name</p>
      <p>The information Project will be reviewed</p>
    </div>
    
   
  </div>";
  }else{
    echo " 
    
    <div class='card' id='card4'>
    <div class='card-info'>
    <h3>Reject Upload Projects</h3>
    <p>Name project: $name</p>
    <p>your Project is missing some information</p>
    </div>
   
  
  </div>";

  }
}

?>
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
    if (window.innerWidth <= 600) {
        if (
            navigation.classList.contains("active") &&
            !navigation.contains(event.target) &&
            !toggle.contains(event.target)
        ) {
            navigation.classList.remove("active");
            main.classList.remove("active");
        }
    }
});
    </script>
</body>
</html>