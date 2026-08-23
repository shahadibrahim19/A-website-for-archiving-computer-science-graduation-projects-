<?php

include("../connect/connection.php");

$namestudent = $_GET['studentname'] ?? $_POST['studentname'] ?? '';
$proj_id = $_GET['proj_id'] ?? $_POST['proj_id'] ?? '';

if (isset($_POST['submit'])) {

    $comment = $_POST['comment'];

   date_default_timezone_set('Asia/Riyadh');
   $date = date("Y-m-d h:i:s A");

    $insert_comment = "
        INSERT INTO tb_data (name, comment, date, reply_id)
        VALUES ('$namestudent', '$comment', '$date', '$proj_id')
    ";

    mysqli_query($connect, $insert_comment);


    header("Location: index.php?studentname="
        . urlencode($namestudent)
        . "&proj_id="
        . urlencode($proj_id));

    exit();
}

?>
<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Comments</title>

<style>

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: #f3f7f8;
        color: #1a5257;
        padding: 20px;
    }


    #title2 {
        text-align: center;
        color: #1a5257;
        margin-bottom: 25px;
    }


    /* =========================
       COMMENTS
    ========================= */

    .messege,
    .messege2 {

        width: 90%;
        max-width: 600px;

        margin: 15px auto;

        padding: 15px 20px;

        border-radius: 10px;

        text-align: left;
    }


    .messege {

        background: #ffffff;

        box-shadow:
            0 2px 5px rgba(0,0,0,0.08);
    }


    .messege2 {

        background: #d9eeee;

        box-shadow:
            0 2px 5px rgba(0,0,0,0.08);
    }


    .h23 {

        margin: 0 0 8px;

        font-size: 18px;

        color: #1a5257;
    }


    .p2 {

        margin: 0;

        color: #000;

        word-wrap: break-word;
    }


    .p3 {

        margin: 8px 0 0;

        font-size: 12px;

        color: #777;
    }


    /* =========================
       FORM
    ========================= */

    .comment2 {

        width: 100%;

        max-width: 600px;

        text-align: center;

        padding: 1em;

        margin: 30px auto;
    }


    .comment2 textarea {

        border: 0;

        outline: 0;

        padding: 1em;

        border-radius: 8px;

        display: block;

        width: 100%;

        min-height: 120px;

        margin-top: 1em;

        resize: vertical;

        font-family: inherit;

        box-shadow:
            0 2px 2px rgba(0, 0, 0, 0.1);
    }


    .submit {

        display: block;

        margin: 20px auto 0;

        width: 220px;

        padding: 20px 24px;

        border-radius: 12px;

        border: none;

        background-color: #008B8B;

        color: #fff;

        cursor: pointer;

        transition: all 0.3s ease;

        font-family: inherit;

        font-size: 0.9rem;

        font-weight: 500;
    }


    .submit:hover {

        transform: translateY(-2px);

        background-color: #1c5b61;
    }


    @media (max-width: 641px) {

        body {
            padding: 10px;
        }

        .messege,
        .messege2 {

            width: 100%;

            padding: 12px 15px;
        }

        .comment2 {

            padding: 5px;
        }

        .submit {

            width: 180px;

            padding: 15px;
        }

    }

</style>
<h1 id="title2">
    All a Comment
</h1>


<!-- =========================
     DISPLAY COMMENTS
========================= -->

<?php

$select_project_id =
    "SELECT * FROM tb_data WHERE comment != ''";

$select_project_id1 =
    mysqli_query($connect, $select_project_id);


foreach ($select_project_id1 as $raw) {

    $name1 = $raw["name"];

    $comment1 = $raw["comment"];

    $date1 = $raw["date"];

    $reply_id = $raw["reply_id"];


    if ($reply_id == $proj_id) {

        if ($name1 == $namestudent) {

            echo "

            <div class='messege2'>

                <h2 class='h23'>
                    $name1
                </h2>

                <p class='p2'>
                    $comment1
                </p>

                <br>

                <p class='p3'>
                    $date1
                </p>

            </div>

            ";

        } else {

            echo "

            <div class='messege'>

                <h2 class='h23'>
                    $name1
                </h2>

                <p class='p2'>
                    $comment1
                </p>

                <br>

                <p class='p3'>
                    $date1
                </p>

            </div>

            ";

        }

    }

}

?>


<!-- =========================
     COMMENT FORM
========================= -->

<form action="" method="post" class="comment2">
    <input type="hidden"
           name="studentname"
           value="<?php echo htmlspecialchars($namestudent); ?>">

    <input type="hidden"
           name="proj_id"
           value="<?php echo htmlspecialchars($proj_id); ?>">


    <h3 id="title">
        Leave a Comment
    </h3>


    <textarea name="comment"
              placeholder="Your comment"
              required></textarea>


    <button class="submit"
            type="submit"
            name="submit">

        Submit

    </button>

</form>