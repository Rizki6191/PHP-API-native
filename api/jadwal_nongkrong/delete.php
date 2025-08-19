<?php
header("Content-Type: application/json; charset=UTF-8");
include("helper.php");

if($_SERVER["REQUEST_METHOD"] == 'DELETE'){
    include("../../connect.php");

    if(isset($_GET['id'])){
        if($_GET['id'] != ""){
            $id = $_GET['id'];
            $search_id = $connect->query("SELECT * FROM data WHERE id='$id'");
            $data_value = $search_id->fetch_assoc();
            if($data_value != ""){
                $delete = $connect->query("DELETE FROM data WHERE id='$id'");
                $array_api = json_response(200, "Data berhasil dihapus", $data_value);
            }
            else{
                $array_api = json_response(404, "Data tidak ditemukan");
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
    $array_api = json_response(405, "metode tidak diizinkan");
}

echo json_encode($array_api);
?>