<?php 

class Sorting {
   
    public static function Sort_By_Price_Dec(&$array){
        usort($array, "self::Compare_Price_Dec");
    }
   
    public static function Compare_Price_Dec($array1, $array2){
        if($array1["Price"] == $array2["Price"]){
            return 0;// They have the same order
        }
        return ($array1["Price"] < $array2["Price"])? 1 : -1;
    }
   
    public static function Sort_By_Price_Inc(&$array){
        usort($array, "self::Compare_Price_Inc");
    }
    //Spaceship Operator <=>
    //Returns -1 if $array1["Price"] < $array2["Price"]
    //Returns  0 if $array1["Price"] == $array2["Price"]
    //Returns  1 if $array1["Price"] > $array2["Price"]
   
    public static function Compare_Price_Inc($array1, $array2){
        return $array1["Price"] <=> $array2["Price"];
    }
   
    public static function Sort_Builder_Nbr_Dec($key){
        return function($array1, $array2) use($key){
            return $array2[$key] - $array1[$key];
        };
    }
   
    public static function Sort_Builder_Nbr_Inc($key){
        return function($array1, $array2) use($key){
            return $array1[$key] <=> $array2[$key];
        };
    }
   
    public static function Sort_Builder_Str_Inc($key){
        return function($array1, $array2) use($key){
            return strcmp($array1[$key], $array2[$key]);
        };
    }
}
?>