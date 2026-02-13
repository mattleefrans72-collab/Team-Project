<?php 
namespace App\Core;
class Validator {
  //check string length
  public static function string ($value, $min = 1, $max = 100) {
    $string = trim($value);
    return strlen($string) >= $min && strlen($string) <= $max;
  } 

  // check for right email
  public static function email($value){
    return filter_var($value, FILTER_VALIDATE_EMAIL) !== false
      && str_ends_with($value, '@make-it-all.co.uk');
  }
  public static function positive($value) {
    return $value >= 1;
  }

  // password
  public static function newPassword($password) {
    $strength = 0;
    if (strlen($password) >= 8) $strength++;                              // Length
    if (preg_match('/[a-z]/', $password)) $strength++;          // Lowercase
    if (preg_match('/[A-Z]/', $password)) $strength++;          // Uppercase
    if (preg_match('/[0-9]/', $password)) $strength++;          // Number
    if (preg_match('/[^A-Za-z0-9]/', $password)) $strength++;   // Special char
    return $strength >= 5; 
 }
   public static function newPasswordRequiredStrenth($password) {
    $strength = [];
    if (strlen($password) >= 8) $strength[] = "Length";                              // Length
    if (preg_match('/[a-z]/', $password)) $strength[] = "Lowercase";          // Lowercase
    if (preg_match('/[A-Z]/', $password)) $strength[] = "Uppercase";          // Uppercase
    if (preg_match('/[0-9]/', $password)) $strength[] = "Number";          // Number
    if (preg_match('/[^A-Za-z0-9]/', $password)) $strength[] = "Special char";   // Special char
    return $strength; 
 }
}
?>