$(document).ready(function () {
$("a.table-expand").click(function(){
    let category = $(this).closest("tr").data("category");
    $(`tr.subcategory[data-parent='${category}']`).toggle();
    if($(`tr.subcategory[data-parent='${category}']`).length != 0) {
        $(this).text($(this).text() === " ⯈ " ? " ⯆ " : " ⯈ ");
    }
    console.log("click works");
  });
});