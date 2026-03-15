<?php 

$errors = [];

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $email = $_POST['email'];
    $password = $_POST['password'];
    if(empty($email))
    {
        $errors[] = "Email is required";
    }
    if(empty($password))
    {
        $errors[] = "Password is required";
    }
    if(empty($errors))
    {
        // Make sure that the user already exists
        $data = file_get_contents("../data/users.json");
        $users = json_decode($data, true);
        foreach ($users as $user)
        {
            if($user['email'] == $email)
            {
                // check password
                if(password_verify($password, $user['hashed_password']))
                {                    
                    //start session for the current user
                    session_start();
                    $_SESSION['user'] = $user;
                    header("Location:index.php");
                    exit;
                }
            }            
        }
    }
    else
    {
        foreach($errors as $error)
        {
            echo $error."<br>";
        }
        exit;
    }
}

?>