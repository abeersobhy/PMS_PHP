<?php 
// None visible file to handle validation and authentication of the registeration orders
$errors = [];
if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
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
if(empty($message))
{
    $errors[] = "Message is Required";
}
if(!(filter_var($email, FILTER_VALIDATE_EMAIL)))
{
    $errors[] = "Invalid email format";
}
// Show errors if exist
if(!empty($errors))
{
    foreach($errors as $error)
    {
        echo $error . "<br>";;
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
    // save data
    $data = file_get_contents('../data/contacts.json');
    // decode file content
    $contacts = json_decode($data, true);
    if(!$contacts)
    {
        $contacts = [];
    }    
    $new_contact = [
        "name" => $name,
        "email" => $email,
        "message" => $message
    ];
    $contacts[] = $new_contact;
    // json encode
    $json_data = json_encode($contacts, JSON_PRETTY_PRINT);
    file_put_contents("../data/contacts.json", $json_data);
}
// Forward to the same page
header("location: contact.php");
exit;
?>


