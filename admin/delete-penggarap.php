<?php
$id = $_GET['id'];
if(!empty($id)){
    $ada = $db->countWhere("pengajuan_sewa",['id_user'=>$id]);
    if($ada>0){
        echo "<script>alert('Penggarap tidak bisa dihapus karena sudah memiliki data pengajuan sewa.');</script>";
    }else{
        $db->del("users",['id_user'=>$id,'role'=>'penggarap']);
    }
    echo "<script>window.location.assign('./?page=penggarap');</script>";
}
?>
