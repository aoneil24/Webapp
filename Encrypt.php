<?php
include('./secrets.php');
class Encrypt{

    //SCHEME? NO: blowfish, DES, 3DES
    //AES256-GCM, MODE (Galois Counter Mode)
    private const CIPHER = 'aes-256-gcm';
    private const KEY = Secrets::ENC_KEY;

    function encrypt(string $plaintext){
        // DONT ROLL YOUR OWN

        //Leverage php

        $iv_len = openssl_cipher_iv_length(Encrypt::CIPHER);
        $iv = openssl_random_pseudo_bytes($iv_len);

        $tag = null;//USED FOR INTEGRITY
        $ct = openssl_encrypt($plaintext, Ecrypt::CIPHER, Encrypt::KEY, $options=0,$iv,$tag);

        return $iv . $tag . $ct;
    }

    function decrypt(string $input){
        $iv = substr($input, 0, 12);
        $tag = substr($input, 12, 16);
        $ct = substr($input, 28);

        openssl_decrypt($ct, Encrpt::CIPHER, Secrets::KEY, $options=0, $iv, $tag);
    }

}