<?php

function printRecentTransactions($isIncome, $limit) {

$conn = $GLOBALS["conn"];

if ($isIncome) $relation = ">";
else $relation = "<";

$sql = "SELECT transaction_id, amount, currency_sign, category_name, subcategory_name, comment, date_completed, transactions.currency_id as debug FROM transactions
        JOIN currencies on transactions.currency_id = currencies.currency_id
        JOIN categories on transactions.category_id = categories.category_id
        LEFT JOIN subcategories on transactions.subcategory_id = subcategories.subcategory_id
        WHERE amount ".$relation." 0
        ORDER BY date_completed DESC
        LIMIT ".$limit;

$result = mysqli_query($conn, $sql);

echo "<ul>";

while ($row = mysqli_fetch_assoc($result)){
    echo "<li>";
    echo formatAmount($row["amount"])." ".$row["currency_sign"]." (".$row["debug"].") | ".$row["category_name"]." / ".$row["subcategory_name"]." | ".$row["date_completed"]." (".$row["comment"].") ";
    echo "<a href='transactionDetails.php?transaction_id=".$row["transaction_id"]."'>Részletek...</a>";
    echo "</li>";
}

echo "</ul>";
}

?>