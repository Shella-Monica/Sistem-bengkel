<?php

function encryptString($string)
{
    $output = false;

    $secret_key     = '1111111111111111';
    $secret_iv      = '4256378494765413';
    $encrypt_method = 'aes-256-cbc';

    // hash
    $key    = hash("sha256", $secret_key);

    // iv – encrypt method AES-256-CBC expects 16 bytes – else you will get a warning
    $iv     = substr(hash("sha256", $secret_iv), 0, 16);

    //do the encryption given text/string/number
    $result = openssl_encrypt($string, $encrypt_method, $key, 0, $iv);
    $output = base64_encode($result);
    return $output;
}

function decryptString($string)
{

    $output = false;
    $secret_key     = '1111111111111111';
    $secret_iv      = '4256378494765413';
    $encrypt_method = 'aes-256-cbc';

    // hash
    $key    = hash("sha256", $secret_key);

    // iv – encrypt method AES-256-CBC expects 16 bytes – else you will get a warning
    $iv = substr(hash("sha256", $secret_iv), 0, 16);

    //do the decryption given text/string/number

    $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, 0, $iv);
    return $output;
}

function getuniqueChar()
{
    $uniqueChar = array("x", "V", "a", "F", "t", "p", "7", "-", "d", "R");
    return $uniqueChar;
}
function encryptInt($text)
{
    $text = $text * 227832;
    $rand = getuniqueChar();
    $out = "";
    $text .= ""; //$text.$dd[1];
    for ($i = 0; $i < strlen($text); $i++) {
        # code...
        $idx = $text[$i];
        $out .= $rand[$idx];
    }
    return $out;
}

function decryptInt($text)
{
    $rand = getuniqueChar();
    $out = "";
    for ($i = 0; $i < strlen($text); $i++) {
        # code...
        $idx = $text[$i];
        $tmp = "-1";
        for ($j = 0; $j < count($rand); $j++) {
            # code...
            if ($idx == $rand[$j]) {
                $tmp = $j;
            }
        }
        $out .= $tmp;
        if ($tmp == "-1") {
            $out = "0";
            // JsAlertRedirect("", "Data tidak ditemukan");
            break;
        }
    }
    if ($out <> "0") {
        $end = strlen($out) - 2;
        $out = $out / 227832;
        $tmp1 = intval($out);
        if ($out <> $tmp1) {
            $out = 0;
        }
    }
    return $out;
}

function aes()
{
}

function cbc()
{
}
