<?php
$conn=new mysqli("localhost","root","","school");
if($conn->connect_error){
    die(
        json_encode([
            "status"=>false,
            "message"=>"connection failed"
        ])
    );
}
?>
