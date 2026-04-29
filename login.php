<!DOCTYPE html> 
<html>
<?php
    //Start session
    session_start();

    //Check if already logged in
    if(isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true){
        header("location: index.php");
        exit;
    }
    
    //Starting Parameters

    include("functions/functions.php");
    include("functions/connection.php");

    $pageId = 11;

    $conn = createConnection();

    //Login information for session
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = trim($_POST['username']);
        $password = $_POST['password'];

        $sql = "SELECT * FROM `users` WHERE `user_name` = '".$username."';";
        $result = $conn->query($sql);
        $user = $result->fetch_assoc();

        //Check password
        if($user && password_verify($password, $user["user_password"])) {
            $_SESSION["user_id"] = $user["user_id"];
            $_SESSION["user_name"] = $user["user_name"];
            $_SESSION["user_firstName"] = $user["first_name"];
            $_SESSION["user_lastName"] = $user["last_name"];

            header("Location: index.php");
        }
        else {
            echo "Érvénytelen login adatok.";
        }
    }

?>
<head>
    <title><?php echo getPageTitle($pageId) ?></title>
    <link rel="stylesheet", href="style.css">
    <meta charset="utf-8">
</head>
<body>
    
<div class="input-form">
<form method="POST">
    <h3 class="form-item">Bejelentkezés</h3>
    <div class="input-subtitle"><p>Felhasználónév</p></div>
    <div class="container form-item">
        <input id="inputUsername" type="text" name="username" placeholder="Felhasználónév" class="input-box" id="input-username">
    </div>

    <div class="input-subtitle"><p>Jelszó</p></div>
    <div class="container form-item">
        <input id="inputPassword" type="password" name="password" placeholder="Jelszó" class="input-box" id="input-password">
    </div>

    <div class="container">
            <input type="submit" value="Bejelentkezés" class="form-submit">
    </div>
</form>
</div>

<?php
//ShowHeader($pageId);

?>

</body>

<?php
//CLose connection
$conn->close();
?>

</html>