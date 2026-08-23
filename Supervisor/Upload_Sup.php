
<?php
include('../connect/connection.php');

$username = $_GET["uname"] ?? "";

/* ================= DELETE PROJECT ================= */

if (isset($_GET["delete_id"])) {
    $delete_id = (int) $_GET["delete_id"];
    // Delete notifications related to the project
    $delete_notifications = "DELETE FROM notifications WHERE project_id = $delete_id";
    mysqli_query($connect, $delete_notifications);
    // Delete project
    $delete_project = "DELETE FROM projects WHERE id = $delete_id";
    $result = mysqli_query($connect, $delete_project);
    if ($result) {
        header("Location: Upload_Sup.php?uname=" . urlencode($username));
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
   <head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archiving Website</title>
    <!-- Ionicons -->
    <script type="module"
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js">
    </script>
    <script nomodule
        src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js">
    </script>
    <style>

        /* ================= Google Fonts ================= */

        @import url("https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap");


        /* ================= Global ================= */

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


        /* ================= Navigation ================= */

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
            display: flex;
            width: 100%;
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


        /* ================= Navigation Curves ================= */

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


        /* ================= Main ================= */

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
        /* ================= Topbar ================= */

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

        .name {
            position: relative;
            text-transform: uppercase;
            margin: 5px 10px;
            text-align: center;
            color: #1a5257;
        }

        /* ================= Details ================= */
        .details {
            position: relative;
            width: 100%;
            padding: 10px;
            display: grid;
            grid-template-columns: 1fr;
            grid-gap: 30px;
        }

        /* ================= Project Upload Card ================= */
        .details .ProjectUpload {
            position: relative;
            display: grid;
            min-height: 350px;
            background: var(--white);
            padding: 20px 20px;
            box-shadow: 0 7px 25px rgba(0, 0, 0, 0.08);
            border-radius: 20px;
            margin: 20px;
            margin-top: 40px;
        }

        /* ================= Card Header ================= */
        .details .cardHeader {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }
        .cardHeader h2 {
            font-weight: 600;
            color: #c5a154;
        }
        .cardHeader .btn {
            position: relative;
            padding: 5px 10px;
            background: #977c43;
            text-decoration: none;
            color: var(--white);
            border-radius: 6px;
            border: none;
            cursor: pointer;
        }

       /* ================= Table ================= */

        .details table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .details table thead td {
            font-weight: 600;
        }
        .details .ProjectUpload table tr {
            color: var(--black1);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            height: 40px;
        }

        .details .ProjectUpload table tr:last-child {
            border-bottom: none;
        }

        .details .ProjectUpload table tbody tr:hover {
            background: #366b70;
            color: var(--white);
        }
        .details .ProjectUpload table tr td {
            padding: 8px 10px;
            vertical-align: middle;
        }
        .details .ProjectUpload table tr td:last-child {
            text-align: end;
        }
        .details .ProjectUpload table tr td:nth-child(2) {
            text-align: end;
        }
        .details .ProjectUpload table tr td:nth-child(3) {
            text-align: center;
        }
        /* ================= Status ================= */
        .status.Publish {
            padding: 2px 4px;
            background: #599218;
            color: var(--white);
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .status.return {
            padding: 2px 4px;
            background: rgb(148, 8, 8);
            color: var(--white);
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        .status.inProgress {
            padding: 2px 4px;
            background: #136c96;
            color: var(--white);
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
           .edit-btn,
.delete-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;

    border: none;
    background: none;

    padding: 0;

    text-decoration: none;
    cursor: pointer;

    font-family: "Ubuntu", sans-serif;
    font-size: 14px;
}

.edit-btn {
    color: #777;
}

.delete-btn {
    color: #970808;
}

.edit-btn ion-icon,
.delete-btn ion-icon {
    font-size: 17px;
}

.edit-btn:hover {
    color: #777;
}

.delete-btn:hover {
    color: #700606;
}
        /* ================= Modal ================= */
        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color:
                rgba(0, 0, 0, 0.4);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            height: 90%;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }
        .close:hover {
            color: black;
        }
        /* ================= Delete Modal ================= */
        .delete-modal {
            width: 400px;
            height: auto;
            padding: 25px;
            margin: 12% auto;
            border-radius: 12px;
            text-align: center;
        }
        .delete-modal h2 {
            color: #366b70;
            margin-bottom: 15px;
        }
        .delete-modal p {
            margin-bottom: 25px;
            color: #555;
        }
        .delete-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .cancel-btn,
        .confirm-btn {
            border: none;
            padding: 9px 18px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .cancel-btn {
            background: #ddd;
            color: #333;
        }
        .confirm-btn {
            background: #970808;
            color: white;
        }
        /* ================= Tablet ================= */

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
            .details {
                width: calc(100% - 80px);
                margin-left: 80px;
                padding: 15px;
                grid-template-columns: 1fr;
                grid-gap: 20px;
                margin-top: 25px;
            }
            .details .ProjectUpload {

                min-height: auto;
                padding: 18px;
            }
            .details table {
                font-size: 14px;
            }
            .details .ProjectUpload table tr td {
                padding: 8px;
            }
        }

        /* ================= Mobile ================= */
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
                transition:transform 0.3s ease;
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
          

            .details {
                width: 100%;
                padding: 15px 10px;
                display: grid;
              grid-template-columns: 1fr;
                grid-gap: 20px;
                margin-left: 0;
            }
            .details .ProjectUpload {

                width: 100%;
                min-height: auto;
                padding: 15px;
                border-radius: 15px;
                margin: 20px auto;
            }

            .details .cardHeader {

                align-items: center;
                gap: 9px;
            }
            .cardHeader h2 {
                font-size: 20px;
            }
            .cardHeader .btn {
                padding: 5px 8px;
                font-size: 13px;
            }

            .details table {

                width: 100%;
                font-size: 12px;
            }

            .details .ProjectUpload table tr {

                height: 50px;
            }

            .details .ProjectUpload table tr td {

                padding: 6px 5px;
            }

            .details .ProjectUpload table tr td:last-child,
            .details .ProjectUpload table tr td:nth-child(2) {

                text-align: center;
            }

            .status.Publish,
            .status.return,
            .status.inProgress {

                font-size: 10px;
                padding: 3px 5px;
                white-space: nowrap;
            }

            .name {

                font-size: 14px;
            }

            .delete-modal {

                width: 90%;
                margin: 30% auto;
              padding: 20px;
            }

            .delete-buttons {
                gap: 8px;
            }
        }

    </style>
</head>
<body>

    <!-- ================= Navigation ================= -->
    <div class="container">
        <?php include("navigation.php"); ?>
        <!-- ================= Main ================= -->
        <div class="main">
            <!-- ================= Topbar ================= -->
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
            <!-- ================= New Project Modal ================= -->
            <div id="myModal" class="modal">
                <div class="modal-content">
                    <span class="close" id="newProjectClose">
                        &times;
                    </span>

                    <iframe
                        src="upload_project.php?uname=<?php echo urlencode($username); ?>"
                        width="100%"
                        height="95%">
                    </iframe>

                </div>
            </div>
            <!-- ================= Details ================= -->

            <div class="details">
                <div class="ProjectUpload">

                    <!-- ================= Header ================= -->
                    <div class="cardHeader">
                        <h2> Projects you have Uploaded</h2>
                        <a href="#" class="btn" id="newProjectBtn"> New Project</a>
                    </div>
                    <!-- ================= Projects Table ================= -->
                    <table>
                        <thead>
                            <tr>
                                <td>Project Name</td>
                                <td></td>
                                <td></td>
                                <td>Status</td>
                            </tr>
                        </thead>
                        <tbody>
                        <?php

                        $select = "SELECT * FROM notifications WHERE project_id IN ( SELECT id FROM projects WHERE supervisor LIKE '%$username%') ";
                        $select2 = mysqli_query($connect, $select);
                        $rowCount1 = mysqli_num_rows($select2);

                        /* ================= No Projects ================= */

                        if ($rowCount1 == 0) {
                            echo "
                            <tr>
                                <td></td>
                                <td></td>
                                <td>
                                    <span class='status return'>
                                        No projects uploaded
                                    </span>
                                </td>
                                <td></td>
                            </tr>
                            ";
                           }

                        /* ================= Projects ================= */

                        while ($raw = mysqli_fetch_assoc($select2)) {

                            $id = (int) $raw['project_id'];

                            $status = $raw['status'];
                              $select3 = "
                                SELECT name
                                FROM projects
                                WHERE id = $id
                            ";

                            $select_project_name =
                                mysqli_query($connect, $select3);

                            $fetch_name =
                                mysqli_fetch_assoc($select_project_name);

                            $name =
                                htmlspecialchars(
                                    $fetch_name["name"] ?? ''
                                );
                            /* ================= In Progress ================= */
                            if ($status == 0) {
                                echo "
                                <tr>
                                    <td>
                                        $name
                                    </td>
                                    <td> <a href='editproject.php?projectID=$id&uname=" . urlencode($username) .  "' class='edit-btn' >
                                            <ion-icon name='create-outline'> </ion-icon>
                                        </a>
                                        Edit
                                    </td>
                                    <td>
                                        <button type='button' class='btn delete-btn' data-id='$id'>
                                            <ion-icon name='trash-outline'></ion-icon>
                                        </button> Delete </td>
                                    <td>
                                        <span class='status inProgress'>
                                            In Progress
                                        </span>
                                    </td>
                                </tr>
                                ";
                            }
                            /* ================= Published ================= */

                            elseif ($status == 1) {

                                echo "
                                <tr>
                                    <td>
                                        $name
                                    </td>
                                    <td>
                                        <a href='editproject.php?projectID=$id&uname=" . urlencode($username) . "' class='edit-btn'>
                                            <ion-icon name='create-outline'></ion-icon>
                                        </a>
                                        Edit
                                    </td>
                                    <td>
                                        <button type='button' class='delete-btn' data-id='$id'>
                                            <ion-icon name='trash-outline'></ion-icon>
                                        </button>
                                        Delete
                                    </td>
                                    <td>
                                        <span class='status Publish'>
                                            Published successfully
                                        </span>
                                    </td>
                                </tr>
                                ";
                            }
                            /* ================= Error ================= */

                            else {

                                echo "
                                <tr>
                                    <td>
                                        $name
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td>

                                        <span class='status return'>
                                            Error
                                       </span>
                                    </td>
                                </tr>
                                ";
                            }
                        }

                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- ================= Delete Confirmation Modal ================= -->

            <div id="deleteModal" class="modal">
                <div class="modal-content delete-modal">
                    <span class="close" id="deleteClose">
                        &times;
                    </span>

                    <h2> Delete Project </h2>
                    <p> Are you sure you want to delete this project? </p>

                    <div class="delete-buttons">
                        <button type="button" id="cancelDelete" class="cancel-btn">
                            Cancel
                        </button>
                        <button type="button" id="confirmDelete" class="confirm-btn">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= Navigation JavaScript ================= -->

    <script>

        /* ================= Hover Navigation ================= */

        let list = document.querySelectorAll(".navigation li");
        function activeLink() { list.forEach((item) => { item.classList.remove("hovered"); });
                                this.classList.add("hovered");
                                 }
        list.forEach((item) => { item.addEventListener(  "mouseover", activeLink );
        });
        /* ================= Menu Toggle ================= */
        let toggle = document.querySelector(".toggle");
        let navigation = document.querySelector(".navigation");
        let main = document.querySelector(".main");
        toggle.onclick = function () {  navigation.classList.toggle("active");
        main.classList.toggle("active");

        };

        /* ================= Close Navigation on Mobile ================= */
        document.addEventListener("click", function (event) {
            if (window.innerWidth <= 641) {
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


    <!-- ================= New Project Modal JavaScript ================= -->

    <script>

        document.addEventListener(
            "DOMContentLoaded",
            function () {

                const newProjectButton =
                    document.getElementById("newProjectBtn");

                const modal =
                    document.getElementById("myModal");

                const closeButton =
                    document.getElementById("newProjectClose");
                   newProjectButton.addEventListener( "click",
                    function (event) { event.preventDefault();
                        modal.style.display = "block";

                    }
                );


                closeButton.addEventListener( "click",
                    function () { modal.style.display = "none";
                        window.location.replace(
                            "Upload_Sup.php?uname=<?php echo urlencode($username); ?>"
                        );
                    }
                );


                window.addEventListener(
                    "click",
                    function (event) {

                        if (event.target === modal) {

                            modal.style.display = "none";

                            window.location.replace(
                                "Upload_Sup.php?uname=<?php echo urlencode($username); ?>"
                            );

                        }

                    }
                );

            }
        );

    </script>


    <!-- ================= Delete Modal JavaScript ================= -->

    <script>

        document.addEventListener(
            "DOMContentLoaded",
            function () {

                const deleteModal =
                    document.getElementById("deleteModal");

                const deleteButtons =
                    document.querySelectorAll(".delete-btn");

                const confirmDelete =
                    document.getElementById("confirmDelete");

                const cancelDelete =
                    document.getElementById("cancelDelete");

                const deleteClose =
                    document.getElementById("deleteClose");
                let projectId = null;
                /* ================= Open Delete Modal ================= */
                deleteButtons.forEach(function (button) {
                    button.addEventListener( "click",
                     function () {
                            projectId =
                                this.getAttribute("data-id");
                            deleteModal.style.display = "block";

                        }
                    );
                });


                /* ================= Cancel ================= */
                cancelDelete.addEventListener("click",
                    function () {deleteModal.style.display =  "none";
                        projectId = null;

                    }
                );


                /* ================= Close ================= */

                deleteClose.addEventListener( "click",
                    function () { deleteModal.style.display =  "none";
                        projectId = null;
                    }
                );

                /* ================= Confirm Delete ================= */

                confirmDelete.addEventListener( "click",
                    function () {
                        if (projectId) {window.location.href =
                                "Upload_Sup.php?uname=<?php echo urlencode($username); ?>&delete_id="
                                + projectId;

                        }

                    }
                );


                /* ================= Click Outside ================= */

                window.addEventListener(
                    "click",
                    function (event) {

                        if (
                            event.target === deleteModal
                        ) {

                            deleteModal.style.display = "none";
                            projectId = null;
                        }
                    }
                );
            }
        );

    </script>
</body>
</html>