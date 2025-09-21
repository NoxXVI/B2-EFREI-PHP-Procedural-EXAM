<?php
require("models/players.php");
require("models/player_class.php");

$page_name = "Modifier les joueurs du jeu";



if (isset($_POST["action"]) && !empty($_POST["action"])) {
    switch ($_POST["action"]) {
        case "add":
            if (isset($_POST["name"], $_POST["player_class"]) && !empty($_POST["name"] && !empty($_POST["player_class"]))) {
                $name = htmlspecialchars($_POST["name"]);
                $class_id = htmlspecialchars($_POST["player_class"]);

                $ATK = rand(1, 10);
                $PV = rand(50, 100);
                $XP = 0;
                insertPlayer($name, $class_id, $ATK, $PV, $XP);
            }
            break;
        case "update":
            if (
                !empty($_POST["id"]) && !empty($_POST["name"]) && !empty($_POST["player_class"]) && !empty($_POST["ATK"]) && !empty($_POST["PV"])
            ) {

                $id = htmlspecialchars($_POST["id"]);;
                $name = htmlspecialchars($_POST["name"]);
                $class_id = htmlspecialchars((int)$_POST["player_class"]);
                $ATK = htmlspecialchars($_POST["ATK"]);
                $PV = htmlspecialchars($_POST["PV"]);
                $XP = htmlspecialchars($_POST["XP"]);

                updatePlayer($id, $name, $class_id, $ATK, $PV, $XP);
            }
            break;
        case "delete":
            if (isset($_POST["id"]) && !empty($_POST["id"])) {
                $id = htmlspecialchars($_POST["id"]);
                deletePlayer($id);
            }
            break;
    }

}
$p_classes = fetchAllClass();
$players =  fetchFilteredPlayers($_GET["search"] ?? null, $_GET["class_id"] ?? null);
$template = "views/pages/players.php";
