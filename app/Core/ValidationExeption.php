<?php

namespace App\Core;

class ValidationExeption extends \Exception{
  public readonly array $errors;    //readonly changes once
  public readonly array $old;

  public readonly string $section; //section to redirect to

  //throw if errors is made and store old inputs
  public static function throw($errors, $old, $section = "") {
    $instance = new ValidationExeption();

    $instance->errors = $errors;
    $instance->old = $old;
    $instance->section = $section; //for setting pages
    
    throw $instance;
  }

}

?>