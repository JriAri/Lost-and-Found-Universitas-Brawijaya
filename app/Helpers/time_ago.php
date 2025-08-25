<?php
// app/Helpers/time_helper.php (create if not exists)
if (!function_exists('time_ago')) {
    function time_ago($datetime)
    {
        $timestamp = strtotime($datetime);
        $strTime = array(
            'second' => 'detik',
            'minute' => 'menit',
            'hour' => 'jam',
            'day' => 'hari',
            'month' => 'bulan',
            'year' => 'tahun'
        );
        
        $time_ago = time() - $timestamp;
        
        if ($time_ago < 60) {
            return 'baru saja';
        }
        
        for ($i = 0; $time_ago >= 60; $i++) {
            switch ($i) {
                case 0:
                    $time_ago /= 60;
                    break;
                case 1:
                    $time_ago /= 60;
                    break;
                case 2:
                    $time_ago /= 24;
                    break;
                case 3:
                    $time_ago /= 30;
                    break;
                case 4:
                    $time_ago /= 12;
                    break;
            }
        }
        
        $time_ago = round($time_ago);
        $time_type = array_keys($strTime)[$i];
        
        return $time_ago . ' ' . $strTime[$time_type] . ' yang lalu';
    }
}