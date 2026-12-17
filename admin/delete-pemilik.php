<?php
$id = $_GET['id'];
if(!empty($id)){
    $ada = $db->countWhere("lahan",['id_pemilik'=>$id]);
    if($ada>0){
        echo "<script>alert('Pemilik tidak bisa dihapus karena masih memiliki data lahan.');</script>";
    }else{
        $db->del("pemilik_lahan",['id_pemilik'=>$id]);
    }
    echo "<script>window.location.assign('./?page=pemilik');</script>";
}
?>
