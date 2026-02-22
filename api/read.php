<?php
    //headers
    header('Access-Control-Allow-Origin: *');
    header('Content-Type: application/json');

    include_once("../core/initialize.php");

    //creer un objet Post

    $post = new Post($database);

    //afficher les posts
    $posts = $post->recuperer();
    //nombre de lignes que la method PDO execute a envoyé
    $nombre = $posts->rowCount();

    if($nombre > 0){
        $posts_array = array();
        $posts_array['data'] = array();
        
        while($row = $posts->fetch(PDO::FETCH_ASSOC)){
            extract($row);
            $post_itiem = array(
                'id' => $id,
                'title' => $title,
                'body' => html_entity_decode($body),
                'author' => $author,
                'category_id' => $category_id,
                'category_name' => $category_name

            );
            array_push($posts_array['data'], $post_item);

        }
        echo json_encode($posts_array);
    }else{
        echo json_encode(array('message' => "Aucune post pour le moment."));
    }
?>
