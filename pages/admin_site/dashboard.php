<h1>Dashboard</h1>
<?php
     if(isset($_SESSION['user_id'])){
        echo 'ID:' . $_SESSION['user_id'];
    }
?>