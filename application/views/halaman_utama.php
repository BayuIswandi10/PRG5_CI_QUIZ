<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    ?><!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset ="UTF-8">
        <me name= "viewport" content="widht-device-widht, initial-scale=1.0">
            <title>Halaman Utama</title>
    </head>        
    <body>
        <h2>INPUT BIODATA</h2>
        <pre>
            <?php echo validation_errors() ?>
            <?php echo form_open('Hallo/kirim_data')?>
            <label for="">Nama</label>  
            <input type="text" name="txtnama" placeholder="Silahkan Input nama Anda">
            <br>
            <label for="">Alamat</label>
            <textarea name="txtalamat"></textarea>
            <br>
            <label for="">No.HP</label>
            <input type="text" name="txtnohp" placeholder="Silahkan Input nomor handphone anda">
            <br>
            <button type="submit">Kirim</button>    <button type="reset">Batal</button>
            <?php echo form_close() ?>
        </pre>

    </body>
</html>