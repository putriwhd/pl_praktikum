<?php
class DateHelper {
    // 1. format($date, $format)
    public static function format($date, $format = 'd M Y') {
        $timestamp = is_numeric($date) ? $date : strtotime($date);
        
        // Format Indonesia
        $months = [
            'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
            'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Agu',
            'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'
        ];
        
        $formatted = date($format, $timestamp);
        return str_replace(array_keys($months), array_values($months), $formatted);
    }

    // 2. age($birthdate)
    public static function age($birthdate) {
        $birthDate = new DateTime($birthdate);
        $today = new DateTime();
        return $today->diff($birthDate)->y;
    }

    // 3. diff($date1, $date2)
    public static function diff($date1, $date2 = null) {
        $date1 = new DateTime($date1);
        $date2 = $date2 ? new DateTime($date2) : new DateTime();
        $interval = $date1->diff($date2);
        
        if ($interval->y > 0) return $interval->y . ' tahun yang lalu';
        if ($interval->m > 0) return $interval->m . ' bulan yang lalu';
        if ($interval->d > 0) return $interval->d . ' hari yang lalu';
        if ($interval->h > 0) return $interval->h . ' jam yang lalu';
        return $interval->i . ' menit yang lalu';
    }

    // 4. isWeekend($date)
    public static function isWeekend($date) {
        $dayOfWeek = date('N', strtotime($date));
        return $dayOfWeek >= 6; // 6=Sabtu, 7=Minggu
    }

    // 5. toMysql($date)
    public static function toMysql($date) {
        return date('Y-m-d H:i:s', strtotime($date));
    }
}
?>