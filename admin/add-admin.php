<?php include('partial/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Add Admin</h1>

        <br><br><br>

        <form action="" method="POST">

            <table class="tbl-30">

                <tr>
                    <td>Full Name:</td>
                    <td>
                        <input type="text" name="full_name" placeholder="Your Full Name">
                    </td>
                </tr>

                <tr>
                    <td>UserName:</td>
                    <td>
                        <input type="text" name="username" placeholder="Your Username">
                    </td>
                </tr>

                <tr>
                    <td>Password:</td>
                    <td>
                        <input type="password" name="password" placeholder="Your Password">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="submit" name="submit" value="Add Admin" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<?php include('partial/footer.php'); ?>

<?php 

    if(isset($_POST['submit']))  {

        // get the data from from
        $full_name = $_POST['full_name'];
        $user_name = $_POST['username'];
        $password = md5($_POST['password']); // password encrpyted.

        // sql qury to save the data database
        $sql = "INSERT INTO tbl_admin  SET
        full_name = '$full_name',
        username = '$user_name',
        password = '$password'
        ";

        // executing query and saving data in database
         $res = mysqli_query($conn , $sql) or die(mysqli_error());

        // check whether the (query is ececuted) data is inserted or not display appropiate msg
        if($res == TRUE) {

            // echo "Data inserted";
            $_SESSION['add'] = "Add Admin Sucessfully";
            // redirect page to manage admin
            header("location:" .SITEURL."/admin/manage-admin.php");

        } else {

            // echo "Failed to data inserted";
            $_SESSION['add'] = "Failed to Add Admin";
            // redirect page to add admin
            header("location:" .SITEURL."/admin/add-admin.php");

        }

    }

?>