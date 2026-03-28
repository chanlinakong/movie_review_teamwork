<?php
    function logUserIn($username, $passwd)
    {
        global $db;
        $query = $db->prepare("SELECT * FROM tbl_users WHERE username=? AND passwd=?");
        $query->bind_param("ss", $username, $passwd); //s for binding parameter and specify the datatype
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows) {
            return $result->fetch_object();
        } 
        return false;
    }

    function loggedInUser(){
        global $db;
        if(!isset($_SESSION['user_id'])){
            return null;
        }
        $user_id = $_SESSION['user_id'];
        //print_r($user_id);->null
        $query = $db->prepare("SELECT * FROM tbl_users WHERE user_id=?");
        $query->bind_param("s", $user_id);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows) {
            return $result->fetch_object();
        }
        return null; 
    }

    function usernameExist($username){
        global $db;
        $query = $db->prepare("SELECT * FROM tbl_users WHERE username=?");
        $query->bind_param("s", $username);
        $query->execute();
        $result = $query->get_result();
        if ($result->num_rows) {
            return true;
        } 
        return false;
    }

    function registerUser($name, $username, $passwd){
        global $db;
        if(usernameExist($username)){
            return false;
        }
        $query = $db->prepare("INSERT INTO tbl_users (name,username,passwd) values(?,?,?)");
        $query->bind_param("sss",$name,$username,$passwd);
        $query->execute();
        if($db->affected_rows){
            return true;
        }//return early no need else, the process is ended
        return false;
    }

    function isAdmin(){
        $user = loggedInUser();
        //remember to always use * in select of loggedInUser() (for db does not have a lot of fields)
        return $user && $user->level === 'ADMIN';
    } 

    function validateOldPasswd($oldPassword){
        $user = loggedInUser();
        return $user && $user->passwd === $oldPassword;
    }
    function updatePasswd($oldPassword,$newPassword){
        if(!isset($_SESSION['user_id'])){
            return null;
        }
        $user_id = $_SESSION['user_id'];
        global $db;
        $query = $db->prepare("UPDATE tbl_users SET passwd=? WHERE user_id=?");
        $query->bind_param("ss", $newPassword, $user_id); 
        $query->execute();
        if($db->affected_rows){
            return true;
        }
        return false;
    }

    //used by changeProfileImage($image) to get image path
    //used by create user
    function uploadImage($image){
        $img_name = $image['name'];
        $img_size = $image['size'];
        $tmp_name = $image['tmp_name'];
        $error = $image['error'];

        $dir = './assets/images/';

        $allow_exs = ['jpg','png','jpeg'];
        $image_ex = pathinfo($img_name,PATHINFO_EXTENSION);
        $image_lowercase_ex = strtolower($image_ex);

        if(!in_array($image_lowercase_ex, $allow_exs)){
            throw new Exception('File extension is not allowed!');
        }

        if($error > 0){
            throw new Exception('Unknown error occurred!');
        }

        if($img_size > 500000){
            throw new Exception('File size is too large!');
        }

        $new_image_name = uniqid("Image-") . '.' . $image_lowercase_ex;
        $image_path = $dir . $new_image_name;
        move_uploaded_file($tmp_name, $image_path);
        return $image_path;
    }

    function changeProfileImage($image){
        global $db;
        $user = loggedInUser();
        $image_path = uploadImage($image);
        if($image_path && $user -> photo){
            unlink($user -> photo);
        }
        $query = $db->prepare('Update tbl_users set photo = ? where user_id = ?');
        $query -> bind_param('sd',$image_path,$user -> user_id);
        $query -> execute();
        if($db -> affected_rows){
            return true;
        }
        return false;
    }

    function deleteProfileImage(){
        global $db;
        $user = loggedInUser();
        if($user -> photo){
            unlink($user -> photo);
        }

        if($user -> photo != null){
            $query = $db->prepare("Update tbl_users set photo = NULL where user_id = ?");
            $query -> bind_param('s',$user -> user_id);
            $query -> execute();
            if($db -> affected_rows){
                return true;
            }
        }
        return false;
    }


