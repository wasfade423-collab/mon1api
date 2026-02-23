<?php
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: DELETE');
    header('Access-Cntrol-Allow-Headers: Access-Control-Allow-Origin, Content-Type, Access-Control-Allow-Methods, Access-Cntrol-Allow-Headers, Authorization, X-Requested-With');
    include_once("../core/initialize.php");

    $post = new Post($database);

    $data = json_decode(file_get_contents('php://input'));
    $post->id = htmlspecialchars(strip_tags($data->id));

    if($post->delete()){
        echo json_encode(
            array("message"=>"Suppression effectuée")
        );
    }else{
        echo json_encode(
            array("message"=>"Suppression non effectuée")
        );
    }
?>