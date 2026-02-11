<?php

class Str
{
    public static function upper($string)
    {
        return mb_strtoupper($string);
    }
    public static function lower($string)
    {
        return mb_strtolower($string);
    }
    public static function length($string)
    {
        return mb_strlen($string);
    }
}

// $str = new Str;
// echo $str->upper("donnie wa ronde");
echo Str::upper("celestin rushigira");