<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, DELETE, PUT");
include("helper.php");

if($_SERVER["REQUEST_METHOD"] == 'POST'){
    include("../../connect.php");

    $form_data = json_decode(file_get_contents("php://input"));

    if ($form_data != null){
        if ($form_data->tentang != "" && $form_data->waktu != "" && $form_data->tempat != "" && $form_data->barang_bawaan != "") {
            $tentang = $form_data->tentang;
            $waktu = $form_data->waktu;
            $tempat = $form_data->tempat;
            $barang_bawaan = $form_data->barang_bawaan;

            $insert_data = $connect->query("INSERT INTO data(tentang, waktu, tempat, barang_bawaan) VALUES ('$tentang', '$waktu', '$tempat', '$barang_bawaan')");
            $array_api = json_response(201, "berhasil menambah data");
            }
            else{
                $array_api = json_response(400, "tidak ditemukan");
            }
        }
        else{
            $array_api = json_response(400, "tidak ditemukan");
        }
}
    
else{
    $array_api = json_response(405, "metode tidak diizinkan");
}
    
    
echo json_encode($array_api);





?>