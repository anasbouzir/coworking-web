<?php
session_start();
    include("connection.php");
    include("functions.php");
    if($_SERVER['REQUEST_METHOD']=="POST"){
        $user_name=$_POST['user_name'];
        $password=$_POST['password'];
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $phone_number=$_POST['phone_number'];
        $adresse=$_POST['adresse'];        
        $mail=$_POST['mail'];
        $date_naissance=$_POST['datenaissance'];
        $codepostal=$_POST['codepostal'];        
        if(!empty($user_name) && !empty($password) && !is_numeric($user_name)){
            //save to  database
            $user_id=random_num(20);
            $query = "INSERT INTO users (user_id, user_name, password, email,dateNaissance , adresse, codePostal,nom, prenom, role) 
            VALUES ('$user_id', '$user_name', '$password', '$mail','$date_naissance', '$adresse', '$codepostal','$nom', '$prenom', 'membre')";
            mysqli_query($con, $query);
            header("Location: login.php");
            
            exit();
            }
    else{
        echo "Please enter some valid information!";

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
<h1>This is the signup page</h1>


<div id="box">
    <div style="font-size:20px;margin:10px;">Sign up</div>
    <form method="post">
   UserName <input id="text" type="text" name="user_name"></br></br>
   Password <input id="text" type="password" name="password"></br></br>
   nom<input id="text" type="text" name="nom"></br></br>
   prénom<input id="text" type="text" name="prenom"></br></br>
   <input type="tel" name="phone_number" size="30" placeholder="Votre
    numéro de télélphone ici" /> </br></br>
    DateNaissance <input id="date" type="text" name="datenaissance"></br></br>
   e-mail <input id="text" type="text" name="mail"></br></br>
   adresse <input id="text" type="text" name="adresse"></br></br>  
   codepostal<input id="text" type="text" name="codepostal"></br></br>   
    <input id="button" type="submit" value="sign up"></br></br>
    <a href="login.php">Click to login</a></br></br>    
</form>
</div>
</body>
</html>