<?php
require_once 'config.php';


class DataValidation {

   
    
    
    
    private function isLong($name,$max){

        if (strlen($name) > $max) {
            return true;
        }
        return false;
    }
    private function isSyntext($name){
        
        if(preg_match('/[^a-zA-Z]/',$name) === 1){
            return true;
        }

        return false;
    }
    private function isNumber($name){
        
        if(preg_match('/[0-9]/',$name) === 1){
            return true;
        }

        return false;
    }
    private function convertToLowerCase(&$email)
    {
        $email = strtolower($email);
        //developers need to debug this
    }
    private function IsEmailEnding($email)
    {

        if (filter_var($email,FILTER_VALIDATE_EMAIL)) {
            return true;
        }
        return false;
        
    }
    private function checkIfEmailExist($email)
    {
        $db = new database();

        $users = $db->getTable("users");

        for ($i=0; $i < count($users); $i++) { 
            if ($users[$i]['email'] == $email) {
                return true;
            }
        }

        return false;

    }
  
    private function hasASign($value,$sign){
        
        for ($i=0; $i < strlen($value) ; $i++) { 
            for ($k=0; $k < strlen($sign); $k++) { 

                if ($value[$i] == $sign[$k]) {
                    return true;
                }
            }
        }
        return false;
    }
    //so we can find out if the password has at least one sign 

    private function setLimits(&$value,$min,$max)
    {   
        return (strlen($value) < $max && strlen($value) > $min);
        
    }
    private function hasCapitalLetters($value)
    {
            if (preg_match('/[A-Z]/',$value)) {
                return true;
            }

        return false;
    }
    private function hasSmallLetters($value)
    {
            if (preg_match('/[a-z]/',$value)) {
                return true;
            }

        return false;
    }
   




    public function name($name)
    {
        $Oname[0] = false;
        $Oname[1] = "empty"; 
        $Oname[2] = $name;

        if (empty($name)) {
            $Oname[1] = "empty";
            return $Oname;
        }
        if ($this->isLong($name,15)) {
            $Oname[1] = "long";
            return $Oname;
        }
        if ($this->isSyntext($name)) { 
            $Oname[1] = "syntext";
            return $Oname;
        }
        if ($this->isNumber($name)) {
            $Oname[1] = "number";
            return $Oname;
        }
        

        $Oname[0] = true ; 
        return $Oname;

    }
    public function email($email){

       $this->convertToLowerCase($email);
       //so I can minimize the times of checking in the database

       $arrEmail[0] = false ;
       $arrEmail[1] = "Empty";
       $arrEmail[2] = $email;


        if (empty($email)) {
            return $arrEmail;            
        }
        if (!($this->hasASign($email,"@"))) {
            $arrEmail[1] = "Email";
            return $arrEmail;
        }
        if ($this->checkIfEmailExist($email)){
            $arrEmail[1] = "exist";
            return $arrEmail;

        }
        if (!($this->IsEmailEnding($email))) {
            $arrEmail[1] = "domain";
            return $arrEmail;

        }
        if ($this->isLong($email,25)) {
            $arrEmail[1] = "long";
            return $arrEmail;            
        }
       
        
        



        $arrEmail[0] = true;

        return $arrEmail;

    }

    

    public function password($password) {
        
        $passArray[0] = false;
        $passArray[1] = "Empty";
        $passArray[2] = "";


        if (Empty($password)) {
            $passArray[1] = "empty";
            return $passArray;
        }
        if (!($this->setLimits($password,8,16))) {
            $passArray[1] = "limits";
            return $passArray;
        }


        if (!($this->hasASign($password,PASSWORD_FORMAT_LOCALY))) {
            $passArray[1] = "sign";
            return $passArray;

        }
        if (!($this->isNumber($password))) {
            $passArray[1] = "number";
            return $passArray;

        }
        if (!($this->hasCapitalLetters($password))) {
            $passArray[1] = "Capital_let";
            return $passArray;
        }
        if (!($this->hasSmallLetters($password))) {
            $passArray[1] = "Small_let";
            return $passArray;
        }
        
        $hashedpassword = password_hash($password,PASSWORD_ARGON2ID);
        $passArray[2] = $hashedpassword;
        $passArray[0] = true;
       

        return $passArray;



        

    }
    

    
   





}