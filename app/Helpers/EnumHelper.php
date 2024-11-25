<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;


class EnumHelper
{
    public static function getBinding()
    {
        $BindingValues = DB::select("SELECT unnest(enum_range(NULL::binding))");
        $BindingValues = collect($BindingValues)->pluck('unnest')->toArray();
        return $BindingValues;
    }

    public static function getLanguge()
    {
        $LanguagesValues = DB::select("SELECT unnest(enum_range(NULL::language))");
        $LanguagesValues = collect($LanguagesValues)->pluck('unnest')->toArray();
        return $LanguagesValues;
    }
}
