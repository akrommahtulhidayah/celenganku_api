<?php
require_once 'koneksi.php';

$method = $_SERVER['REQUEST_METHOD'];
$path_info = isset($_SERVER['PATH_INFO']) ? explode('/', trim($_SERVER['PATH_INFO'], '/')) : [];

// Menentukan ID jika ada di URL (contoh: celengan.php/12)
$id = (isset($path_info[0]) && is_numeric($path_info[0])) ? intval($path_info[0]) : null;
// Menentukan sub-aksi khusus (contoh: celengan.php/12/tambah)
$action = isset($path_info[1]) ? $path_info[1] : null;

// Simulasi user_id dari auth (sementara di-hardcode dulu menjadi 1)
$user_id = 1;

switch ($method) {
    case 'GET':
        // READ: Ambil semua celengan milik user tertentu
        $sql = "SELECT * FROM celengan WHERE user_id = $user_id ORDER BY created_at DESC";
        $result = $kon->query($sql);
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
        echo json_encode(["status" => true, "data" => $data]);
        break;

    case 'POST':
        $input = json_decode(file_get_contents('php://input'), true);

        if ($id && $action === 'tambah') {
            // UPDATE SALDO: Tambah nominal ke saldo terkumpul (POST /api/celengan/{id}/tambah)
            $nominal = isset($input['nominal']) ? intval($input['nominal']) : 0;
            if ($nominal <= 0) {
                echo json_encode(["status" => false, "message" => "Nominal harus lebih dari 0"]);
                break;
            }
            $sql = "UPDATE celengan SET terkumpul = terkumpul + $nominal WHERE id = $id AND user_id = $user_id";
            if ($kon->query($sql)) {
                echo json_encode(["status" => true, "message" => "Saldo celengan berhasil ditambahkan"]);
            } else {
                echo json_encode(["status" => false, "message" => "Gagal menambahkan saldo"]);
            }
        } else {
            // CREATE: Tambah celengan baru (POST /api/celengan)
            $nama = $input['nama'] ?? '';
            $target = $input['target'] ?? 0;

            if (empty($nama) || $target <= 0) {
                echo json_encode(["status" => false, "message" => "Data tidak lengkap atau tidak valid"]);
                break;
            }

            $sql = "INSERT INTO celengan (nama, target, terkumpul, user_id) VALUES ('$nama', $target, 0, $user_id)";
            if ($kon->query($sql)) {
                echo json_encode(["status" => true, "message" => "Celengan baru berhasil dibuat"]);
            } else {
                echo json_encode(["status" => false, "message" => "Gagal membuat celengan"]);
            }
        }
        break;

    case 'PUT':
        // UPDATE: Edit nama atau target celengan (PUT /api/celengan/{id})
        if (!$id) {
            echo json_encode(["status" => false, "message" => "ID tidak ditemukan"]);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        $nama = $input['nama'] ?? '';
        $target = $input['target'] ?? 0;

        if (empty($nama) || $target <= 0) {
            echo json_encode(["status" => false, "message" => "Data pembaruan tidak valid"]);
            break;
        }

        $sql = "UPDATE celengan SET nama = '$nama', target = $target WHERE id = $id AND user_id = $user_id";
        if ($kon->query($sql)) {
            echo json_encode(["status" => true, "message" => "Data celengan berhasil diperbarui"]);
        } else {
            echo json_encode(["status" => false, "message" => "Gagal memperbarui data"]);
        }
        break;

    case 'DELETE':
        // DELETE: Hapus celengan (DELETE /api/celengan/{id})
        if (!$id) {
            echo json_encode(["status" => false, "message" => "ID tidak ditemukan"]);
            break;
        }
        $sql = "DELETE FROM celengan WHERE id = $id AND user_id = $user_id";
        if ($kon->query($sql)) {
            echo json_encode(["status" => true, "message" => "Celengan berhasil dihapus"]);
        } else {
            echo json_encode(["status" => false, "message" => "Gagal menghapus celengan"]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Metode tidak diizinkan"]);
        break;
}
?>