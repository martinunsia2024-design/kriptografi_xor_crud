<?php

function xorEncrypt($text, $key) {
    $result = '';
    $keyLength = strlen($key);

    for ($i = 0; $i < strlen($text); $i++) {
        $char = $text[$i];
        $keyChar = $key[$i % $keyLength];
        $result .= chr(ord($char) ^ ord($keyChar));
    }

    return $result;
}

function xorEncryptToBase64($text, $key) {
    return base64_encode(xorEncrypt($text, $key));
}

function xorDecryptFromBase64($cipherBase64, $key) {
    $bin = base64_decode($cipherBase64);
    return xorEncrypt($bin, $key);
}

?>
