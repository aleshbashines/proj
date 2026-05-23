<?php

function encryptData($data) {
    $key = "12345678901234567890123456789012";
    $iv = "1234567890123456";

    return openssl_encrypt($data, 'AES-256-CBC', $key, 0, $iv);
}

function decryptData($data) {
    $key = "12345678901234567890123456789012";
    $iv = "1234567890123456";

    return openssl_decrypt($data, 'AES-256-CBC', $key, 0, $iv);
}

?>