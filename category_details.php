<!DOCTYPE html> 
<html>
<?php
    //Starting Parameters

    include("functions/menu.php");
    include("functions/functions.php");
    include("functions/getIncomeSummaryTable.php");
    include("functions/connection.php");

    $pageId = 9;

    $conn = createConnection();
?>
<head>
    <title><?php echo getPageTitle($pageId) ?></title>
    <link rel="stylesheet", href="style.css">
</head>
<body>

<h1>FinTrack</h1>

<h2>Menü</h2>

<?php
ShowHeader($pageId);
?>

<h2>Kategória részletek</h2>



</body>

<?php
//CLose connection
$conn->close();
?>

</html>
