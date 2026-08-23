

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="editaccount.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <script
    src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js">
    </script>
     <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
     <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
     <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
     <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.min.css">
</head>
<body>
  <div class="container">
   
    <!-- =============== Navigation ================ -->
    <div class="container">
    <?php
   # header("location:Account_Sup.php?uname=$username");
   include("../connect/connection.php");
   if(isset($_GET["projectID"])){
     $username=$_GET["uname"];
     $project_id=$_GET["projectID"] ;
     $select_project_id = "select * from projects where id=$project_id ";
     $select_project_id1 = mysqli_query($connect, $select_project_id);
 $raw=mysqli_fetch_array($select_project_id1);
$proj_id=$raw['id'];
$projectname= $raw["name"];
$students= $raw["students"];
$abstract= $raw["abstract"];
$project_year= $raw["project_year"];
$project_type= $raw["project_type"];
$project_img= $raw["img"];

   }

    
   ?>
  </div>
</div>
<?php


if(isset($_POST["submit"])){

  $update_query = null;
  if(!empty($_FILES["image"]["name"])){
    $target_dir = "img/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $check = getimagesize($_FILES["image"]["tmp_name"]);
    if ($check !== false) {
        
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
          $target_file=$_FILES["image"]["name"]; 

          }
  
        } else {
            echo "<script>
                    alert('image error');
                  </script>";
        }
        $target_file=$_FILES["image"]["name"];
        
      }else {
        
      }
      
      $project_id=$_GET["projectID"] ;
      
    
     $projectname = mysqli_real_escape_string($connect, $_POST["name"]);
    $students = mysqli_real_escape_string($connect, $_POST["students"]);
    $abstract = mysqli_real_escape_string($connect, $_POST["abstract"]);
   $project_year = mysqli_real_escape_string($connect, $_POST["project_year"]);
   $project_type1 = mysqli_real_escape_string($connect, $_POST["project_type"]);

      $update_query1 = "UPDATE projects SET name='$projectname',students='$students',project_type='$project_type1',project_year=$project_year,abstract='$abstract',img='$target_file' where id=$project_id ";
      $update_query = "UPDATE projects SET name='$projectname',students='$students',project_type='$project_type1',project_year=$project_year,abstract='$abstract' where id=$project_id";
      if(empty($_FILES["image"]["name"])){
        $result = mysqli_query($connect, $update_query);
      }else{
        $result = mysqli_query($connect, $update_query1);

      }
        if ($result) {
        echo "
        <script>
          alert('Update Don');
        </script>
        ";
        header("location:Upload_Sup.php?uname=$username");
        }
  
  }

    

  
?>
    <main class="main">
      

        <div class="main-content">
            <div class="container-acc mt-7">
              <!-- Table -->
              <h2 class="mb-5">Edit Project </h2>
              
              <div class="row">
                      <header>
                       
                           
                        </header>
                      </div>
                    </div>
                    <div class="card-body">
                      <form method="POST"  enctype="multipart/form-data">
                        <div class="avatar-upload">
                          <div class="avatar-preview">
                            <div id="imagePreview" style="background-image: url(img/<?php echo $project_img;?>);background-position: center; background-repeat: no-repeat; background-size: cover;">
                              <div class="avatar-edit">
                                  <input type='file' id="imageUpload" name="image" accept=".png, .jpg, .jpeg" />
                                  <label for="imageUpload"></label>
                            </div>
                                </div>
                                </div>
                                 <div class="card-header">
                               <input type="submit" name="submit" value="Save" class="btn btn-sm btn-primary" >
                               </div>
                            </div>
                        <h6 class="heading-small text-muted mb-4">Project information</h6>
                              <div class="pl-lg-4">
                          <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                  <label class="form-control-label" for="input-first-name">Project name</label>
                                  <input type="text" id="input-first-name" name="name" value="<?php echo $projectname; ?>" class="form-control form-control-alternative" placeholder="First name" >
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group focused">
                                  <label class="form-control-label" for="input-last-name">Students</label>
                                  <input type="text" id="input-last-name" name="students" value="<?php echo $students; ?>" class="form-control form-control-alternative" placeholder="Last name" >
                                  
                                  
                                </div>
                              </div>
                            </div>
                        
                          <div class="row">
                              <div class="col-lg-6">
                                <div class="form-group">
                                  <label class="form-control-label" for="input-email">Project type</label>
                                  <select id="type" name="project_type" required class="form-control form-control-alternative" >
                                  <?php
                                    if($project_type == "Artificial Intelligence"){
                                      echo"<option selected value='Artificial Intelligence'>Artificial Intelligence</option>";
                                    }else{
                                      echo"<option  value='Artificial Intelligence'>Artificial Intelligence</option>";
                                    }

                                    if($project_type == "Web Development"){
                                      echo"<option selected value='Web Development'>Web Development</option>";
                                    }else{
                                      echo"<option  value='Web Development'>Web Development</option>";
                                    }

                                    if($project_type == "Mobile App Development"){
                                      echo"<option selected value='Mobile App Development'>Mobile App Development</option>";
                                    }else{
                                      echo"<option  value='Mobile App Development'>Mobile App Development</option>";
                                    }
                                    if($project_type == "Data Science"){
                                      echo"<option selected value='Data Science'>Data Science</option>";
                                    }else{
                                      echo"<option  value='Data Science'>Data Science</option>";
                                    }
                                    if($project_type == "Internet of Things"){
                                      echo"<option selected value='Internet of Things'>Internet of Things</option>";
                                    }else{
                                      echo"<option  value='Internet of Things'>Internet of Things</option>";
                                    } 
                                  ?>
                                    
                                  </select>
                                  
                                </div>
                              </div>
                            <div class="col-lg-6">
                              <div class="form-group focused">
                                <label class="form-control-label" for="contact">Project Year</label>
                                
                                <input type="text" id="phoneNumber" name="project_year" value="<?php echo $project_year; ?>" placeholder="Enter project year" class="form-control form-control-alternative"  >
                                
                              </div>
                            </div>
                            
                            
                          </div>
                        </div>
                        <hr class="my-4">
                        <!-- Description -->
                        <h6 class="heading-small text-muted mb-4">About Project</h6>
                        <div class="pl-lg-4">
                          <div class="form-group focused">
                            <label>Abstract</label>
                            <textarea rows="4" name="abstract" class="form-control form-control-alternative"  placeholder="A few words about you ..."><?php echo $abstract; ?></textarea>
                          </div>
                        </div>
                       
                      </form>
                    </div>
                   </div>
                   </div>

        </main>
        </body>
      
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

    </script>
        </html>