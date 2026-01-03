<?php
session_start();

include("db_connect.php");


    $select_query = "SELECT game_review, game_name, review_id FROM a5_reviews
    ORDER BY game_name";

$select_result = $mysqli->query($select_query);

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


        <table>
            <thead>
                <tr>
                    <th>Game Review</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while ($row = $select_result->fetch_object()){
                    print "<tr>";
                    print"<td> <a href=\"review.php?review_id=" . $row->review_id . "\">" . $row->game_name . "</a> </td>";
                }
                ?>
                </tbody>
            </table>

            <p>Return to the main page here: <a href="admin.php">Main Page</a></p>
            </body>
    </html>

<?php $mysqli->close();?>