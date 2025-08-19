<?php
header("Content-Type: application/json; charset=UTF-8");

include("helper.php");

if ($_SERVER['REQUEST_METHOD'] == 'PUT'){
    include("../../connect.php");

    $form_data = json_decode(file_get_contents("php://input"));

    if (isset($_GET['id'])) {
        if ($_GET['id'] != "") {
            $id = $_GET['id'];
            $search_id = $connect->query("SELECT * FROM data Where id=$id");
            $data_value = $search_id->fetch_assoc();

            if ($data_value != ""){
                $tentang = $form_data->tentang;
                $waktu = $form_data->waktu;
                $tempat = $form_data->tempat;
                $barang_bawaan = $form_data->barang_bawaan;

                $update = $connect->query("UPDATE data SET tentang='$tentang', waktu='$waktu', tempat='$tempat', barang_bawaan='$barang_bawaan' WHERE id = $id");
                $array_api = json_response(200, "Berhasil mengupdate data user");
            }
            else{
                $array_api = json_response(404, "gagal mengupdate data user");
            }

        }
         else{
            $array_api = json_response(400, "permintaan jelek");
    }
    }
    
    else{
        $array_api = json_response(400, "permintaan jelek");
    }
}

else{
    $array_api = json_response(405, "Metode tidak diizinkan");
}

echo json_encode($array_api);


?>