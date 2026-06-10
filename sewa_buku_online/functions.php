<?php

$conn = mysqli_connect("localhost","root","","sewa_buku_online");

function query($query){
    global $conn;
    $result = mysqli_query($conn,$query);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    return $rows;
}

function upload(){
    $namaFile = $_FILES['cover_buku']['name'];
    $tmpName = $_FILES['cover_buku']['tmp_name'];
    $error = $_FILES['cover_buku']['error'];
    
    if($error === 4){
        return 'default.png';
    }
    
    $ekstensiValid = ['jpg','jpeg','png'];
    $ekstensiFile = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($ekstensiFile));
    
    if(!in_array($ekstensiFile, $ekstensiValid)){
        return 'default.png';
    }
    
    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiFile;
    
    move_uploaded_file($tmpName, '../img/'.$namaFileBaru);
    return $namaFileBaru;
}

function tambah($data){ 
    global $conn; 
    $no_buku = htmlspecialchars($data['no_buku']); 
    $judul_buku = htmlspecialchars($data['judul_buku']); 
    $pengarang = htmlspecialchars($data['pengarang']); 
    $tahun_terbit = htmlspecialchars($data['tahun_terbit']); 
    $cover_buku = upload(); 
    $query = "INSERT INTO buku (no_buku, judul_buku, pengarang, tahun_terbit, cover_buku) VALUES ('$no_buku','$judul_buku','$pengarang','$tahun_terbit','$cover_buku')"; 
    mysqli_query($conn,$query); 
    return mysqli_affected_rows($conn); 
}

function hapus($id){
    global $conn;
    mysqli_query($conn,"DELETE FROM buku WHERE id = $id");
    return mysqli_affected_rows($conn);
}

function edit($data){
    global $conn;
    $id = $data['id'];
    $no_buku = htmlspecialchars($data['no_buku']);
    $judul_buku = htmlspecialchars($data['judul_buku']);
    $pengarang = htmlspecialchars($data['pengarang']);
    $tahun_terbit = htmlspecialchars($data['tahun_terbit']);
    $cover_bukuLama = $data['cover_bukuLama'];
    
    if($_FILES['cover_buku']['error'] === 4){
        $cover_buku = $cover_bukuLama;
    } else {
        $cover_buku = upload();
    }
    
    $query = "UPDATE buku SET no_buku = '$no_buku', judul_buku = '$judul_buku', pengarang = '$pengarang', tahun_terbit = '$tahun_terbit', cover_buku = '$cover_buku' WHERE id = $id";
    
    mysqli_query($conn,$query);
    return mysqli_affected_rows($conn);
}
?>