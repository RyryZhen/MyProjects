
<input type="text" name="search" id="search" placeholder="Search item here">
<table border="1" style="border-collapse: collapse;">
    <thead>
        <tr>
            <td>ID</td>
            <td>Name</td>
            <td>Date</td>
            <td>Time In</td>
            <td>Time Out</td>
            <td>Hours</td>
            <td>Status</td>
            <td>Action</td>
        </tr>
    </thead>
    <tbody id="tbody"></tbody>
</table>



<form id="editForm" style="display:none;">
    <h3>Edit DTR Record</h3>
    <input type="hidden" name="dtr_id" id="edit_id">
    Time In: 
    <input type="time" name="time_in" id="edit_time_in" step="1">
    Time Out: 
    <input type="time" name="time_out" id="edit_time_out" step="1">
    <button type="submit">Save Changes</button>
    <button type="button" id="cancelEdit">Cancel</button>
</form>


    <script src="jquery-3.7.1.js"></script>
<script>
    function loadData(search=""){
        $.ajax({
            url: "fetch.php",
            method: "POST",
            data:{search:search},
            success:function(data){
                $("#tbody").html(data);
            }
        })
    }
    loadData();


    $("#search").on("keyup",  function(){
        loadData($(this).val())
    })

    // taga delete
$(document).on("click",".delete",function(){
    if(confirm("Delete record?")){
        $.post("delete.php",{id:$(this).data("id")},loadData);
    }
});



// EDIT BUTTON CLICK
$(document).on("click",".edit",function(){
    $("#editForm").show();
    $("#edit_id").val($(this).data("id"));
    $("#edit_time_in").val($(this).data("in"));
    $("#edit_time_out").val($(this).data("out"));
});

// CANCEL EDIT
$("#cancelEdit").click(function(){
    $("#editForm").hide();
});

// SUBMIT EDIT FORM
$("#editForm").submit(function(e){
    e.preventDefault();
    $.ajax({
        url:"edit_update.php",
        method:"POST",
        data: $(this).serialize(),
        success:function(res){
            alert(res);
            $("#editForm").hide();
            loadData();
        }
    });
});
</script>