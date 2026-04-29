<?php

function printTransactionList(){
    $conn = $GLOBALS['conn'];
    
    $sql = "SELECT * FROM transactions
        JOIN currencies on transactions.currency_id = currencies.currency_id
        JOIN categories on transactions.category_id = categories.category_id
        LEFT JOIN subcategories on transactions.subcategory_id = subcategories.subcategory_id
        JOIN accounts on transactions.account_id = accounts.account_id
        ORDER BY transaction_id DESC";
        
    $result = mysqli_query($conn, $sql);

    echo '<div class="table-container">';
    echo '<table class="all-transactions" id="">';
        echo '<tr>';
            echo'
                <th>#</th>
                <th>Összeg</th>
                <th>Kategória</th>
                <th>Alkategória</th>
                <th>Teljesítés</th>
                <th>Számla</th>
                <th>Finanszírozás</th>
                <th>Megjegyzés</th>
                ';
        echo '</tr>';
        while ($row = mysqli_fetch_assoc($result)){
            echo '<tr class="transaction-entry">';
                echo"<td><a href='transactionDetails.php?transaction_id=".$row["transaction_id"]."'>".$row["transaction_id"]."</a></td>";
                echo'<td class="'.($row["amount"]>=0?"income":"expense").'">'.formatAmount($row["amount"]).' '.$row["currency_sign"].'</td>';
                echo'<td>'.$row["category_name"].'</td>';
                echo'<td>'.$row["subcategory_name"].'</td>';
                echo'<td>'.$row["date_completed"].'</td>';
                echo'<td>'.$row["account_name"].'</td>';
                echo'<td class="content-center">'.($row["paid_by_me"]==="0"?"nem saját":"saját").'</td>';
                echo'<td>'.$row["comment"].'</td>';
            echo "</tr></a>";
        }
    echo '</table>';
    echo'</div>';
}
        
?>