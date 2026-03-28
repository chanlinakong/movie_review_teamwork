<?php
function createUser($name, $username, $passwd, $photo)
{
    global $db;
    $image_path = null;
    if (!empty($photo['name'])) {
        $image_path = uploadImage($photo);
    }
    $query = $db->prepare('INSERT INTO tbl_users (name,username,passwd,photo) VALUES(?,?,?,?)');
    $query->bind_param('ssss', $name, $username, $passwd, $image_path);
    $query->execute();
    if ($db->affected_rows) {
        return true;
    }
    return false;
}

function getUsers()
{
    global $db;
    $query = $db->prepare("SELECT * FROM tbl_users WHERE level<>'ADMIN'");
    $query->execute();
    $result = $query->get_result();
    if ($result->num_rows) {
        return $result;
    }
    return false;
}

function readUser($id)
{
    global $db;
    $query = $db->prepare("SELECT * FROM tbl_users WHERE user_id=?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    //return $result->fetch_object();
    if ($result->num_rows) {
        return $result->fetch_object();
    }
    return null;
}

function deleteUser($id)
{
    global $db;
    $query = $db->prepare("DELETE FROM tbl_users WHERE user_id=?");
    $query->bind_param("i", $id);
    $query->execute();
    if ($db->affected_rows) {
        return true;
    }
    return false;
}

function updateUser($id, $name, $username, $passwd, $photo)
{
    global $db;
    $targetUser = readUser($id);
    if (empty(($passwd))) {
        $targetUser->passwd;
    }

    $image_path = null;
    if (!empty($photo['name'])) {
        $image_path = uploadImage($photo);
    }

    if ($image_path) {
        $query = $db->prepare('UPDATE tbl_users SET name=?, username=?, passwd=?, photo=? WHERE user_id=?');
        $query->bind_param('ssss', $name, $username, $passwd, $image_path, $id);
    } else {
        $query = $db->prepare('UPDATE tbl_users SET name=?, username=?, passwd=? WHERE user_id=?');
        $query->bind_param('ssss', $name, $username, $passwd, $id);
    }

    $query->execute();
    if ($db->affected_rows) {
        return true;
    }
    return false;
}
?>