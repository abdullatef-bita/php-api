<?php
header("Content-Type: application/json");
require 'vendor/autoload.php';

$client = new MongoDB\Client("mongodb+srv://aboodalashwal:alashwal@cluster0.xkcinbf.mongodb.net/?retryWrites=true&w=majority");
$col = $client->DataBase->test_android;

$action = $_GET['action'] ?? $_POST['action'] ?? "";

if ($action == "check") {
    $serial = $_GET['serial'];
    $data = $col->findOne(['serial' => $serial]);

    if (!$data) {
        echo json_encode(["exists" => false]);
        exit;
    }

    echo json_encode([
        "exists" => true,
        "reg" => $data["reg"],
        "end_date" => $data["end_date"]
    ]);
    exit;
}

if ($action == "insert") {
    $json = json_decode(file_get_contents("php://input"), true);

    $serial = $json["serial"];
    $phone  = $json["phone"];
    $copon  = $json["copon"];

    $start = date("d-m-Y");
    $end   = date("d-m-Y", strtotime("+30 days"));

    $col->insertOne([
        "serial" => $serial,
        "phone" => $phone,
        "start_date" => $start,
        "end_date" => $end,
        "reg" => "0",
        "copon" => $copon,
        "active" => "true"
    ]);

    echo json_encode(["success" => true]);
    exit;
}

echo json_encode(["error" => "Invalid action"]);
