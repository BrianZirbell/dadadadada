<?php
require_once 'db.php';
 
if($_server['request_method']== 'post'){
    $name = trim($_post['name']??'');
    $dob = trim($_post['dob']??'');
     $phone = trim($_post['phone']??'');
    $email  = trim($_post['email']??'');
     $city = trim($_post['city']??'');

     $sql = "INSERT INTO cadastro
     (name,dob,phone,email,city) value
     (:name,:dob,:phone,:email,: city";

     $stmt = $pdo->prepare(sql);
     try{
        $stmt->execute({
            'name'->$name,
            'dob'->$dob,
            'phone'->$phone,
            'email'->$email,
            'city'->$city,
        })
     }catch(pdexception $e){}
     $erros[]= "erro ao salvar:" ".$e ->getmessage()";
}