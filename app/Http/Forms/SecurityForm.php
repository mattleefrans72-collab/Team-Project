<?php
namespace App\Http\Forms;
use App\Core\ValidationExeption;
class SecurityForm {
  protected array$errors = [];
  public function __construct(public array $attribute) { 
    if($attribute["password"] !== $attribute['password2']) { 
      $this->errors["new_password"][] = "Passwords does not match"; 
      } 
    } 
  public static function validate($attribute) {
    $instance = new SecurityForm($attribute); 
    return $instance->failed() ? $instance->throw() : $instance; 
    } 
  public function throw() { 
    ValidationExeption::throw($this->errors(), $this->attribute, "#security"); 
    } 
    public function failed() { 
      return count($this->errors); 
    } 
    public function errors() { 
      return $this->errors; 
      }
    public function error($field, $message) { 
      $this->errors[$field][] = $message; 
      return $this; 
    }
}