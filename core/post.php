<?php
    class Post{
        //les membres de la database

        //les attributs
        private $conn;
        private $table = "post";

        //les informations d'un post
        public $id;
        public $category_id;
        public $category_name;
        public $title;
        public $body;
        public $author;
        public $create_at;
        
        //constructeur
        public function __construct($db){
            $this->conn = $db;
        }

        //recupération de la Database

        //recuperer les posts de la base de donnees
        public function recuperer(){
            $query = "SELECT 
                c.category_name,
                p.id,
                p.category_id,
                p.title,
                p.body,
                p.author,
                p.create_at
             FROM $this->table p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.create_at DESC";
            $stmt = $this->conn->prepare($query);
            if($stmt->execute()){
                return $stmt->fetch(PDO::FETCH_ASSOC);
            }
        }
        public function recuperer_on($id){
            $query = "SELECT 
                c.category_name,
                p.id,
                p.category_id,
                p.title,
                p.body,
                p.author,
                p.create_at
             FROM $this->table p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = $id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            if($stmt->execute()){
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $this->title = $row['title'];
                $this->body = $row['body'];
                $this->author = $row['author'];
                $this->category_name = $row['category_name'];
                $this->category_id = $row['category_id'];
            }            
        }
    }
?>