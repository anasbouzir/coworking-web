<?php
session_start();
    include("connection.php");
    include("functions.php");
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $user_name=$_POST['user_name'];
        $password=$_POST['password'];
        if(!empty($user_name) && !empty($password) && !is_numeric($user_name)){
            //read to  database
            $query="SELECT * FROM users where user_name='$user_name' limit 1";

            $result=mysqli_query($con,$query);
         
            if($result&&mysqli_num_rows($result)>0){
                $user_data=mysqli_fetch_assoc($result);
                    // 🔍 Afficher les données récupérées
    echo "<pre>";
    print_r($user_data);
    echo "</pre>";

                 if($user_data['password']===$password){
                    $_SESSION['user_id']=$user_data['user_id'];
                    header("Location: index.php");
                    die;

                }

            }
            
        echo "Wrong user name or password!";
            
            }
    else{
        echo "Wrong user name or password!";

    }
    }
?>
<!DOCTYPE html>
<html>
<head>


<title>index</title>
</head>
<body>

<a href="logout.php">logout</a>
<h1>This is the login page</h1>


<div id="box">
    <div style="font-size:20px;margin:10px;">Login</div>
    <form method="post">
    <input id="text" type="text" name="user_name"></br></br>
    <input id="text" type="password" name="password"></br></br>    
    <input id="button" type="submit" value="login"></br></br>
    <a href="signup.php">Click to Signup</a></br></br>    
</form>
</div>
</body>
</html>