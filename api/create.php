<?php

    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');
    header('Access-Control-Allow-Methods: POST');
    header('Access-Control-Allow-Headers: Access-Control-Allow-Methods, Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With');
    include_once('../core/initialize.php');

    $post = new Post($database);
    //les donnees à deposer proviennent d'un formulaire
    $data = json_decode(file_get_contents('php://input'));
    $post->title = $data->title;
    $post->author = $data->author;
    $post->body = $data->body;
    $post->category_id = $data->category_id;

    //cree le post
    if($post->creeLivre()){
        echo json_encode(
            array("message" => "Livre ajouté"),
        );
    }else{
        echo json_encode(
            array("message" => "Livre non ajouté"),
        );
    }
?>    