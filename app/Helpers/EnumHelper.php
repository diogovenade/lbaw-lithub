<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

//Helper to ger possible values that dont justify a Modal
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

    public static function getOrderStatus()
    {
        $statusValues = DB::select("SELECT unnest(enum_range(NULL::status))");
        $statusValues = collect($statusValues)->pluck('unnest')->toArray();
        return $statusValues;
    }


}
