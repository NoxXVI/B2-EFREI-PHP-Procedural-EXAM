<?php
require_once("models/_db_connect.php");


function insertPlayer($name, $class_id, $ATK, $PV, $XP)
{
    $sql = "INSERT INTO player (username, class_id, ATK, PV, XP) 
            VALUES (:name, :class_id, :ATK, :PV, :XP)";
    $query = dbConnect()->prepare($sql);
    return $query->execute([
        ":name" => $name,
        ":class_id" => $class_id,
        ":ATK" => $ATK,
        ":PV" => $PV,
        ":XP" => $XP
    ]);
}

function fetchAllPlayers()
{
    $sql = "SELECT p.id, p.username, c.name AS class_name, p.class_id ,p.ATK, p.PV, p.XP 
            FROM player p
            JOIN class c ON p.class_id = c.id";
    $query = dbConnect()->prepare($sql);
    $query->execute();
    return $query->fetchAll();
}

function deletePlayer($id)
{
    $sql = "DELETE FROM player WHERE id = :id";
    $query = dbConnect()->prepare($sql);
    return $query->execute([
        ":id" => $id
    ]);
}

function updatePlayer($id, $name, $class_id, $ATK, $PV, $XP)
{
    $sql = "UPDATE player
            SET username = :name, class_id = :class_id, ATK = :ATK, PV = :PV, XP = :XP 
            WHERE id = :id";
    $query = dbConnect()->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->bindParam(':name', $name, PDO::PARAM_STR);
    $query->bindParam(':class_id', $class_id, PDO::PARAM_INT);
    $query->bindParam(':ATK', $ATK, PDO::PARAM_INT);
    $query->bindParam(':PV', $PV, PDO::PARAM_INT);
    $query->bindParam(':XP', $XP, PDO::PARAM_INT);
    return $query->execute();
}

function fetchFilteredPlayers($search = null, $class_id = null)
{
    $sql = "SELECT p.id, p.username, c.name AS class_name, p.class_id, p.ATK, p.PV, p.XP 
            FROM player p
            JOIN class c ON p.class_id = c.id
            WHERE 1";
    $params = [];

    if (!empty($search)) {
        $sql .= " AND p.username LIKE :search";
        $params[':search'] = '%' . $search . '%';
    }

    if (!empty($class_id)) {
        $sql .= " AND c.id = :class_id";
        $params[':class_id'] = $class_id;
    }

    $query = dbConnect()->prepare($sql);
    $query->execute($params);
    return $query->fetchAll();
}