<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("formLoader.php");
    include("functions/connection.php");

    $pageId = 9;

    $conn = createConnection();

    //Input validation
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
      }
?>
<head>
    <title><?php echo getPageTitle($pageId) ?></title>
    <link rel="stylesheet", href="style.css">
    <meta charset="utf-8">
</head>
<body>

<?php
    check_login();

    ShowHeader($pageId);
    loadForm(true);
?>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST"){

        print '<h3>Rögzítve.</h3>';


        //Check Transaction Direction
        if($_POST["direction"] == "-") $_POST["amount"] = $_POST["amount"] * -1;

        print'
            <ul>
                <li>Összeg: '.test_input($_POST["amount"]).'</li>
                <li>Pénznem: '.test_input($_POST["currency_id"]).'</li>
                <li>Kategória: '.test_input($_POST["category_id"]).'</li>
                <li>Alkategória: '.test_input($_POST["subcategory_id"]).'</li>
                <li>Számla: '.test_input($_POST["account_id"]).'</li>
                <li>Dátum: '.test_input($_POST["date"]).'</li>
                <li>Komment: '.test_input($_POST["comment"]).'</li>
                <li>Saját kiadás: '.test_input($_POST["paidbyme"]).'</li>
            </ul>
        ';

        if($_POST["subcategory_id"] == null) {
            $sql = "UPDATE `transactions` SET
            `amount`='".$_POST["amount"]."',`currency_id`='".$_POST["currency_id"]."',`category_id`='".$_POST["category_id"]."',`date_completed`='".$_POST["date"]."',
            `account_id`='".$_POST["account_id"]."',`paid_by_me`='".$_POST["paidbyme"]."',`comment`='".$_POST["comment"]."'
            WHERE `transaction_id`=".$_POST["transaction_id"];
        }
        else {
            $sql = "UPDATE `transactions` SET
            `amount`='".$_POST["amount"]."',`currency_id`='".$_POST["currency_id"]."',`category_id`='".$_POST["category_id"]."',`subcategory_id`='".$_POST["subcategory_id"]."',
            `date_completed`='".$_POST["date"]."',`account_id`='".$_POST["account_id"]."',`paid_by_me`='".$_POST["paidbyme"]."',`comment`='".$_POST["comment"]."'
            WHERE `transaction_id`=".$_POST["transaction_id"];
        }
    
        if ($conn->query($sql) === TRUE) {
            echo "<br><br>Record updated successfully";
          } else {
            echo "<br><br>Error: " . $sql . "<br>" . $conn->error;
          }

        //echo '<script src="redirect.js"></script>';
    }
?>

</body>

<?php
//CLose connection
$conn->close();
?>

</html>
