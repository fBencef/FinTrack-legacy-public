<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("functions/SummaryTable.php");
    include("formLoader.php");
    include("functions/recentTransactions.php");
    include("functions/connection.php");

    $pageId = 3;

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

<h2>Kiadás</h2>

<div class="contianer new-item">
    <a class="new-item-button" href="newTransaction.php?isIncome=false">＋ Új tétel</a>
</div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "GET"){
    if(isset($_GET["year"]))$year = $_GET["year"];
    else $year = 2026;
    printSummaryTable(false, $year);
}
else printSummaryTable(false, 2026);
?>

<h3>Legutóbbiak</h3>

<?php
   printRecentTransactions(false, 5);
?>


</body>

<?php
//CLose connection
$conn->close();
?>

</html>
