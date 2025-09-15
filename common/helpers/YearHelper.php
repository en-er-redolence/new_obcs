<?php
namespace common\helpers;

class YearHelper
{
    public static function getYearOptions()
    {
        $currentYear = date('Y');
        return [
            $currentYear - 1 => $currentYear - 1,
            $currentYear     => $currentYear,
            $currentYear + 1 => $currentYear + 1,
        ];
    }
}