<?php
namespace app\models\config;

use PDO;
use PDOException;

class dataBase{
    private static $con;
    public static function getCon(){
        try{
            self::$con = new PDO("mysql:host=localhost;dbname=electroshop","root","");
            return self::$con;
        }catch(PDOException $e){
            die("ERROR :".$e->getMessage());
        }          
    }
    
}