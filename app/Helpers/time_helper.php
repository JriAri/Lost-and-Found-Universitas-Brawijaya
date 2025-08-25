<?php

if (!function_exists('time_elapsed_string')) {
    function time_elapsed_string($datetime, $full = false) {
        $now = new DateTime;
        $ago = new DateTime($datetime);
        $diff = $now->diff($ago);

        $weeks = floor($diff->d / 7);
        $diff->d -= $weeks * 7;

        $string = array(
            'y' => 'tahun',
            'm' => 'bulan',
            'w' => 'minggu',
            'd' => 'hari',
            'h' => 'jam',
            'i' => 'menit',
            's' => 'detik',
        );

        $result = [];

        foreach ($string as $k => $v) {
            if ($k == 'w' && $weeks > 0) {
                $result[$k] = $weeks . ' ' . $v;
            } elseif ($k != 'w' && $diff->$k) {
                $result[$k] = $diff->$k . ' ' . $v;
            }
        }

        if (!$full) $result = array_slice($result, 0, 1);
        return $result ? implode(', ', $result) . ' yang lalu' : 'Baru saja';
    }
}