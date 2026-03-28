<!-- connecting string to database -->
 <?php 
    $host='localhost'; 
    // OR '127.0.0.1'
    $dbuser = 'root';
    $dbpassword = '';
    $dbname = 'movie_review';
    $port = 3306;

    //mysql connect
    $db = new mysqli($host, $dbuser, $dbpassword, $dbname,$port);

    if($db->connect_error){
        echo 'Connection Failed.' . $db->connect_error;
        die();//stop executing the code below
    }
 ?>