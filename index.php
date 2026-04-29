<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("functions/connection.php");

    $pageId = 1;

    $conn = createConnection();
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
?>

<div class="invisible-divider"></div>

<div class="contianer new-item">
    <a class="new-item-button" href="newTransaction.php?isIncome=true">＋ Új tétel</a>
</div>

</body>

<?php
//CLose connection
$conn->close();
?>

</html>
