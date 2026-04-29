<?php

function printSummaryTable($isIncome, $year) {
    $conn = $GLOBALS['conn'];

    if ($isIncome) $type = '-';
    else $type = '+';

    $sql = "SELECT `category_name` FROM `categories` WHERE `category_direction` <> '".$type."';";
    $result = $conn->query($sql);

    //Store the query result in an array
    while ($row = $result->fetch_assoc()) {
        $categories[] = $row["category_name"];
    }

    echo '<div class="table-container">';
    echo printYearSelector();
    echo "<table class='summaryTable'>";
    //Months
    $months = getMonths();
    echo "<tr class='summaryTable-header'>";
        for ($i = 0; $i < 13; $i++){
            echo "<td>".$months[$i]."</td>";
        }
    
    //Summary
    echo '<td class="year-sum">Összesen</td>';
    echo "</tr>";


    //Categories & Amounts
    for ($i = 0; $i < count($categories); $i++){
        echo "<tr class='main-category' data-category='".$categories[$i]."'>";
            echo "<td><a class='table-expand'> ⯈ </a>".$categories[$i].printNumberOfSubcategories($categories[$i])."</td>";
            for ($j = 1; $j <= 13; $j++){
                if($j == 13) $result = getAnnualOfCategory($categories[$i], $year, $isIncome);
                else $result = getAmountsOfCategory( $categories[$i], $j, $year, $isIncome);
                if($result == null) echo "<td>-</td>";
                else while($row = $result->fetch_assoc()) {
                    $formattedAmount = formatAmount($row["amount"]);
                    echo ($j==13)?("<td class='year-sum'>".$formattedAmount."</td>"):("<td>".$formattedAmount."</td>");
                }
            }
        echo "</tr>";
        //Subcategories & Amounts
        $subcategories = getSubcategories($categories[$i]);
        if($subcategories != null) {
            while($row = $subcategories->fetch_assoc()) {
            echo "<tr class='subcategory toggle' data-parent='".$categories[$i]."'><td>".$row["subcategory_name"]."</td>";
            for ($j = 1; $j <= 13; $j++) {
                if($j == 13) $subcatAmount = getAnnualOfSubcategory($row["subcategory_name"], $year, $isIncome);
                else $subcatAmount = getAmountsOfSubcategory($row["subcategory_name"],$j, $year, $isIncome);
                if($subcatAmount == null) echo "<td>-</td>";
                else while($row2 = $subcatAmount->fetch_assoc()) {
                    $formattedAmount = formatAmount($row2["amount"]);
                    echo "<td>".$formattedAmount."</td>";
                }
            }
            echo "</tr>";
            }
        };
    }

    //Summary Line
    echo'<tr class="month-sum">';
    echo '<td>Összesen</td>';
    for ($i = 1; $i <= 13; $i++){
        if ($i == 13) $sum = getSumOfAll($year, $isIncome);
        else $sum = getSumOfMonth($year, $i, $isIncome);
        if($sum == null) echo "<td>-</td>";
        else echo "<td>".formatAmount($sum)."</td>";
    }

    echo "</table>";
    echo '</div>';
}

//Get Amounts Of Category
//Queries a selected category's amounts summed per month
//Income and Expense are differentiated
//Returns the object with the amount + month number pair
function getAmountsOfCategory($category_name, $month, $year, $isIncome) {
    $conn = $GLOBALS['conn'];
    if($isIncome) $sign = ">";
    else $sign = "<";
    
    $sql = "SELECT CONCAT(SUM(amount), ' ', currencies.currency_sign) as 'amount', MONTH(transactions.date_completed) AS 'month' FROM `transactions`
            JOIN categories on transactions.category_id = categories.category_id
            JOIN currencies on transactions.currency_id = currencies.currency_id
            WHERE categories.category_name = '".$category_name."' AND amount ".$sign." 0 AND MONTH(transactions.date_completed) =".$month."
            AND YEAR(transactions.date_completed) = ".$year."
            /*AND paid_by_me != 0 */
            GROUP BY month;";
    $result = $conn->query($sql);
    
    // No records found
    if ($result->num_rows === 0) {
        return null;
    }

    return $result;
}

//Get Annual Of Category
//Queries a selected category's summed
//Income and Expense are differentiated
//Returns the object with the amount
function getAnnualOfCategory($category_name, $year, $isIncome) {
    $conn = $GLOBALS['conn'];
    if($isIncome) $sign = ">";
    else $sign = "<";
    
    $sql = "SELECT CONCAT(SUM(amount), ' ', currencies.currency_sign) as 'amount' FROM `transactions`
            JOIN categories on transactions.category_id = categories.category_id
            JOIN currencies on transactions.currency_id = currencies.currency_id
            WHERE categories.category_name = '".$category_name."' AND amount ".$sign." 0
            AND YEAR(transactions.date_completed) = '".$year."'";
    $result = $conn->query($sql);
    
    // No records found
    if ($result->num_rows === 0) {
        return null;
    }

    return $result;
}

//Get Amounts Of Subcategory
//Queries a selected subcategory's amounts summed per month
//Income and Expense are differentiated
//Returns the object with the amount + month number pair
function getAmountsOfSubcategory($subcategory_name, $month, $year, $isIncome) {
    $conn = $GLOBALS['conn'];
    if($isIncome) $sign = ">";
    else $sign = "<";
    
    $sql = "SELECT CONCAT(SUM(amount), ' ', currencies.currency_sign) as 'amount', MONTH(transactions.date_completed) AS 'month' FROM `transactions`
            JOIN subcategories on transactions.subcategory_id = subcategories.subcategory_id
            JOIN currencies on transactions.currency_id = currencies.currency_id
            WHERE subcategories.subcategory_name = '".$subcategory_name."' AND amount ".$sign." 0 AND MONTH(transactions.date_completed) =".$month."
            AND YEAR(transactions.date_completed) = ".$year." 
            GROUP BY month;";
    $result = $conn->query($sql);
    
    // No records found
    if ($result->num_rows === 0) {
        return null;
    }

    return $result;
}

//Get Annual Of Category
//Queries a selected category's summed
//Income and Expense are differentiated
//Returns the object with the amount
function getAnnualOfSubcategory($subcategory_name, $year, $isIncome) {
    $conn = $GLOBALS['conn'];
    if($isIncome) $sign = ">";
    else $sign = "<";
    
    $sql = "SELECT CONCAT(SUM(amount), ' ', currencies.currency_sign) as 'amount' FROM `transactions`
            JOIN subcategories on transactions.subcategory_id = subcategories.subcategory_id
            JOIN currencies on transactions.currency_id = currencies.currency_id
            WHERE subcategories.subcategory_name = '".$subcategory_name."' AND amount ".$sign." 0
            AND YEAR(transactions.date_completed) = '".$year."'";
    $result = $conn->query($sql);
    
    // No records found
    if ($result->num_rows === 0) {
        return null;
    }

    return $result;
}

//Get Subcategories
//Based on category_name, looks for the given category's all subcategories
function getSubcategories($category_name) {
    $conn = $GLOBALS["conn"];

    $sql = "SELECT subcategory_name FROM subcategories
            JOIN categories ON subcategories.category_id = categories.category_id
            WHERE categories.category_name = '".$category_name."';";
        
    $result = $conn->query($sql);

    // No records found
    if ($result->num_rows === 0) {
        return null;
    }
    else return $result;
}

function getSumOfMonth($year, $month, $isIncome){
    $conn = $GLOBALS['conn'];

    if($isIncome) $sign = ">";
    else $sign = "<";

    $sql = "SELECT CONCAT(SUM(amount), ' ', currencies.currency_sign) AS sum FROM transactions
            JOIN currencies ON currencies.currency_id = transactions.currency_id
            WHERE amount ".$sign." 0 AND
            MONTH(date_completed) = ".$month." AND YEAR(date_completed) = ".$year." 
            /*AND paid_by_me != 0*/";

    $result = $conn->query($sql);

    $sum = ($result->fetch_array())["sum"];
    return $sum;
}

function getSumOfAll($year, $isIncome){
    $conn = $GLOBALS['conn'];

    if($isIncome) $sign = ">";
    else $sign = "<";

    $sql = "SELECT CONCAT(SUM(amount), ' ', currencies.currency_sign) AS sum FROM transactions
            JOIN currencies ON currencies.currency_id = transactions.currency_id
            WHERE amount ".$sign." 0 AND
            YEAR(date_completed) = ".$year." 
            /*AND paid_by_me != 0*/";

    $result = $conn->query($sql);

    $sum = ($result->fetch_array())["sum"];
    return $sum;
}

function printOwnSelector(){
    return'
        <a href="?">
    ';

    //TODO
    //Ezzel a kóddal működne, csak ki kéne találni, hogy ezt hova és hogyan illesztem be:
    //$params = array_merge( $_GET, array( 'test' => 'testvalue' ) );
    //$new_query_string = http_build_query( $params );

}

function printYearSelector(){
    $conn = $GLOBALS['conn'];

    //$sql = "SELECT"
    //TODO: get all years dynamically

    return '
        <a href="?year=2024">2024</a>
        <a href="?year=2025">2025</a>
        <a href="?year=2026">2026</a><br><br>
    ';
}

function printNumberOfSubcategories($category_name) {
    $conn = $GLOBALS['conn'];

    $sql = "SELECT * FROM `subcategories`
    JOIN categories ON subcategories.category_id = categories.category_id
    WHERE category_name = '".$category_name."';";

    $result = $conn->query($sql);

    $numberOf = $result->num_rows;

    if($numberOf != 0) return " (".$numberOf.")";
    else return "";
}

?>