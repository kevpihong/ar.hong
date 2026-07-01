<?php 
    


    if(isset($_POST['btnSave'])){

        $userID = 'USER' . date("His");
        $username = $_POST['Username'];
        $email= $_POST['Email'];
        $password = password_hash($_POST['Password'],PASSWORD_DEFAULT);
        $status = $_POST['status'];

        $SQL = "INSERT INTO `tbl_user` (`user_id`, `username`, `email`, `password`, `status`) 
        VALUES ('001', 'admin', 'pihon@gmail.com', 'pihong', 'A');";
        $result = $conn->query($SQL);
         if($result){
            $_SESSION['msg']='Insert succussfully';
            header("Location: ../../view/User/index.php");
            exit();
        }

        

    }

?>