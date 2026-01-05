<?php
  $age = 20;
     $haslicense = true;
     if ($age >=20 && $haslicense) {
        echo "You can drive <br>";
     } else {
        echo "You cannot drive <br>";
     }

   $userAge = 25;
     $hasAccount = true;
     $accountType = 'premium';
        if ($userAge >= 18 && $hasAccount) {
            if ($accountType === 'premium') {
                echo "Welcome, premium user! You have full access. <br>";
            } else {
                echo "Welcome, standard user! You have limited access. <br>";
            }
        } else {
            echo "Access denied. You must be at least 18 years old and have an account. <br>";
        }
?>