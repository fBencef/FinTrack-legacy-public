<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/functions.php");
    include("functions/connection.php");

    $pageId = 8;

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

<h2>Tranzakció részletei</h2>

<?php
    $row = getTransactionItem($_GET["transaction_id"]);

    echo'
        <ul class="transaction-detail-list">
            <li>Azonosító: '.$row["transaction_id"].'</li>
            <li>Tranzakció típusa: '.($row["amount"]>0 ? "bevétel" : "kiadás").'</li>
            <li>Összeg: '.formatAmount(($row["amount"].' '.$row["currency_sign"])).'</li>
            <li>Kategória: '.$row["category_name"].($row["subcategory_name"] == "" ? "" : " / ".$row["subcategory_name"]).'</li>
            <li>Számla: '.$row["account_name"].'</li>
            <li>Teljesítve: '.$row["date_completed"].'</li>
            '.($row["amount"]>0 ? "" : '<li>'.($row["paid_by_me"] == false ? "Nem saját kiadás" : "Saját kiadás").'</li>').'
            <li>Megjegyzés: '.$row["comment"].'</li>
        </ul>
    ';
?>
<br>
<a href="editTransaction.php?transaction_id=<?php echo $_GET["transaction_id"]?>">Szerkesztés</a>

<br>
<a>Törlés</a>



</body>

<?php
//CLose connection
$conn->close();
?>

</html>
