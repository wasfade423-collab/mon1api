<?php
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: PUT');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Origin, Access-Control-Allow-Methods, Authorization, Access-Control-Allow-Headers, X-Requested-With');
    include_once('../core/initialize.php');

    $post = new Post($database);
    
    //je recupère ce que la personne tape
    $data = json_decode(file_get_contents('php://input'));
    //je donne les informations à mon post
    $post->title = htmlspecialchars(($data->title));
    $post->author = htmlspecialchars(strip_tags($data->author));
    $post->body = htmlspecialchars(strip_tags($data->body));
    $post->category_id = htmlspecialchars(strip_tags($data->category_id));
    $post->id = $data->id;
    
    if($post->update()){
        echo json_encode(
            array("message"=>"Modification effectué.")
        );
    }else{
        echo json_encode(
            array("messae"=>"Modification non effectué")
        );
    }
?>