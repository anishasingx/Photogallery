<?php
  require '../config/db.php';

  if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login']))
  {
    $user = cleanData($_POST['user']);
    $password = $_POST['password'];

    if ( empty($user) || empty($password) ) {
    header("Location: ../pages/login.php?result=All Field are required");
    exit;
    }
    try
    {
      $sql = "SELECT id, username, password FROM users Where username =? or email = ?";
      // Execute the SQL query
      $stmt = $conn->prepare($sql);
      $stmt->execute([$user,$user]);

      $fetcheduser = $stmt->fetch();
      // Process the result set
      if ($fetcheduser && password_verify($password,$fetcheduser['password']))
      {
        session_start();
        $_SESSION["username"] = $fetcheduser['username'];
        header("Location: ../index.php?result=Login succsessfull");
        exit;
      }
      else
      {
        header("Location: ../index.php?result=Invalid username and password");
        exit;
      }
      
    } catch(PDOException $e) 
    {
      echo "Error: " . $e->getMessage();
    }
  } 

  
  function cleanData($data)
  {
    $data = trim($data);              // remove spaces
    $data = stripslashes($data);      // remove \
    $data = htmlspecialchars($data);  // XSS protection
    return $data;
  }
?>

