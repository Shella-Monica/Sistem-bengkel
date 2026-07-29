<?php


function dateFormatter($date)
{
    $date = date('Y-m-d', strtotime($date));
    if (app()->getLocale() == 'en') {
        return date('d F Y', strtotime($date));
    }

    $month = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $date);
    return $pecahkan[2] . ' ' . $month[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}

function dateTimeFormatter($date)
{
    $tanggal = date('Y-m-d', strtotime($date));
    $jam = date('H:i:', strtotime($date));
    if (app()->getLocale() == 'en') {
        return date('d F Y', strtotime($date));
    }

    $month = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    return $pecahkan[2] . ' ' . $month[(int)$pecahkan[1]] . ' ' . $pecahkan[0] . ', ' . $jam;
}

function monthFormatter($val)
{
    if (app()->getLocale() == 'en') {
        $dateObj = DateTime::createFromFormat('!m', $val);
        return $dateObj->format('F');
    }

    $month = array(
        1 =>   'Januari',
        'Februari',
        'Maret',
        'April',
        'Mei',
        'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
    );
    return $month[(int)$val];
}

function dayFormatter($date)
{
    $dayEnglish = array(
        1 => 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'
    );
    $dayIndonesia = array(
        1 => 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'
    );
    if (app()->getLocale() == 'id') {
        return $dayIndonesia[(int)$date];
    } else {
        return $dayEnglish[(int)$date];
    }
}

function getLastDayOfMonth($year, $month)
{
    $dateString = $year . '-' . $month . '-01';
    $timestamp = strtotime($dateString);
    $lastDayOfMonth = date('t', $timestamp);
    return $lastDayOfMonth;
}


function getLastDateOfMonth($year, $month)
{
    return date('t', mktime(0, 0, 0, $month, 1, $year));
}

function getRole($val)
{
    $roles = [
        '1' => 'Root',
    ];

    return $roles[$val] ?? '';
}

function generatePassword($length = 8)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyz';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function idrFormat($number, $format = false, )
{
    $result = number_format($number, 0, ',', '.');
    if ($format == true) {
        $prefix = $number < 0 ? 'Rp. -' : 'Rp. ';
        $result = $prefix . ltrim($result, '-');
    }
    return $result;
}

function get_token($panjang)
{
    $token = array(
        range(1, 9),
        range('a', 'z'),
        range('A', 'Z')
    );

    $karakter = array();
    foreach ($token as $key => $val) {
        foreach ($val as $k => $v) {
            $karakter[] = $v;
        }
    }

    $token = null;
    for ($i = 1; $i <= $panjang; $i++) {
        // mengambil array secara acak
        $token .= $karakter[rand($i, count($karakter) - 1)];
    }
    return $token;
}

function firstYear()
{
    return 2024;
}
