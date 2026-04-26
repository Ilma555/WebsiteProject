<?php 

include 'connect.php';

// Your index.php form button has this name:
// <input type="submit" class="btn" value="Sign Up" name="signup" > (index.php:63)
// Notice the name is "signup", but in your PHP code you are checking for "signUp" (with a capital U).
// This means that your handlers are never reached because the condition is never true. 
if(isset($_POST['signUp'])){
    $givenName=$_POST['gName'];
    $familyName=$_POST['fName'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);

     $checkEmail="SELECT * From users where email='$email'";
     $result=$conn->query($checkEmail);
     if($result->num_rows>0){
        echo "Email Address Already Exists !";
     }
     else{
        $insertQuery="INSERT INTO users(givenName,familyName,email,password)
                       VALUES ('$givenName','$familyName','$email','$password')";
            if($conn->query($insertQuery)==TRUE){
                header("location: index.php");
            }
            else{
                echo "Error:".$conn->error;
            }
     }
   

}


// Likewise, down here:
// <input type="submit" class="btn" value="Sign In" name="signin" > (index.php:106)
// The name is "signin", but you are checking for "signIn" (with a capital I).
// This means that this handler is also never reached.
if(isset($_POST['signIn'])){
   $email=$_POST['email'];
   $password=$_POST['password'];
   $password=md5($password) ;
   
   $sql="SELECT * FROM users WHERE email='$email' and password='$password'";
   $result=$conn->query($sql);
   if($result->num_rows>0){
    session_start();
    $row=$result->fetch_assoc();
    $_SESSION['email']=$row['email'];
    header("Location: homepage.php");
    exit();
   }
   else{
    echo "Not Found, Incorrect Email or Password";
   }

}
?>