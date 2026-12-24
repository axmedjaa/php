<?php
header('content-type:application/json');
require 'config.php';
function clean($conn,$field){
    return trim($_POST[$field]?? '');
}
function createstd($conn)
{
    $fullname=clean($conn,'fullname');
    $password=clean($conn,'password');
    if($fullname=="" || $password==""){
        return[
        "status"=>false,
        "message"=>"fullname and password are required"
        ];
    }
    $check=$conn->query("select id from students where fullname='$fullname'");
    if($check->num_rows>0){
        return[
        "status"=>false,
        "message"=>"student already exists"
        ];
    }
    $sql="insert into students (fullname,password)
    values($fullname,PASSWORD('$password'))";
    if($conn->query($sql)){
         return[
        "status"=>true,
        "message"=>"student registered successfully",
        "data"=>[
            "id"=>$conn->insert_id
        ]
        ];
    }
}
if($_SERVER['REQUEST_METHOD']=='POST'){
    $response=createstd($conn);
    echo json_encode([
        "registration"=>$response
    ], jSON_PRETTY_PRINT);
}
?>