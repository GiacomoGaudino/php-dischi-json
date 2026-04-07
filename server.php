<?php

$jsonString = file_get_contents('./list.json');
$data = json_decode($jsonString, true);
$newEntry = [
    "titolo" => $_POST['titolo'],
    "artista" => $_POST['artista'],
    "cover" => $_POST['cover'],
    "anno" => intval($_POST['anno']),
    "genere" => $_POST['genere']
];

$data[] = $newEntry;
$jsonStringModified = json_encode($data);
file_put_contents('./list.json', $jsonStringModified);
header('Location: index.php');

?>