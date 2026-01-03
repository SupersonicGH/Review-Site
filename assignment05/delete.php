<?php
session_start();

include("db_connect.php");

if (!$_SESSION['logged_in']) {
    print "You must login to view this page. Click here to login: <a href=\"login.php\">Login</a>";
} else{
    if (isset($_POST['submit'])) {
        $delete_query = "DELETE FROM a5_reviews WHERE review_id='" . $_POST['deleted_review'] . "'";
        echo $delete_query;
        $mysqli->query($delete_query);
        header('Location: admin.php');
    }}
    $select_query = "SELECT review_id, game_name, game_review, game_rating, game_image_url, user_id, DATE_FORMAT(review_creation_date, '%M %e, %Y %l:%i%p') AS review_creation_date FROM a5_reviews
    WHERE review_id ='" . $_GET["review_id"] . "'";

$select_result = $mysqli->query($select_query);

?>

<!DOCTYPE html>
    <html>

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>
            Assignment04 - Justin Ford
        </title>
        <style type="text/css"> @import url('css/styles.css'); </style>
    </head>

    <body>

        <p>Welcome, <?php print $_SESSION['logged_in_user']; ?>!</p>
        <p>Click here to go back: <a href="admin.php">Back</a></p>
        <p>See all of our reviews here: <a href="reviews.php">Reviews</a></p>;

        <table>
            <thead>
                <tr>
                    <th>Review ID</th>
                    <th>Game Name</th>
                    <th>Game Review</th>
                    <th>Game Rating</th>
                    <th>Game Image</th>
                    <th>Review Date</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = $select_result->fetch_object()){
                    print "<tr>";
                    print "<td>" . $row->review_id . "</td>";
                    print "<td>" . $row->game_name . "</td>";
                    print "<td>" . $row->game_review . "</td>";
                    print "<td>" . $row->game_rating . "</td>";
                    print "<td>" . '<img src="img/' . $row->game_image_url . '" "' .  'alt="'. $row->game_name . '"/' . 'width="200"' . 'height="100"' . '>' . "</td>";
                    print"<td>" . $row->review_creation_date . "</td>";
                }

                    ?>
            </tbody>
        </table>
        <br>
        <form method='post' action='delete.php'>
            <?php
            $select_query = "SELECT review_id FROM a5_reviews";

        $select_result = $mysqli->query($select_query);

        ?>
            <p>Do you really want to delete Review No.
                <?php
                print $_GET['review_id']; ?> ?</p>
            <input name='deleted_review' id='deleted_review' type='hidden' value="<?php print $_GET['review_id']; ?>"><br>
            <input name="submit" id="submit" type="submit" value="Yes">
            <a href="admin.php"><input type="button" value="No, Go Back"></a>
        </form>
    </body>
</html>
<?php $mysqli->close();?>