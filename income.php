<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("functions/SummaryTable.php");
    include("functions/recentTransactions.php");
    include("functions/connection.php");

    $pageId = 2;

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

<h2>Bevétel</h2>

<div class="contianer new-item">
    <a class="new-item-button" href="newTransaction.php?isIncome=true">＋ Új tétel</a>
</div>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "GET"){
        if(isset($_GET["year"])) $year = $_GET["year"];
        else $year = 2026;
        printSummaryTable(true, $year);
    }
    else printSummaryTable(true, 2026);
?>

<h3>Legutóbbi</h3>
<?php
    printRecentTransactions(true, 5);
?>

</body>

<?php
//CLose connection
$conn->close();
?>

</html>
