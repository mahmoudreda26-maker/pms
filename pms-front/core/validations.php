<?php



function validateRequired($inputName, $value)
{
    return empty($value) ? "$inputName is required" : null;
}

function validateMinString($string)
{
    return strlen($string) < 3 ? "name must be at least 3 chharacters" : null;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "Invalid Email";
}

function validatePassword($password)
{
    if (strlen($password) < 6) {
        return "password must be 6 chharacters";
    }

    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must contain uppercase";
    }

    if (!preg_match("/[a-z]/", $password)) {
        return "Password must contain lowecase";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must contain number";
    }

    return null;
}

function validatePasswordMatch($password, $confirm_password)
{
    return $password === $confirm_password ? null : "Password and confirm password dont match";
}
function validateEmailUnique($email , $JsonFile)
{
    $usersJsonFile = realpath(__DIR__ . "/../data/users.json");
    $data = file_exists($JsonFile) ? json_decode(file_get_contents($usersJsonFile),true) : [];

    foreach ($data as $d){
        if($email === $d['email']){
            return "ُEmail already exsite";
        }
    }
    return null;
}

//Aouth
function validateRegister($name, $email, $password, $confirm_password)
{
    $filds = [
        "name" => $name, // !empty
        "email" => $email, // empty
        "password" => $password,
        "confirm_password" => $confirm_password,
    ];

    foreach ($filds as $input_name => $value) {
        if ($error = validateRequired($input_name, $value)) {
            return $error;
        }
    }

    if ($error = validateMinString($name)) {
        return $error;
    }

    if ($error = validateEmail($email)) {
        return $error;
    }

     $usersJsonFile = realpath(__DIR__ . "/../data/users.json");
    if ($error = validateEmailUnique($email  ,$usersJsonFile)) {
        return $error;
    }

    if ($error = validatePassword($password)) {
        return $error;
    }

    if ($error = validatePasswordMatch($password, $confirm_password)) {
        return $error;
    }
}

function validateLogin( $email, $password)
{
    $filds = [
        
        "email" => $email, // empty
        "password" => $password // empty

    ];

    foreach ($filds as $input_name => $value) {
        if ($error = validateRequired($input_name, $value)) {
            return $error;
        }
    }


    if ($error = validateEmail($email)) {
        return $error;
    }


}

//Employees
function validateCreateEmployee($name, $email, $phone, $salary ,$Type)

{
    $filds = [
        "name" => $name,// empty
        "email" => $email, // empty
        "phone" => $phone, // empty
        "salary" => $salary,// empty
        "Type"  => $Type// empty
    ];

    foreach ($filds as $input_name => $value) {
        if ($error = validateRequired($input_name, $value)) {
            return $error;
        }
    }

    
     if ($error = validateEmail( $name)) {
        return $error;
    }
     if ($error = validateEmail($email)) {
        return $error;
    }

     $employeesJsonFile = realpath(__DIR__ . "/../data/employees.json");

    if ($error = validateEmailUnique($email  ,$employeesJsonFile)) {
        return $error;
    }
}