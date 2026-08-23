<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
      <link rel="stylesheet" href="Account_St.css">
     <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
     <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>




</head>
<body>


   <div class="container">

        <!-- =============== Navigation ================ -->
               <?php
   
    include("navigation.php");
    ?>
     
 
   

        <!-- ================= Main ================= -->
     
        <div class="main">

              <div class="topbar">
                <div class="toggle">
                   <ion-icon name="menu-outline"></ion-icon>
                </div>
                <div class="name">
                    <h2>Archiving Website</h2>
                </div>
                <div>
                    <img
                        src="imges/uqu.png" class="img" width="60px"height="60px" style="margin-top: 30px;">
                </div>
            </div>

     <!-- =============== Navigation ================ -->
   <div class="details">

    <div class="ProjectUpload">

        <div class="cardHeader">
            <h2>My Activity</h2>
        </div>

        <!-- ================= TABS ================= -->
     <div class="activity-tabs">

    <button type="button" class="tab-btn active" data-tab="downloaded">
        Downloaded Projects
    </button>

    <button type="button" class="tab-btn" data-tab="favorites">
        Favorites
    </button>

    <button type="button" class="tab-btn" data-tab="comments">
        Comments
    </button>

</div>


        <!-- ================================================= -->
        <!-- DOWNLOADED PROJECTS -->
        <!-- ================================================= -->

        <div id="downloaded" class="tab-content active">

            <table>
                <thead>
                    <tr>
                        <td>Project Name</td>
                        <td>Time</td>
                    </tr>
                </thead>

                <tbody>

                <?php

                $name = $_GET['uname'];

                include "../connect/connection.php";

                $query = "
                    SELECT nameproject, time
                    FROM activty
                    WHERE nameuser='$name'
                    ORDER BY time DESC
                ";

                $result = mysqli_query($connect, $query);

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                        $name2 = htmlspecialchars($row["nameproject"]);
                        $time = htmlspecialchars($row["time"]);

                        echo "
                        <tr>
                            <td>$name2</td>
                            <td>$time</td>
                        </tr>
                        ";
                    }

                } else {

                    echo "
                    <tr>
                        <td colspan='2' class='empty-message'>
                            No downloaded projects
                        </td>
                    </tr>
                    ";
                }

                ?>

                </tbody>
            </table>

        </div>


        <!-- ================================================= -->
        <!-- FAVORITES -->
        <!-- ================================================= -->

        <div id="favorites" class="tab-content">

            <table>
                <thead>
                    <tr>
                        <td>Project Name</td>
                    </tr>
                </thead>

                <tbody>

                <?php

               $query = "
              SELECT project_id
              FROM `like`
             WHERE username='$name'
              AND status=1
              ";

                $result = mysqli_query($connect, $query);

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                        $project_id = $row["project_id"];

                        $project_query = "
                            SELECT name
                            FROM projects
                            WHERE id=$project_id
                        ";

                        $project_result = mysqli_query($connect, $project_query);
                        $project = mysqli_fetch_assoc($project_result);

                        if ($project) {

                            $project_name = htmlspecialchars($project["name"]);

                            echo "
                            <tr>
                                <td>$project_name</td>
                            </tr>
                            ";
                        }
                    }

                } else {

                    echo "
                    <tr>
                        <td class='empty-message'>
                            No favorite projects
                            </td>
                    </tr>
                    ";
                }

                ?>

                </tbody>
            </table>

        </div>


        <!-- ================================================= -->
        <!-- COMMENTS -->
        <!-- ================================================= -->

        <div id="comments" class="tab-content">

            <table>
                <thead>
                    <tr>
                        <td>Project Name</td>
                        <td>Comment</td>
                        <td>Date</td>
                    </tr>
                </thead>

                <tbody>

                <?php

                $query = "
                    SELECT comment, date, reply_id
                    FROM tb_data
                    WHERE comment != ''
                    AND name='$name'
                    ORDER BY date DESC
                ";

                $result = mysqli_query($connect, $query);

                if (mysqli_num_rows($result) > 0) {

                    while ($row = mysqli_fetch_assoc($result)) {

                        $comment = htmlspecialchars($row["comment"]);
                        $date = htmlspecialchars($row["date"]);
                        $project_id = $row["reply_id"];

                        $project_query = "
                            SELECT name
                            FROM projects
                            WHERE id=$project_id
                        ";

                        $project_result = mysqli_query($connect, $project_query);
                        $project = mysqli_fetch_assoc($project_result);

                        $project_name = $project
                            ? htmlspecialchars($project["name"])
                            : "Unknown Project";

                        echo "
                        <tr>
                            <td>$project_name</td>
                            <td>$comment</td>
                            <td>$date</td>
                        </tr>
                        ";
                    }

                } else {

                    echo "
                    <tr>
                        <td colspan='3' class='empty-message'>
                            No comments
                        </td>
                    </tr>
                    ";
                }

                ?>

                </tbody>
            </table>

        </div>

    </div>

</div>

  
    <script src="student.js">
    </script>
 </body>
</html>
