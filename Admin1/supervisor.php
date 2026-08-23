<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content ="width=device-width, initial-scale=1.0">
  <title>Supervisor </title>
   <link rel="stylesheet" href="dashboardstyle.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
   <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
   <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
 
   <style>
      
        
     
  .content-profile{
   
      display: grid;
   grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 25px;
	width: 100%;
   margin-top: 40px; 
   justify-items: center;
   margin-bottom: 40px;
   padding:10px;
 
}

.profile {
	
	    width:280px;
    min-height:320px;
    padding:2rem;
    border-radius:12px;
    background:#fff;
    border:1px solid #1a5257;
    box-shadow:0 5px 20px rgba(0,0,0,.08);

    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:space-between;

    transition:.3s;
			
}
			
 

     

.profile:hover{
 

  transform: scale(1.1);
}
  .box-avatar{
    width: 100px;
				height: 100px;
				border-radius: 50%;
				margin: 0px auto;
				overflow: hidden;	 
  }   

          .no-name {
					display: flex;
					align-items: center;
					justify-content: center;
					text-align: center;
					color:  white;
					font-size: 1.5em;
					font-weight: 600;
					text-transform: uppercase;
					width: 100%;
					height: 100%;
					background: #aca8a8;
				}
			
			
			.info {
				
             display: flex;
             flex-direction: column;
             align-items: center;
             justify-content: center;
             text-align: center;
             gap:10px;
				
				.bio-name {
					
				
					font-size: 16px;
				   margin:0;
				}
				
				.bio-position {
				    font-size: 12px;
                margin: 0;
               
					
				}
			}

      .actions {
				margin-top: .75em;
				padding-top: 1em;
				width: 100%;
				border-top: 1px solid #dfd9d9;
				display: flex;
				align-items: center;
				justify-content: space-between;
      }
      .btn-account{
        border: none;
        background-color: #fff;
      }
			.btn-account ion-icon{
        color: #4f4f4f;
        width: 20px;
      height: 20px;
      cursor: pointer;
      }

    

.modal {
  display: none;
  position: fixed;
  z-index: 1;
  padding-top: 100px;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;

  background-color: rgba(0, 0, 0, 0.4);
}
.modal-content {
  background-color: #f3f7f8;
  margin: auto;
  padding: 30px;
  width: 50%;
  text-align: center;
  color: #1a5257;
  border-radius: 0.5rem;
  box-shadow: rgba(255,255,255,0.25) 0 0 0 0.5rem;
}
.close {
  color: #d8e0e2;
  font-size: 28px;
  font-weight: bold;
  cursor: pointer;

}
h1{


color: #366b70;
font-weight: 600;
}
.m-btn {
 display: inline-block;
 padding: 12px 24px;
 border: 1px solid #4f4f4f;
 border-radius: 4px;
 transition: all 0.2s ease-in;
 position: relative;
 overflow: hidden;
 font-size: 19px;
 color: black;
 z-index: 1;
}

.m-btn:before {
 content: "";
 position: absolute;
 left: 50%;
 transform: translateX(-50%) scaleY(1) scaleX(1.25);
 top: 100%;
 width: 140%;
 height: 180%;
 background-color: rgba(0, 0, 0, 0.05);
 border-radius: 50%;
 display: block;
 transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
 z-index: -1;
}

.m-btn:after {
 content: "";
 position: absolute;
 left: 55%;
 transform: translateX(-50%) scaleY(1) scaleX(1.45);
 top: 180%;
 width: 160%;
 height: 190%;
 background-color: #39bda7;
 border-radius: 50%;
 display: block;
 transition: all 0.5s 0.1s cubic-bezier(0.55, 0, 0.1, 1);
 z-index: -1;
}

.m-btn:hover {
 color: #ffffff;
 border: 1px solid #39bda7;
}

.m-btn:hover:before {
 top: -35%;
 background-color: #39bda7;
 transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
}

.m-btn:hover:after {
 top: -45%;
 background-color: #39bda7;
 transform: translateX(-50%) scaleY(1.3) scaleX(0.8);
}







.main-header {
   display: flex;
   align-items: center;
   justify-content: space-between;
   margin: 2em 1.5em;
   gap: 20px;
}

.main-search {
   display: block;
   position: relative;
   width: 280px;
}

input[type="search"] {
   width: 100%;
   height: 50px;
   box-sizing: border-box;
   border: none;
   outline: none;
   background: #f3f7f8;
   padding: 0 20px 0 45px;
   border-radius: 12px;
   font-size: 14px;
}

input[type="search"]::placeholder {
   font-size: 0.875rem;
   font-weight: 400;
   color: hsl(231, 16%, 69%);
}

.icon-search {
   position: absolute;
   left: 16px;
   top: 30%;
   transform: translateY(-20%);
   width: 17px;
   height: 17px;
}



.title-user{
   display: block;
}
.title-user p{
   color: #4f4f4f;
}



.team {
   text-align: center;
   margin-left: 1.20em;
}

@media (min-width: 48em) {

   .main-header {
      justify-content: space-between;
      margin: 3em 2em;
   }

   .main-search {
      display: block;
      width: 280px;
   }

   .team {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin: 2em;
   }


}
@media (max-width: 47.99em) {

   .main-header {
      flex-direction: column;
      align-items: stretch;
      margin: 1.5em 1em;
      gap: 15px;
   }

   .main-search {
      width: 100%;
      margin-top: 1em;
   }

   input[type="search"] {
      width: 100%;
      height: 48px;
   }

   .team {
      margin: 1.5em 1em;
      text-align: center;
   }

   .title-user h1 {
      font-size: 1.5rem;
   }

   .title-user p {
      font-size: 0.9rem;
   }

   .content-profile {
      grid-template-columns: 1fr;
      gap: 20px;
      padding: 10px;
   }

   .profile {
      width: 280px;
      max-width: 100%;
      box-sizing: border-box;
   }
}

</style>
   
</head>
<body> 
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
                   
   
  
     <?php 
      $name3=$_GET['uname'] ?? '';
     ?>
       
   
      <div class="content-profile">
      <?php

                include('../connect/connection.php');
             
             if(isset($_GET['search'])){
               $user=$_GET['search'];
                $select_project_id = "select * from users where role='Supervisor' and first_name LIKE('%$user%') ";
                   $select_project_id1= mysqli_query($connect,$select_project_id);
                   
                

                          if($select_project_id1===null){
                             
                          }
                          else{
                            while($raw=mysqli_fetch_array($select_project_id1)){

                              $name=$raw['username'];
                              $id=$raw['id'];
                              $img=$raw['img'];
                              $last_name=$raw['last_name'];
                              $first_name=$raw['first_name'];
                              $academic_rank=$raw['academic_rank'];
                              $specialization=$raw['specialization'];
                              echo "
            <div class='profile 'id='card-template' >
              <div class='box-avatar'>
                <span class='no-name'style='background-image: url(../img_users/$img);background-position: center; background-repeat: no-repeat;background-size: cover;'></span>
              </div>
                    <div class='info'>
                      <h2  id='name'class='bio-name'>$first_name $last_name</h2>
                      <p class='bio-position'> $academic_rank</p>
                     <p class='bio-position'> $specialization </p>
                     
                      </div>
                     
              <div class='actions'>
                <button class='btn-account'><ion-icon name='eye-outline'></ion-icon></button>
                <button class='btn-account' ><ion-icon name='mail-outline'></ion-icon></button>
                <button class='btn-account' onclick='openModal($id, \"$uname\")'><ion-icon name='trash-outline'></ion-icon></button>
                 </div> 
            </div>
            "
            ;
            

}
}
}               
?>
 </div>
   <div class="team">
        <div class="title-user">
       <?php
       include('../connect/connection.php');

       $check_username = mysqli_query($connect, "SELECT * FROM users where role ='supervisor'");
       $rowCount1 = mysqli_num_rows($check_username);

       ?>
        <h1>Supervisors Accounts</h1>
        <p> Number Of Supervisors <?php echo $rowCount1; ?></p>
        </div>
    
     
     
       
      <form action='' method='get'>
      <div class="main-search">
         <input name='search' type="search" autocomplete="off" type="text" placeholder="Type here..." id="search" size="25"  />
         <button name ="uname" value=<?php echo $name3; ?> type="submit"  ></button>
         <span class="icon-search">
            <svg width="17" height="17" fill="none" xmlns="http://www.w3.org/2000/svg">
               <path d="M13.494 12.006a7.275 7.275 0 001.487-4.462C14.981 3.4 11.688 0 7.544 0S0 3.4 0 7.544s3.4 7.544 7.544 7.544c1.7 0 3.294-.532 4.462-1.488l3.188 3.188c.212.212.531.318.743.318.213 0 .532-.106.744-.319a1.027 1.027 0 000-1.487l-3.187-3.294zm-5.95.85c-2.975 0-5.419-2.337-5.419-5.312s2.444-5.419 5.419-5.419c2.975 0 5.419 2.444 5.419 5.419 0 2.975-2.444 5.312-5.42 5.312z" fill="#A4A8BD" />
            </svg>
         </span> 
      </div>
      </form>
      

   </div>
   
        <section class="content">
         <div id="searchResults"></div>
          <div id="cards-wrapper" class="cards-wrapper">

          </div>
          <div class="content-profile">

          <?php
                include('../connect/connection.php');

                $select_project_id = "select * from users where role='supervisor' ";
                   $select_project_id1= mysqli_query($connect,$select_project_id);
                   
                

                          if($select_project_id1===null){
                             
                          }
                          else{
                            while($raw=mysqli_fetch_array($select_project_id1)){

                              $name=$raw['username'];
                              $id=$raw['id'];
                              $img=$raw['img'];
                              $last_name=$raw['last_name'];
                              $first_name=$raw['first_name'];
                              $academic_rank=$raw['academic_rank'];
                              $specialization=$raw['specialization'];
                              echo "
            <div class='profile 'id='card-template' >
              <div class='box-avatar'>
                <span class='no-name'style='background-image: url(../img_users/$img);background-position: center; background-repeat: no-repeat;background-size: cover;'></span>
              </div>
                    <div class='info'>
                      <h2  id='name'class='bio-name'>$first_name $last_name</h2>
                      <p class='bio-position'> $academic_rank </p>
                       <p class='bio-position'> $specialization </p>
                      </div>
              <div class='actions'>
                <button class='btn-account'><ion-icon name='eye-outline'></ion-icon></button>
                <button class='btn-account' ><ion-icon name='mail-outline'></ion-icon></button>
                <button class='btn-account' onclick='openModal($id, \"$uname\")'><ion-icon name='trash-outline'></ion-icon></button>
                 </div> 
            </div>
            "
            ;
            

}
}
?>


<?php

          if (isset($_GET["id"])) {

      $id1 = (int)$_GET["id"];
    $uname = $_GET["uname"] ?? '';

    $delete_login = "DELETE FROM login WHERE user_id=$id1";
    $result_login = mysqli_query($connect, $delete_login);

    if (!$result_login) {
        echo "Error deleting from login: " . mysqli_error($connect);
    } else {

       
        $delete_user = "DELETE FROM users WHERE id=$id1";
        $result_user = mysqli_query($connect, $delete_user);

        if (!$result_user) {
            echo "Error deleting from users: " . mysqli_error($connect);
        } else {

            echo "<script>
                alert('Deleted successfully');
                window.location.replace('supervisor.php?uname=" . urlencode($uname) . "');
            </script>";
        }
    }
}

?>
            
          
              
   <div id="myModal" class="modal">
    <div class="modal-content">

        <span class="close" onclick="closeModal()">&times;</span>

        <h1>Delete Account</h1>

        <br>

        <p>Are you sure you want to delete this account?</p>

        <br>

         <button class="m-btn" onclick="deleteAccount()">Delete</button>
        <button class="m-btn" onclick="closeModal()">Cancel</button>

    </div>
</div>


         
              
               </section>
               </div>
               
                              
                                
                                     
                                 
                            
                              
 <script>
 let list = document.querySelectorAll(".navigation .list ");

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
                    
                    
let selectedId = null;
let selectedUname = '';

function openModal(id, uname) {
    selectedId = id;
    selectedUname = uname;

    document.getElementById("myModal").style.display = "block";
}

function closeModal() {
    document.getElementById("myModal").style.display = "none";
}

function deleteAccount() {
    if (selectedId !== null) {
        window.location.href =
            "supervisor.php?id=" + selectedId +
            "&uname=" + encodeURIComponent(selectedUname);
    }
}






 </script>              
     
      </body> 
     </html>