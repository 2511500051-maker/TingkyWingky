<?php
ob_start();
ini_set('display_errors', 0);
error_reporting(0);

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    ob_end_clean();
    http_response_code(200);
    exit;
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_nestly";

$conn = mysqli_connect($host,$user, $pass,$db);

if (!$conn) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode([
        "status" => false,
        "message" => "Koneksi database gagal: " . mysqli_connect_error()
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];$input = json_decode(file_get_contents("php://input"), true);

if ($method === 'GET') {
    if (isset($_GET['id'])) {$id = intval($_GET['id']);$sql = "SELECT 
                    p.id,
                    p.kode_penghuni,
                    p.nama,
                    p.no_hp,
                    p.kamar_id,
                    km.kode_kamar,
                    km.tipe_kamar,
                    km.status AS status_kamar
                FROM penghuni p
                LEFT JOIN kamar km ON p.kamar_id = km.id
                WHERE p.id = $id";
        $result = mysqli_query($conn,$sql);
        $data = mysqli_fetch_assoc($result);

        ob_end_clean();
        if ($data) {
            http_response_code(200);
            echo json_encode(["status" => true, "message" => "Detail ditemukan", "data" => $data]);
        } else {
            http_response_code(404);
            echo json_encode(["status" => false, "message" => "Data penghuni tidak ditemukan"]);
        }
    } else {
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';$sql = "SELECT 
                    p.id,
                    p.kode_penghuni,
                    p.nama,
                    p.no_hp,
                    p.kamar_id,
                    km.kode_kamar,
                    km.tipe_kamar,
                    km.status AS status_kamar
                FROM penghuni p
                LEFT JOIN kamar km ON p.kamar_id = km.id";
        if (!empty($search)) {$sql .= " WHERE p.nama LIKE '%$search%' OR p.kode_penghuni LIKE '%$search\%' OR km.kode_kamar LIKE '\%$search%'";
        }
        $sql .= " ORDER BY p.id DESC";
        $result = mysqli_query($conn, $sql);$list = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $list[] =$row;
        }
        ob_end_clean();
        if (!empty($search) and count($list) === 0) {
            http_response_code(404);
            echo json_encode([
                "status" => false,
                "message" => "Data penghuni '$search' tidak ditemukan",
                "data" => [
                    "total_data" => 0,
                    "data_penghuni" => []
                ]
            ]);
        } else {
            http_response_code(200);
            echo json_encode([
                "status" => true,
                "message" => "Data berhasil diambil",
                "data" => [
                    "total_data" => count($list),
                    "data_penghuni" => $list
                ]
            ]);
        }
    }

} elseif ($method === 'POST') {$kode  = mysqli_real_escape_string($conn,$input['kode_penghuni'] ?? '');
    $nama  = mysqli_real_escape_string($conn, $input['nama'] ?? '');$no_hp = mysqli_real_escape_string($conn,$input['no_hp'] ?? '');

    if (empty($kode) or empty($nama) or empty($no_hp)) {
        ob_end_clean();
        http_response_code(400);
        echo json_encode(["status" => false, "message" => "Kode, nama, dan no HP wajib diisi"]);
        exit;
    }

    // Cek duplikat kode_penghuni -> Kembalikan 409 Conflict
    $cek_duplikat = mysqli_query($conn, "SELECT id FROM penghuni WHERE kode_penghuni = '$kode'");
    if ($cek_duplikat && mysqli_num_rows($cek_duplikat) > 0) {
        ob_end_clean();
        http_response_code(409);
        echo json_encode([
            "status" => false,
            "message" => "Kode penghuni '$kode' sudah terdaftar (Conflict)"
        ]);
        exit;
    }

    $kamar_sql = "NULL";
    if (!empty($input['kamar_id'])) {
        $kid = intval($input['kamar_id']);
        $cek = mysqli_query($conn, "SELECT id FROM kamar WHERE id = $kid");
        if ($cek && mysqli_num_rows($cek) > 0) {
            $kamar_sql =$kid;
        }
    }

    try {
        $sql = "INSERT INTO penghuni (kode_penghuni, nama, no_hp, kamar_id) 
                VALUES ('$kode', '$nama', '$no_hp',$kamar_sql)";
        $ok = mysqli_query($conn,$sql);
        ob_end_clean();
        if ($ok) {
            http_response_code(201);
            echo json_encode(["status" => true, "message" => "Data penghuni berhasil ditambahkan"]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => false, "message" => mysqli_error($conn)]);
        }
    } catch (Throwable $e) {
        ob_end_clean();
        http_response_code(500);
        echo json_encode(["status" => false, "message" => $e->getMessage()]);
    }

} elseif ($method === 'PUT') {$id    = intval($input['id'] ?? 0);$kode  = mysqli_real_escape_string($conn,$input['kode_penghuni'] ?? '');
    $nama  = mysqli_real_escape_string($conn, $input['nama'] ?? '');$no_hp = mysqli_real_escape_string($conn,$input['no_hp'] ?? '');

    $kamar_sql = "NULL";
    if (!empty($input['kamar_id'])) {
        $kid = intval($input['kamar_id']);
        $cek = mysqli_query($conn, "SELECT id FROM kamar WHERE id = $kid");
        if ($cek && mysqli_num_rows($cek) > 0) {
            $kamar_sql =$kid;
        }
    }

    try {
        $sql = "UPDATE penghuni SET 
                kode_penghuni='$kode', nama='$nama', no_hp='$no_hp', kamar_id=$kamar_sql 
                WHERE id=$id";
        $ok = mysqli_query($conn,$sql);
        ob_end_clean();
        if ($ok) {
            http_response_code(200);
            echo json_encode(["status" => true, "message" => "Data berhasil diperbarui"]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => false, "message" => mysqli_error($conn)]);
        }
    } catch (Throwable $e) {
        ob_end_clean();
        http_response_code(500);
        echo json_encode(["status" => false, "message" => $e->getMessage()]);
    }

} elseif ($method === 'DELETE') {$id = intval($_GET['id'] ?? ($input['id'] ?? 0));
    try {
        $sql = "DELETE FROM penghuni WHERE id=$id";
        $ok = mysqli_query($conn,$sql);
        ob_end_clean();
        if ($ok) {
            http_response_code(200);
            echo json_encode(["status" => true, "message" => "Data berhasil dihapus"]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => false, "message" => mysqli_error($conn)]);
        }
    } catch (Throwable $e) {
        ob_end_clean();
        http_response_code(500);
        echo json_encode(["status" => false, "message" => $e->getMessage()]);
    }

} else {
    ob_end_clean();
    http_response_code(405);
    echo json_encode(["status" => false, "message" => "Method tidak diizinkan"]);
}
?>