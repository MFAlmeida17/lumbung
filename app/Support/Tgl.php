<?php
namespace App\Support;
use Carbon\Carbon;
use IntlDateFormatter;
/** Tanggal Masehi dan Hijriyah (Umm al-Qura) lewat ext-intl. */
class Tgl {
    public static function g($d, bool $long = false): string { return self::f($d, 'id_ID', $long ? 'EEEE, d MMMM y' : 'd MMM y'); }
    public static function h($d): string { return self::f($d, 'id_ID@calendar=islamic-umalqura', 'd MMMM y') . ' H'; }
    private static function f($d, string $loc, string $pattern): string {
        $ts = Carbon::parse($d)->setTime(12, 0)->getTimestamp();
        return (new IntlDateFormatter($loc, IntlDateFormatter::NONE, IntlDateFormatter::NONE, config('app.timezone'), null, $pattern))->format($ts);
    }
}
