<?php
require_once('./init/init.php');

if (isset($_GET['id'])) {
    deleteMovie($_GET['id']);
}

header("Location: ./?page=admin_site/list");
exit;