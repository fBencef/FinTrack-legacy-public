<?php

function loadForm($isEditMode = false) {
    $conn = $GLOBALS['conn'];

    //Get item to edit if needed
    if($_SERVER["REQUEST_METHOD"] == "POST") $isEditMode = false; //Temporary solution (after submitting the form, de GET data resets, causing errors)
    if($isEditMode) {
        $item = getTransactionItem($_GET["transaction_id"]);
    }
    else $item = null;

    //Get content of Dropdowns
    
    //Categories
    $sql = "SELECT * FROM categories;";
    $resultCategory = $conn ->query($sql);

    //Subcategories
    $sql = "SELECT * FROM subcategories;";
    $resultSubcategory = $conn ->query($sql);

    //Currencies
    $sql = "SELECT * FROM currencies";
    $resultCurrency = $conn -> query($sql);

    //Accounts
    $sql = "SELECT * FROM accounts";
    $resultAccount = $conn -> query($sql);

    //Print the form according to input / edit mode
    
    if(!$isEditMode){
        echo'
            <div class="input-form">
            <form action="'.htmlspecialchars("newTransaction.php").'" method="POST">
            <h3 class="form-item">Új tétel</h3>
        ';
    }
    else {
        echo'
            <div class="input-form">
            <form action="'.htmlspecialchars("editTransaction.php").'" method="POST">
            <h3 class="form-item">Tétel szerkesztése</h3>
        ';        
    }

    //Amount
    echo'
    <div class="container form-item">
    <input id="inputAmount" type="number" name="amount" placeholder="Összeg" class="input-box" id="input-amount" value='.($isEditMode === false ? null : abs($item["amount"])).'>';
    
    //Currencies Dropdown
    echo '<select id ="currency" name="currency_id">';
    foreach ($resultCurrency as $currency) {
        echo '<option value="'.$currency["currency_id"].'" '.(($isEditMode === true && $item["currency_id"] === $currency["currency_id"]) ? "selected" : "").'>'.$currency["currency_sign"].'</option>';
    }
    echo '</select>
    </div><br>';
    
    //Direction
    //In AddItem mode, Plus direction is always checked by default
    //In EditMode, the respective direction is checked
    if(!$isEditMode){
        print '
        <div class="container">
            <div class="radio-wrap">
                <input type="radio" id="directionPlus" name="direction" value="+" class="hidden" ons'.($_GET["isIncome"] == "true" ? "checked" : "").'>
                <label for="directionPlus" class="radio-label"> Bevétel</label>
                <input type="radio" id="directionMinus" name="direction" value="-" class="hidden" '.($_GET["isIncome"] == "false" ? "checked" : "").'>
                <label for="directionMinus" class="radio-label"> Kiadás</label><br>
            </div>
        </div>
        ';
    }
    else {
        print '
        <div class="container">
            <div class="radio-wrap">
                <input type="radio" id="directionPlus" name="direction" value="+" class="hidden" '.($item["amount"] > 0 ? "checked" : "").'>
                <label for="directionPlus" class="radio-label"> Bevétel</label>
                <input type="radio" id="directionMinus" name="direction" value="-"  class="hidden" '.($item["amount"] < 0 ? "checked" : "").'>
                <label for="directionMinus" class="radio-label"> Kiadás</label><br>
            </div>
        </div>
        ';
    }
    
    //Categories Dropdown
    echo '<div class="input-subtitle"><p>Kategória</p></div>';
    echo '<div class="container">';
    echo '<select id ="categories" name="category_id" class="input-dropdown">';
    foreach ($resultCategory as $category) {
        echo '<option value="'.$category["category_id"].'"'.(($isEditMode === true && $item["category_id"] === $category["category_id"]) ? "selected" : "").'>'.$category["category_name"].'</option>';
    }
    echo '</select>';

    //Subcategories Dropdown
    echo '<select id ="subcategories" name="subcategory_id" class="input-dropdown">';
    echo '<option value="'.null.'">-</option>';
    foreach ($resultSubcategory as $subcategory) {
        echo '<option value="'.$subcategory["subcategory_id"].'"'.(($isEditMode === true && $item["subcategory_id"] === $subcategory["subcategory_id"]) ? "selected" : "").'>'.$subcategory["subcategory_name"].'</option>';
    }
    echo '</select></div>';

    //Accounts Dropdown
    echo '<div class="input-subtitle"><p>Számla</p></div>';
    echo '<select id ="account" name="account_id" class="input-dropdown">';
    foreach ($resultAccount as $account) {
        echo '<option value="'.$account["account_id"].'"'.(($isEditMode === true && $item["account_id"] === $account["account_id"]) ? "selected" : "").'>'.$account["account_name"].'</option>';
    }
    echo '</select>';

    //Date Completed
    echo '<div class="input-subtitle"><p>Teljesítés dátuma</p></div>';
    echo 
    '<div class="container">
        <input type="date" name="date" class="input-date" id="input-date" value="'.($isEditMode === true ? $item["date_completed"] : "").'">
        <button class="date-set-button" id="dateSetYesterday" onclick="setDateYesterday()">Tegnap</button>
        <button class="date-set-button" id="dateSetToday" onclick="setDateToday()">Ma</button>
    </div>';

    
    //PaidByMe
    echo'
        <div class="container", id="paidbyme-switch">
        <label class="switch">
            <input type="hidden" value="false" name="paidbyme">
            <input type="checkbox" id="paidbyme" name="paidbyme" value="true" '.($isEditMode === true && $item["paid_by_me"] == false ? "" : "checked" ).'>
            <span class="slider"></span>
        </label>
        <label for="paidbyme" id="switch-label"> Saját kiadás</label><br>
        </div>
    ';

    //Comment
    echo '<div class="input-subtitle"><p>Megjegyzés</p></div>';
    echo'<div class="container"><input type="text" name="comment" class="input-box" value="'.($isEditMode === true ? $item["comment"] : "").'"></div>';

    //Save the ID for POST
    IF($isEditMode) echo '<input type="hidden" name="transaction_id" value="'.$item["transaction_id"].'">';
    
    //Submit
    echo'
        <div class="container">
            <input type="submit" value="Rögzítés" class="form-submit">
        </div>

    </form>
    </div>
    ';
}

?>