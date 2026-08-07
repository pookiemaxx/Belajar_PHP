<?php

if( isset($_POST['submit']) ){
    print_r($_FILES);

    $nama   = $_FILES ['gambar']['name'];
    $error  = $_FILES['gambar']['error'];
    $size   = $_FILES['gambar']['size'];
    $asal   = $_FILES['gambar']['tmp_name'];
    $format = $_FILES['gambar']['type'];

    if( $error == 0 ){
        if($size <1000000) {

            if($format == 'image/jpeg' || ){

            }
        
        }else{
            echo 'gambarnya kegedean';
        }

    }else{
        echo 'ada error';
    }
}