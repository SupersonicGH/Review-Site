<?php
session_start();

include("db_connect.php");

if (!$_SESSION['logged_in']) {
    print "You must login to view this page. Click here to login: <a href=\"login.php\">Login</a>";
} else {
print "Current User: " . $_SESSION['First_Name'] . " " . $_SESSION['Last_Name'];
}

if ($_SESSION['logged_in_access_level'] == 'administrator'){
$select_query = "SELECT game_name, game_review, game_rating, game_image_url, user_id, review_id, DATE_FORMAT(review_creation_date, '%M %e, %Y %l:%i%p') AS review_creation_date FROM a5_reviews";

$select_result = $mysqli->query($select_query);
} else if ($_SESSION['logged_in_access_level'] == 'reviewer') {
    $select_query = "SELECT game_name, game_review, game_rating, game_image_url, user_id, review_id, DATE_FORMAT(review_creation_date, '%M %e, %Y %l:%i%p') AS review_creation_date FROM a5_reviews WHERE user_id = '" . $_SESSION['logged_in_user_id'] . "'";

$select_result = $mysqli->query($select_query);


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

        <p>Welcome, <?php print $_SESSION['logged_in_user']; ?>!</p>
        <p>See all of our reviews here: <a href="reviews.php">Reviews</a></p>

        <table>
            <thead>
                <tr>
                    <th>Game Name</th>
                    <th>Game Review</th>
                    <th>Game Rating</th>
                    <th>Game Image</th>
                    <th>Review Date</th>
                    <?php if ($_SESSION['logged_in_access_level'] == 'administrator') {?>
                    <th>Delete Row</th>
                   <?php } ?>
                    <th>Comments</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($_SESSION['logged_in_access_level'] == 'administrator') {
                while ($row = $select_result->fetch_object()){
                    print "<tr>";
                    print"<td>" . $row->game_name . "</td>";
                    print"<td>" . $row->game_review . "</td>";
                    print"<td>" . $row->game_rating . "</td>";
                    print"<td>" . '<img src="img/' . $row->game_image_url . '" "' .  'alt="'. $row->game_name . '"/' . 'width="200"' . 'height="100"' . '>' . "</td>";
                    print"<td>" . $row->review_creation_date . "</td>";
                    print"<td> <a href=\"delete.php?review_id=" . $row->review_id . "\">Delete</a> </td>";
                    print"<td> <a href=\"review.php?review_id=" . $row->review_id . "\">View Comments</a> </td>";
                }
            }
            if ($_SESSION['logged_in_access_level'] == 'reviewer'){
                while ($row = $select_result->fetch_object()){
                    print "<tr>";
                    print"<td>" . $row->game_name . "</td>";
                    print"<td>" . $row->game_review . "</td>";
                    print"<td>" . $row->game_rating . "</td>";
                    print"<td>" . '<img src="img/' . $row->game_image_url . '" "' .  'alt="'. $row->game_name . '"/' . 'width="200"' . 'height="100"' . '>' . "</td>";
                    print"<td>" . $row->review_creation_date . "</td>";
                    print"<td> <a href=\"review.php?review_id=" . $row->review_id . "\">View Comments</a> </td>";
                }
            }
                ?>
            </tbody>
        </table>

        <?php
        if ($_SESSION['logged_in_access_level'] == 'reviewer') {
            echo "<form method='post' action='admin.php'>";
            echo "<label for='game_name'>Game Name</label>";
            echo "<input name='game_name' id='game_name' type='text'><br>";
            echo "<label for='game_review'>Game Review</label>";
            echo "<input name='game_review' id='game_review' type='text'><br>";
            echo "<label for='game_rating'>Game Rating</label>";
            echo "<input name='game_rating' id='game_rating' type='text'><br>";
            echo "<label for='game_image_url'>Game Image</label>";
            echo "<input name='game_image_url' id='game_image_url' type='text'><br>";
            echo "<input name='submit' id='submit' type='submit' value='Submit Review'>";
            echo "</form>";
        }
        if (isset($_POST['submit']) && isset($_POST['game_name']) && isset($_POST['game_review']) && isset($_POST['game_rating']) && isset($_POST['game_image_url'])) {
        $insert_query = "INSERT INTO a5_reviews(review_id, game_name, game_review, game_rating, game_image_url, review_creation_date, user_id) VALUES (NULL, '" . $_POST['game_name'] . "', '" . $_POST['game_review'] . "', '" . $_POST['game_rating'] . "', '" . $_POST['game_image_url'] . "', CURRENT_TIMESTAMP, '" . $_SESSION['logged_in_user_id'] . "')";

        $mysqli->query($insert_query);
        }else if (isset($_POST['submit']) && $_POST['game_name'] == NULL){

        print "You need to fill out all fields!";
        }
        ?>

        <?php
        $rss = "reviews.xml";


        $xml = simplexml_load_file($rss);



        if (isset($_POST['submit'])) {
        $last_id = $mysqli->insert_id;
        $newDescription = $_POST['game_review'];
        $newTitle = $_POST['game_name'];
        $newLink = "http://localhost/dig3134c/assignment05/review.php?review_id=" . $last_id;
        $newItem = $xml->channel->addChild("item");
        $newItem->addChild("title",$newTitle);
        $newItem->addChild("link",$newLink);
        $newItem->addChild("description",$newDescription);
         }
         $xml->asXML("reviews.xml");

        ?>
        <p>Click here to logout: <a href="logout.php">Logout</a></p>

    </body>
    </html>

<?php $mysqli->close();?>