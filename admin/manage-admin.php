<?php include('partial/menu.php'); ?>
        
        <!-- Main Content Section Starts -->
         <div class="main-content">
            <div class="wrapper">
                <h1>Manage Admin</h1>

                <br><br>
                <!-- BUtton -->
                 <a href="add-admin.php" class="btn-primary">Add Admin</a>
                 <br><br><br>

                <table class="tbl-full">

                    <tr>
                        <th>S.R.</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Actions</th>
                    </tr>

                    <tr>
                        <td>1</td>
                        <td>Faizan Tanoli</td>
                        <td>FaizanTanoli</td>
                        <td>
                            <a href="#" class="btn-secondary">Update Admin</a>
                            <a href="#" class="btn-danger">Delete Admin</a>
                        </td>
                    </tr>
                </table>

            </div>
         </div>
        <!-- Main Content Section Ends -->

<?php include('partial/footer.php'); ?>