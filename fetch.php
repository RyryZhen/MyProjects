<?php
include "config.php";

$search = $_POST['search'] ?? '';

$sql = "SELECT * FROM dtr 
        WHERE employee_id LIKE '%$search%'
        OR employee_name LIKE '%$search%'
        OR status LIKE '%$search%'
        OR dtr_date LIKE '%$search%'
        ORDER BY dtr_date DESC";

$q = mysqli_query($conn, $sql);

while($r = mysqli_fetch_assoc($q)){
    echo "<tr>
        <td>{$r['employee_id']}</td>
        <td>{$r['employee_name']}</td>
        <td>{$r['dtr_date']}</td>
        <td>{$r['time_in']}</td>
        <td>{$r['time_out']}</td>
        <td>{$r['total_hours']}</td>
        <td>{$r['status']}</td>
        <td>
            <!-- EDIT BUTTON -->
            <button class='edit' 
                data-id='{$r['dtr_id']}' 
                data-in='{$r['time_in']}' 
                data-out='{$r['time_out']}'>
                Edit
            </button>

            <!-- DELETE BUTTON -->
            <button class='delete' data-id='{$r['dtr_id']}'>
                Delete
            </button>
        </td>
    </tr>";
}
?>
