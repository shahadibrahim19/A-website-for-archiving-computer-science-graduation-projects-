<!DOCTYPE html>
<html>
<head>
    <title>إدخال بيانات المشروع</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f2f2;
            
            background-color: #366b70;
        }
        form {
            max-width: 500px;
            margin: 0 auto;
            background-color: #f2f2f2;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #c5a154;
        }
        label {
            display: block;
            margin-bottom: 10px;
            margin-top: 10px;
           
        }
        input[type="text"],
        textarea {
            width: 95.50%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        select[name="type"]{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        select[name="supervisor"]{
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <?php
 $type2='n';

if(isset($_POST['submit'])){ 
$dir=dirname(__FILE__) . "/upload/";

$path1=$_FILES['upload']['tmp_name'];
$name1=$_FILES['upload']['name'];
$size1=$_FILES['upload']['size'];
$error1=$_FILES['upload']['error'];
$type1=$_FILES['upload']['type'];

    move_uploaded_file($path1,"upload/".$name1);
  


$dir=dirname(__FILE__) . "/img/";

$path2=$_FILES['img']['tmp_name'];
$name2=$_FILES['img']['name'];
$size2=$_FILES['img']['size'];
$erro21=$_FILES['img']['error'];
$type2=$_FILES['img']['type'];

    move_uploaded_file($path2,"img/".$name2);
    if($type2=='image/jpeg'){

       $img1=$name2;
    }
  
  



}



if($type2=='image/jpeg'){

        // إنشاء اتصال بقاعدة البيانات
        include('../connect/connection.php');
        // التحقق من إرسال البيانات عبر النموذج
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
          $name = mysqli_real_escape_string($connect, $_POST["name"]);
         $supervisor = mysqli_real_escape_string($connect, $_POST["supervisor"]);
        $students = mysqli_real_escape_string($connect, $_POST["students"]);
       $type = mysqli_real_escape_string($connect, $_POST["type"]);
       $year = mysqli_real_escape_string($connect, $_POST["year"]);
       $abstract = mysqli_real_escape_string($connect, $_POST["abstract"]);

            // استعلام SQL لإدخال البيانات في جدول المشاريع
            $sql = "INSERT INTO projects (name,supervisor, students, project_type, project_year, abstract,img,files) VALUES ('$name','$supervisor', '$students', '$type', '$year', '$abstract','$img1' ,'$name1')";            
            if ($connect->query($sql) === TRUE) {

                echo "تمت إضافة بيانات المشروع بنجاح!";
                $select_project_id = "select id from projects where name='$name'";
                $select_project_id1= mysqli_query($connect,$select_project_id);
                $fetch_id = mysqli_fetch_assoc($select_project_id1);
                $id = $fetch_id["id"];
                echo $id;
                $sql2 = "INSERT INTO notifications (project_id,message,status) VALUES ($id,'A new project has been added from $supervisor',0)";
                $execute = mysqli_query($connect,$sql2);
            } else {
                echo "حدث خطأ أثناء إضافة بيانات المشروع: " . $connect->error;
            }
            
            $connect->close();
        }
    }
    ?>



    <form method="POST" action="<?php echo $_SERVER["PHP_SELF"]; ?>" enctype="multipart/form-data">
        <h2>Project Questionnaire</h2>
        <label for="superviso">Project Name:</label>
        <input type="text" name="name" id="name" required>
        <label for="type">Name Supervisor:</label>
        <select id="supervisor" name="supervisor" required>
            <option value=<?php echo $_GET["uname"] ?? "" ; ?>><?php echo $_GET["uname"]  ?? "" ; ?></option>
        </select>

        <label for="students">Participating Students</label>
        <input type="text" name="students" id="students" required>

        <label for="type">Project Type:</label>
        <select id="type" name="type" required>
            <option value="Artificial Intelligence">Artificial Intelligence</option>
            <option value="Mobile App Development">Mobile App Development</option>
            <option value="Web Development">Web Development</option>
            <option value="Imternet of Thongs">Internet of Things</option>
            <option value="Data Science">Data Science</option>
        </select>

        <label for="year">Project year:</label>
        <input type="text" name="year" id="year" required>

        <label for="abstract">Project Description:</label>
        <textarea name="abstract" id="abstract" required></textarea>

        <label for="file">Upload Project File:</label>
        <input type="file" name="upload" id="file" required>

        <label for="file">Upload Project imge :</label>
        <input type="file" name="img" id="img" required>

           <!--
        <label for="file"> تحميل صورة المشروع</label>
        <input type="file" name="imgproject" id="file" value="تحميل صوره " required>
-->
        
        <input type="submit" name="submit" value="إرسال">
    </form>
</body>
</html>