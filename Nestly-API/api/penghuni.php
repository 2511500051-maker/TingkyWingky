
<?php

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once "../config.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    $sql = "SELECT
                p.id,
                p.kode_penghuni,
                p.nama,
                p.no_hp,
                k.kode_kamar,
                k.tipe_kamar
            FROM penghuni p
            JOIN kamar k ON p.kamar_id = k.id";

    $result = $conn->query($sql);

    if ($result) {
        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode([
            "status" => true,
            "message" => "Data penghuni berhasil diambil",
            "data" => $data
        ]);
    } else {
        http_response_code(500);

        echo json_encode([
            "status" => false,
            "message" => "Gagal mengambil data penghuni",
            "data" => null
        ]);
    }

} else {
    http_response_code(405);

    echo json_encode([
        "status" => false,
        "message" => "Method tidak diizinkan",
        "data" => null
    ]);
}

?>
