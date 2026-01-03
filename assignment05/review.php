<?php
session_start();

include("db_connect.php");

if (!$_SESSION['logged_in']) {
    print "You must login to post a comment. Click here to login: <a href=\"login.php\">Login</a>";
}

$review = $_GET['review_id'];
$session_id = $_SESSION['logged_in_user_id'];

$select_query = "SELECT review_id, game_name, game_review, game_rating, game_image_url, user_id, DATE_FORMAT(review_creation_date, '%M %e, %Y %l:%i%p') AS review_creation_date FROM a5_reviews
    WHERE review_id ='" . $_GET["review_id"] . "'";

$select_result = $mysqli->query($select_query);

$comment_query = "SELECT review_id, comment, DATE_FORMAT(comment_creation_date, '%M %e, %Y %l:%i%p') AS comment_creation_date FROM a5_comments
WHERE review_id = $review
 ORDER BY comment_creation_date DESC";
$comment_result = $mysqli->query($comment_query);

if (isset($_POST['submit'])) {
    $insert_query = "INSERT INTO a5_comments(user_id, review_id, comment_id, comment, comment_creation_date) VALUES ($session_id, $review, NULL, '" . $_POST['comment'] . "', CURRENT_TIMESTAMP)";
    $mysqli->query($insert_query);
    header('Location: reviews.php');
}

?>

<!DOCTYPE html>
    <html>

    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
        <title>
            Assignment05 - Justin Ford
        </title>
        <style type="text/css"> @import url('css/styles.css'); </style>
    </head>

    <body>
        <?php
        if ($_SESSION['logged_in']) {?>
        <p> Welcome, <?php print $_SESSION['logged_in_user']; ?>!</p>
        <?php }?>
        <p>See all of our reviews here: <a href="reviews.php">Reviews</a></p>
        <p>Click here to go back: <a href="admin.php">Back</a></p>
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
        <table>
            <thead>
                <tr>
                    <th>Comments</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = $comment_result->fetch_object()){
                    print "<tr>";
                    print "<td>" . $row->comment . "</td>";
                }
                ?>
            </tbody>
        </table>
        <br>
        <?php
        if ($_SESSION['logged_in']) {
            echo "<form method='post' action=''>";
            echo "<label for='comment'>New Comment</label>";
            echo "<input name='comment' id='comment' type='text'><br>";
            echo "<input name='submit' id='submit' type='submit' value='Submit'>";
            echo "</form>";
        }
        ?>



    </body>
</html>
<?php $mysqli->close();?>

