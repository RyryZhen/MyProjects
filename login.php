    <form action="" method="post">

    <input type="text" name="email" placeholder="Enter email here">
    <input type="text" name="password" placeholder="Enter password here">
    <button type="submit" name="submit">Submit</button>
    </form>

    <?php
    include('config.php');
    if(isset($_POST['submit'])){
        $email =$_POST['email'];
        $password = $_POST['password'];


        $cmd = "SELECT * from users WHERE username='$email' and password=MD5('$password')";
        $sql = mysqli_query($conn, $cmd);

        if(mysqli_num_rows($sql)>0){
            $rows = mysqli_fetch_assoc($sql);

            if($rows['role'] === 'admin'){
                header('Location: admin_dashboard.php');
            }else{
                header('Location: employee_dashboard.php');
            }
        
        }
    }

    ?>