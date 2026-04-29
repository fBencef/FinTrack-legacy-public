<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("functions/recentTransactions.php");
    include("functions/connection.php");
    include("functions/transactionList.php");

    $pageId = 10;

    $conn = createConnection();
?>
<head>
    <title><?php echo getPageTitle( $pageId) ?></title>
    <link rel="stylesheet", href="style.css">
    <meta charset="utf-8">
    <script src="https://code.jquery.com/jquery-2.1.4.js"></script>
    <script src="toggleTableSubcategories.js"></script>
</head>
<body>

<?php
check_login();

ShowHeader($pageId);
?>

<h2>Minden tranzakció</h2>

<?php
    printTransactionList();
?>

</body>

<?php
//CLose connection
$conn->close();
?>

</html>
