<?php
session_start(); require 'config/db.php'; require 'includes/functions.php';
$error=''; $success='';
if(is_post()){
 $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $pass=$_POST['password']??''; $age=(int)($_POST['age']??0); $gender=$_POST['gender']??'Other';
 if(!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<6 || $age<1){ $error='Please enter valid data. Password must be at least 6 characters.'; }
 else{
  $check=$conn->prepare('SELECT user_id FROM users WHERE email=?'); $check->bind_param('s',$email); $check->execute(); $check->store_result();
  if($check->num_rows>0){ $error='This email is already registered. Please use another email or login.'; }
  else{ $hash=password_hash($pass,PASSWORD_DEFAULT); $role='user'; $stmt=$conn->prepare('INSERT INTO users(name,email,password,age,gender,role) VALUES(?,?,?,?,?,?)'); $stmt->bind_param('sssiss',$name,$email,$hash,$age,$gender,$role); $stmt->execute(); $success='Account created successfully. You can login now.'; }
 }
}
include 'includes/header.php'; ?>
<form class="form" method="post"><h2>Create Account</h2><?php if($error):?><div class="alert alert-error"><?=e($error)?></div><?php endif;?><?php if($success):?><div class="alert alert-success"><?=e($success)?></div><?php endif;?>
<label>Full Name</label><input name="name" required>
<label>Email</label><input type="email" name="email" required>
<label>Password</label><input type="password" name="password" required>
<label>Age</label><input type="number" name="age" min="1" max="120" required>
<label>Gender</label><select name="gender"><option>Male</option><option>Female</option><option>Other</option></select>
<button>Create Account</button><p>Already have an account? <a href="login.php">Login</a></p></form>
<?php include 'includes/footer.php'; ?>
