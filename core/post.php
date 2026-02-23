<?php
// Tous ce qui est relié à la base de données le CRUD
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
//Read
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
                return $stmt;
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
//create
        //creation d'un livre
        public function creeLivre(){
            //requete
            $query =  "INSERT INTO $this->table SET title =:title, body =:body, author =:author, category_id =:category_id";
            $stmt = $this->conn->prepare($query);
        //ceci c'est pour vérifier les champs envoyés par l'user pour cree le livre.            
            $this->title = htmlspecialchars(strip_tags($this->title));
            $this->body = htmlspecialchars(strip_tags($this->body));
            $this->author = htmlspecialchars(strip_tags($this->author));
            $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        //termine
        //j'associe chaque parametre à une variable 
            $stmt->bindParam(':title', $this->title);
            $stmt->bindParam(':author', $this->author);
            $stmt->bindParam(':body', $this->body);
            $stmt->bindParam(':category_id', $this->category_id);
        //si exercuter
            if($stmt->execute()){
                return true;
            }

            printf('Erreur lors de la création.\n', $stmt->errorInfo());
            return false;

        }    
//update
        public function update(){
            $query = "UPDATE $this->table SET title =:title, author =:author, body =:body, category_id =:category_id WHERE id =:id";

            $stmt = $this->conn->prepare($query);

            $this->title = htmlspecialchars(strip_tags($this->title));
            $this->body = htmlspecialchars(strip_tags($this->body));
            $this->author = htmlspecialchars(strip_tags($this->author));
            $this->category_id = htmlspecialchars(strip_tags($this->category_id));
            $this->id = htmlspecialchars(strip_tags($this->id));

            $stmt->bindParam(':title', $this->title);
            $stmt->bindParam(':author', $this->author);
            $stmt->bindParam(':body', $this->body);
            $stmt->bindParam(':category_id', $this->category_id);
            $stmt->bindParam(':id', $this->id);

            if($stmt->execute()){
                return true;
            }

            printf("Modification non effectuée", $stmt->errorInfo());
            return false;
        }    
//delete
        public function delete(){

            $query = "DELETE FROM $this->table WHERE id =:id";
            $stmt=$this->conn->prepare($query);
            $this->id = htmlspecialchars(strip_tags($this->id));

            $stmt->bindParam(':id', $this->id);

            if($stmt->execute()){
                return true;
            }
            printf("Erreur lors de la suppression %s \n", $stmt->errorInfo());
            return false;
        }
    }
?>