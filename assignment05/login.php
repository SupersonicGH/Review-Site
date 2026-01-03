<?php
session_start();

include("db_connect.php");

if (isset($_POST['submit']) && (!isset($_SESSION['logged_in']))) {
    $select_query = 'SELECT * FROM a5_users';
    $select_result = $mysqli->query($select_query);
    if ($mysqli->error) {
        print "Select query error! Error Message: " . $mysqli->error;
    }

    while ($row = $select_result->fetch_object()) {
        if ((($_POST['username']) == ($row->username)) && (md5($_POST['password']) == ($row->password))) {
            $_SESSION['logged_in'] = true;
            $_SESSION['logged_in_user'] = $row->username;
            $_SESSION['logged_in_user_id'] = $row->user_id;
            $_SESSION['logged_in_access_level'] = $row->access_level;
            $_SESSION['First_Name'] = $row->first_name;
            $_SESSION['Last_Name'] = $row->last_name;
        } else {

        }
    }
}

if (isset($_SESSION['logged_in'])) {
    header("Location: admin.php");
}
?>


<!DOCTYPE html>
<html>

<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
	<title>Assignment05 - Justin Ford</title>
    <style type="text/css"> @import url('css/styles.css'); </style>
</head>

<body>
    <form method="post" action="login.php">
        <label for="username">Username</label>
        <input name="username" id="username" type="text"><br>
        <label for="password">Password</label>
        <input name="password" id="password" type="password"><br>
        <input name="submit" id="submit" type="submit" value="Login">
    </form>
    <table>
        <thead>
            <tr>
                <th>Username</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <td>admin<br>
                review<br>
                justin<br>
                summer<br>
            </td>
            <td>admin<br>
                review<br>
                ford<br>
                butler<br>
            </td>
        </tbody>
    </table>

    <p>Check out our reviews here: <a href="reviews.php">Reviews</a></p>

</body>

</html>

<?php $mysqli->close();?>
