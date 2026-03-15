<?php 
// None visible file to handle validation and authentication of the registeration orders
$errors = [];
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmed_password = $_POST['confirm_password'];
}
// Validation
if(empty($name))
{
    $errors[] = "Name is required";
}
if(empty($email))
{
    $errors[] = "Email is required";
}
if(empty($password))
{
    $errors[] = "Password is Required";
}
if(empty($confirmed_password))
{
    $errors[] = "Confirm password is required";
}
if(!(filter_var($email, FILTER_VALIDATE_EMAIL)))
{
    $errors[] = "Invalid email format";
}
if(strlen($password) < 6)
{
    $errors[] = "Password must be at least 6 characters";
}
if($password != $confirmed_password)
{
    $errors[] = "Password do not match";
}
// Show errors if exist
if(!empty($errors))
{
    foreach($errors as $error)
    {
        echo $error . "<br>";;
    }
}
// check if email already exists in users.json
$data = file_get_contents('../data/users.json');
// decode file content
$users = json_decode($data, true);
if(!$users)
{
    $users = [];
}
if(!empty($users))
{
    foreach($users as $user)
    {
        if($users['email'] == $email)
        {
            $errors[] = "Email already exists"; 
        }
    }   
}
if (!empty($errors)) 
{
    foreach ($errors as $error) 
    {
        echo $error . "<br>";
    }
    exit;
}
// Save user data to the json file
if(empty($errors))
{
    // hash password before save
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    // save data
    $data = file_get_contents('../data/users.json');
    // decode file content
    $users = json_decode($data, true);
    if(!$users)
    {
        $users = [];
    }    
    $new_user = [
        "name" => $name,
        "email" => $email,
        "hashed_password" => $hashed_password
    ];
    $users[] = $new_user;
    // json encode
    $json_data = json_encode($users, JSON_PRETTY_PRINT);
    file_put_contents("../data/users.json", $json_data);
}
// Forward to login Page
header("location: login.php");
exit;
?>


