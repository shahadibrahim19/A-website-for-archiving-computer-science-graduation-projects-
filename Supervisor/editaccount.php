

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit account</title>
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
    <?php
   # header("location:Account_Sup.php?uname=$username");
   include("../connect/connection.php");
   if(isset($_GET["uname"])){
     $username=$_GET["uname"];
     $select_project_id = "select * from users where username like '$username'";
     $select_project_id1 = mysqli_query($connect, $select_project_id);
 $raw=mysqli_fetch_array($select_project_id1);
$user_id=$raw['id'];
$first_name= $raw["first_name"];
$last_name= $raw["last_name"];
 $academic_rank= $raw["academic_rank"];
$specialization = $raw["specialization"];
$contact_number= $raw["contact_number"];
$about_me= $raw["about_me"];
$user_image= $raw["img"];

   }

    


if(isset($_POST["submit"])){

  $update_query = null;
  if(!empty($_FILES["image"]["name"])){
    $target_dir = "../img_users/";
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
      
      $username = $_POST["username"];
      $select_project_id = "select * from users where username like '$username'";
      $select_project_id1 = mysqli_query($connect, $select_project_id);
      $raw=mysqli_fetch_array($select_project_id1);
      $user_id=$raw['id'];
      
      $first_name= $_POST["first_name"];
      $last_name= $_POST["last_name"];
       $academic_rank= $_POST["academic_rank"];
      $specialization = $_POST["specialization"];
      $contact_number= $_POST["contact_number"];
      $about_me= $_POST["about_me"];
      $user_image= $_POST["img"];
      $update_query = "UPDATE users SET img='$target_file', first_name ='$first_name',last_name ='$last_name',academic_rank='$academic_rank', specialization='$specialization', contact_number ='$contact_number', about_me ='$about_me' WHERE id =$user_id";
      $update_query1 = "UPDATE users SET first_name ='$first_name',last_name ='$last_name',academic_rank='$academic_rank', specialization='$specialization', contact_number ='$contact_number', about_me ='$about_me' WHERE id =$user_id";
      if(empty($_FILES["image"]["name"])){
        $result = mysqli_query($connect, $update_query1);
      }else{
        $result = mysqli_query($connect, $update_query);

      }
        if ($result) {
        echo "
        <script>
          alert('Update Don');
        </script>
        ";
        header("location:Account_Sup.php?uname=$username");
        }
  
  }

    

  
?>
  
       <main>
        <div class="">
            <div class="container-acc mt-7">
              <!-- Table -->
              <h2 class="mb-5">Edit Account </h2>
              
              <div class="row">
                
                    <div class="card-body">
                      <form method="POST"  enctype="multipart/form-data">
                        <div class="avatar-upload">
                          <div class="avatar-preview">
                            <div id="imagePreview" style="background-image: url(../img_users/<?php echo $user_image;?>);background-position: center; background-repeat: no-repeat; background-size: cover;">
                              <div class="avatar-edit">
                                  <input type='file' id="imageUpload" name="image" accept=".png, .jpg, .jpeg" />
                                  <label for="imageUpload"></label>
                              </div>
                                </div>
                                </div>
                        <div class="card-header">
                        <input type="submit" name="submit" value="Save" class="btn btn-primary" >
                          </div>
                          </div>
                        <h6 class="heading-small text-muted mb-4">Supervisor Information</h6>
                       
                              <div class="pl-lg-4">
                          <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                  <label class="form-control-label" for="input-first-name">First name</label>
                                  <input type="text" id="input-first-name" name="first_name" value="<?php echo $first_name; ?>" class="form-control form-control-alternative" placeholder="First name" >
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group focused">
                                  <label class="form-control-label" for="input-last-name">Last name</label>
                                  <input type="text" id="input-last-name" name="last_name" value="<?php echo $last_name; ?>" class="form-control form-control-alternative" placeholder="Last name" >
                                </div>
                              </div>
                            </div>
                                <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group focused">
                                  <label class="form-control-label" for="input-academic_rank">Academic </label>
                                  <input type="text" id="input-academic_rank" name="academic_rank" value="<?php echo $academic_rank; ?>" class="form-control form-control-alternative" placeholder="academic" >
                                </div>
                              </div>
                              <div class="col-lg-6">
                                <div class="form-group focused">
                                  <label class="form-control-label" for="input-specialization">Specialization</label>
                                  <input type="text" id="input-specialization" name="specialization" value="<?php echo $specialization; ?>" class="form-control form-control-alternative" placeholder="specialization" >
                                </div>
                              </div>
                            </div>
                        
                          <div class="row">
                            <div class="col-lg-6">
                              <div class="form-group focused">
                                <label class="form-control-label" for="contact">Contact Number</label>
                                
                                <input type="text" id="phoneNumber" name="contact_number" value="<?php echo $contact_number; ?>" placeholder="Enter phone number" class="form-control form-control-alternative"  >
                                <input type="text" id="username" name="username" value="<?php echo $username; ?>" placeholder="Enter phone number" class="form-control form-control-alternative" style="display: none;"  >
                                
                              </div>
                            </div>
                            <div class="col-lg-6">
                              <div class="form-group">
                                <label class="form-control-label" for="input-email">Email address</label>
                                <input type="email" id="input-email" name="email"   class="form-control form-control-alternative" placeholder="admin@example.com">
                              </div>
                            </div>
                            
                          </div>
                        </div>
                        <hr class="my-4">
                        <!-- Description -->
                        <h6 class="heading-small text-muted mb-4">About me</h6>
                        <div class="pl-lg-4">
                          <div class="form-group focused">
                            <label>About Me</label>
                            <textarea rows="4" name="about_me" class="form-control form-control-alternative"  placeholder="A few words about you ..."><?php echo $about_me; ?></textarea>
                          </div>
                        </div>
                      
                      </form>
                    </div>
                   </div>
                   </div>

        </main>
        </body>
        <script src=""  >



        </script> 
        </html>