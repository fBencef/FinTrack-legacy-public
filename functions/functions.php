<?php
//Get Page Title
//Queries the current page's title from the DB by page ID
//Returns the page title as a string
function getPageTitle($pageId): string{
    $conn = $GLOBALS['conn'];
    $sql = "SELECT `page_name` FROM `site_pages` WHERE `page_id` = " .$pageId. " ORDER BY `page_order` ASC;";
    $result = $conn->query($sql);
    $row = mysqli_fetch_array($result);
    return "FinTrack | ".$row[0];
}

//Show Header
//Prints the title and the menu, marks the current page with the pageId parameter
function ShowHeader($pageId) {
    $conn = $GLOBALS['conn'];
    $sql = "SELECT * FROM `site_pages` WHERE `page_is_active` = 1 ORDER BY `page_order` ASC;";
    $result = $conn->query($sql);

    echo"<h1>FinTrack</h1>";
    echo"<ul class='menu'>";

    while($row = $result->fetch_assoc()) {
        if($row["page_id"] == $pageId) {
            echo "<li class='menu-item-active'><a class='menu-link active' href='".$row["page_url"]."'</a>".$row["page_name"]."</li>";
        }
        else echo "<li class='menu-item'><a class='menu-link' href='".$row["page_url"]."'>".$row["page_name"]."</a></li>";
    }

    echo"</ul>";
}

//Get Months
//Returns an array with Hungarian month names
function getMonths() {
    $months = ["","Január","Február","Március","Április","Május","Június","Július","Augusztus","Szeptember","Október","November","December"];
    return $months;
}

//Format Amount
function formatAmount($amount) {
    // Separate the number and currency sign, accounting for negative numbers
    if (preg_match('/^(-?\d+)\s*(.*)$/', trim($amount), $matches)) {
        $number = $matches[1]; // Extract the numeric part (with possible negative sign)
        $currencySign = trim($matches[2]); // Extract the currency sign

        // Add spaces after every 3rd digit from the right for the absolute value
        $formattedNumber = number_format(abs((int)$number), 0, '', ' ');

        // Add the negative sign back if the number was negative
        /*if ($number < 0) {
            $formattedNumber = '-' . $formattedNumber;
        }*/

        // Combine the formatted number with the currency sign
        return $formattedNumber . ' ' . $currencySign;
    }
    

    // If the input doesn't match the expected format, return it unchanged
    return $amount;
}

function getTransactionItem($id) {
    $conn = $GLOBALS["conn"];
    
    $sql = "SELECT *, currencies.currency_sign, category_name, subcategory_name, account_name, transactions.currency_id FROM transactions
            JOIN currencies on transactions.currency_id = currencies.currency_id
            JOIN categories on transactions.category_id = categories.category_id
            LEFT JOIN subcategories on transactions.subcategory_id = subcategories.subcategory_id
            JOIN accounts on transactions.account_id = accounts.account_id
            WHERE transaction_id =".$_GET["transaction_id"].";";

    $result = $conn->query($sql);

    $row = $result->fetch_assoc();

    return $row;
}

function check_login(){

    session_start();
    
    //Check if the session is started
    if (!isset($_SESSION['user_name'])) {
        header("Location: login.php");
        exit;
    }

    echo "Bejelentkezve, mint: ".$_SESSION["user_name"].". <a href='logout.php'>Kijelentkezés</a>";
}


?>