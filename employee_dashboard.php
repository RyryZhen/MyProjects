<form id="dtrForm">
    <input type="text" name="employee_id" placeholder="Employee ID" required><br><br>
    <input type="text" name="employee_name" placeholder="Employee Name" required><br><br>
    <button type="submit">Time In / Time Out</button>
</form>

<div id="msg"></div>


<a href="logout.php">LogOut</a>


<script src="jquery-3.7.1.js"></script>

<script>
$(document).ready(function () {
    $("#dtrForm").submit(function(e){
        e.preventDefault(); // stop normal form submission

        $.ajax({
            url: "timein_timeout.php",  // file must exist in the same folder
            type: "POST",
            data: $(this).serialize(),
            success: function(response){
                $("#msg").html(response);  // show response in div
            },
            error: function(xhr, status, error){
                $("#msg").html("AJAX error: " + error);
            }
        });
    });
});

$(document).on("click",".delete",function(){
    if(confirm("Delete record?")){
        $.post("delete.php",{id:$(this).data("id")},loadData);
    }
});
</script>




