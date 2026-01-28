<?php

namespace App\Core;

class ValidationExeption extends \Exception{
  public readonly array $errors;    //readonly changes once
  public readonly array $old;

  //throw if errors is made and store old inputs
  public static function throw($errors, $old) {
    $instance = new ValidationExeption();

    $instance->errors = $errors;
    $instance->old = $old;
    
    throw $instance;
  }

}

?>