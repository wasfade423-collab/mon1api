<?php
    //headers
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');

    include_once("../core/initialize.php");

    //creer un objet Post

    $post = new Post($database);


//recuperons l'id
    $postId = isset($_GET['id']) ? $_GET['id'] : 1; 

    //afficher les posts
    $post->recuperer_on($postId);
    //les elements à afficher
    
    $post_array = array(
        'id' => $post->id,
        'title' => $post->title,
        'body' => html_entity_decode($post->body),
        'author' => $post->author,
        'category_name' => $post->category_name,
    );
    //encodage en JSON
    echo json_encode($post_array);

?>
