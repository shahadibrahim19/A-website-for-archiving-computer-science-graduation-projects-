<div class="navigation">

<?php
include("../connect/connection.php");

if (isset($_GET['uname'])) {

    $username = $_GET['uname'];

    $select_user_info = "SELECT 
        u.first_name,
        u.contact_number,
        u.about_me,
        u.last_name,
        l.email
        FROM users u
        JOIN login l ON u.id = l.user_id
        WHERE l.username = '$username'";

    $user_info = mysqli_query($connect, $select_user_info);

    if (!$user_info) {
        die(mysqli_error($connect));
    }

    $row = mysqli_fetch_array($user_info);

    if (!$row) {
        die("User not found");
    }

    $first_name = $row["first_name"];
    $last_name = $row["last_name"];
    $contact_number = $row["contact_number"];
    $about_me = $row["about_me"];
    $email = $row["email"];

} else {

    die("Username is missing");

}
?>

<ul>

    <!-- User Name -->
    <li>
        <a href="#">
            <span class="icon">
                <ion-icon name="person-circle-outline"></ion-icon>
            </span>

            <span class="title">
                <?php echo $first_name . ' ' . $last_name; ?>
            </span>
        </a>
    </li>


    <!-- Account -->
    <li>
        <a href="Account_St.php?uname=<?php echo urlencode($username); ?>">
            <span class="icon">
                <ion-icon name="person-outline"></ion-icon>
            </span>

            <span class="title">
                Account
            </span>
        </a>
    </li>


    <!-- Activities -->
    <li>
        <a href="Activity_St.php?uname=<?php echo urlencode($username); ?>">
            <span class="icon">
                <ion-icon name="cloud-upload-outline"></ion-icon>
            </span>

            <span class="title">
                Your Activities
            </span>
        </a>
    </li>


    <!-- Home -->
    <li>
        <a href="Home_St.php?uname=<?php echo urlencode($username); ?>">
            <span class="icon">
                <ion-icon name="home-outline"></ion-icon>
            </span>

            <span class="title">
                Home
            </span>
        </a>
    </li>


    <!-- Help -->
    <li style="margin-top: 150px;">
        <a href="chatbot/bot.php">
            <span class="icon">
                <ion-icon name="alert-circle-outline"></ion-icon>
            </span>

            <span class="title">
                Help
            </span>
        </a>
    </li>


    <!-- Sign Out -->
    <li>
        <a href="../index.php">
            <span class="icon">
                <ion-icon name="log-out-outline"></ion-icon>
            </span>

            <span class="title">
                Sign Out
            </span>
        </a>
    </li>

</ul>

</div>