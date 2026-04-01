<?php
require_once('db.php');
// $name = $_POST['name'];
// echo $name; 
$action = $_GET['action'];
echo $action;
 $response = array(
           "error" => true,
            "message" => "User Cannot be added Successfully"
        );

if($action == "created_at"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "Insert into users (name,email,password) values ('$name','$email','$password')";
    $result= $mysqli->query($query);
   
    if($result){
        $response['error'] = false;
        $response['message'] = "User added Successfully"; 
       
    }
     echo json_encode($response);
    die();
          
    } else if($action == "login"){
        $email = $_POST["email"];
        $password = $_POST["password"];
        $query = "Select * from users where email = '$email' and password = '$password'";
        $result = $mysqli->query($query);
        if($result->num_rows > 0){
            $userRow = $result->fetch_assoc();
            $response ['error'] = false;
            $response['message'] = 'User login';
            $response['data'] = $userRow;
            echo json_encode($response);
            die();

        }
    }
    
exit();
?>