<?php
require_once 'Ltpatoken.php';
use Nishuihanlong\Ltpatoken;


$ltpatoken = new Ltpatoken();
$secretKey = "Ya5iadxY131yiVYBTQZ3WLggXm4=";
$token=$ltpatoken->genToken($secretKey);
var_dump($token);


