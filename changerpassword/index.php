<?php
 session_start();
 $reset_id = isset($_SESSION['reset_id']) ? (int)$_SESSION['reset_id'] : 0;
 require_once("../classes/classes.php");
 $suivant=1;
 $admin=new user();
 $error=[];
 if(isset($_POST['confirmer'])){  
       $suivant=0; 
       extract($_POST, EXTR_SKIP);
       $user = new User();
       $verify = $user->checkToken($email,$code);
       $id=$verify['id'];
       if ($verify){
              $_SESSION['reset_id']=$id;
              $suivant=0; 
       }else{
          echo "<script>alert('Please check the code or the email');</script>";
          $suivant=1;
       }
    }

    if(isset($_POST['update'])){
           $suivant=0;
           extract($_POST, EXTR_SKIP);
           if($reset_id<=0){
              header("location:../login");
              exit;
           }
           if(!empty($password) && !empty($confirme) && ($password==$confirme)){
           $admin->changerpassword($reset_id,$password);
           unset($_SESSION['reset_id']);
           header("location:../login");
           exit;
       }else{
              $error[0]="check passowrd or confirme password";
              goto show;
       }
   }
show:
$template ="changerpassword";
$page_titel = "Change password";
$show = false;
include "../auth_layout.phtml";
//  include "./changerpassword.phtml";
?>