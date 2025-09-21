<?php
require("models/player_class.php");

$page_name = "Modifier les classes du jeu";
$template = "views/pages/player_class.php";


if (isset($_POST["action"]) && !empty($_POST["action"])) {
    switch ($_POST["action"]) {
        case "add":
            if (isset($_POST["name"]) && !empty($_POST["name"])) {
                $name = htmlspecialchars($_POST["name"]);
                insertClass($name);
            }
            break;
        case "update":
            if (
                isset($_POST["id"]) && !empty($_POST["id"])
                && isset($_POST["name"]) && !empty($_POST["name"])
            ) {
                $id = htmlspecialchars($_POST["id"]);
                $name = htmlspecialchars($_POST["name"]);
                updateClass($id, $name);
            }
            break;
        case "delete":
            if (isset($_POST["id"]) && !empty($_POST["id"])) {
                $id = htmlspecialchars($_POST["id"]);
                deleteClass($id);
            }
            break;
    }
}
$p_classes = fetchAllClass();
