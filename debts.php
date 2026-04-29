<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("functions/SummaryTable.php");
    include("functions/recentTransactions.php");
    include("functions/connection.php");

    $pageId = 4;

    $conn = createConnection();
?>
<head>
    <title><?php echo getPageTitle( $pageId) ?></title>
    <link rel="stylesheet", href="style.css">
    <meta charset="utf-8">
</head>
<body>

<?php
check_login();

ShowHeader($pageId);
?>

<h2>Tartozások</h2>


</body>

<?php
//CLose connection
$conn->close();
?>

</html>
