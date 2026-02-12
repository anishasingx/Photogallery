<?php
  require '../config/db.php';
 if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {

  $name = cleanData($_POST['name']);
  $email = cleanData($_POST['email']);
  $username = cleanData($_POST['username']);
  $porfolio = cleanData($_POST['portfolio']);
  $gender = cleanData($_POST['gender']);

  $password = $_POST['password'];
  $cpassword = $_POST['cpassword'];

  if ((empty($name) || empty($email) || empty($username) || empty($password) || empty($cpassword) || empty($gender))) {
    header("Location: ../pages/register.php?success=All Field are required");
    exit;
  }

  // Name Regex (only letters + space, min 3 chars)
  if (!preg_match("/^[a-zA-Z ]{3,}$/", $name)) {
    header("Location: ../pages/register.php?success=Invalid name");
    exit;
  }

  // Email validation
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../pages/register.php?success=All Field are required");
    exit;
  }

  // Url validation
  if(!empty($porfolio))
  {
    if (!filter_var($porfolio, FILTER_VALIDATE_URL))
    {
      header("Location: ../pages/register.php?success=Invalid Link Format");
      exit;
    }
    
  }
 
  

  // 🔹 Password Regex
  // min 8 chars, 1 uppercase, 1 lowercase, 1 number, 1 special char
  if (!preg_match("/^(?=.*[A-Z])(?=.*[a-z])(?=.*\d)(?=.*[@$!%*#?&]).{8,}$/", $password)) {
     header("Location: ../pages/register.php?success=weak password");
      exit;
  }

  // 🔹 Confirm password check
  if ($password !== $cpassword) {
     header("Location: ../pages/register.php?success=password do not match");
      exit;
  }

  $password = password_hash($password, PASSWORD_DEFAULT);

  try 
  {
    $sql = "INSERT INTO users (name, username, email, password, gender,portfolio) VALUES (?, ?, ?, ?, ?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$name, $username,  $email, $password, $gender,$porfolio]);

    header("Location: ../pages/register.php?success=User Registered Succesfully");
    exit;
  } 
  catch (PDOException $e) 
  {
    echo $e->getMessage();
    $errorCode = $e->errorInfo[1];
     if($errorCode == 1062)
     {
       header("Location: ../pages/register.php?error=User Already registered");

     }
     else
     {
       header("Location: ../pages/register.php?error=Something went wrong");
     }
     exit;
  }
}
function cleanData($data)
{
    $data = trim($data);              // remove spaces
    $data = stripslashes($data);      // remove \
    $data = htmlspecialchars($data);  // XSS protection
    return $data;
}