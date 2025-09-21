<?php
require_once("models/_db_connect.php");

function fetchAllClass(){
    $sql = "SELECT * FROM class";
    $query = dbConnect()->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function deleteClass($id){
    $sql = "DELETE FROM class WHERE id = :id";
    $query = dbConnect()->prepare($sql);
    return $query->execute([
        ":id" => $id
    ]);
}

function updateClass($id, $name) {
    $sql = "UPDATE class SET name = :name WHERE id = :id";
    $query = dbConnect()->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    return $query->execute();
}

function insertClass($name) {
    $sql = "INSERT INTO class (name) VALUES (:name)";
    $query = dbConnect()->prepare($sql);
    return $query->execute([":name"=> $name]);
}