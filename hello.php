
    <?php
        $temperature = 30;
        if ($temperature > 20) {
            echo "It's a hot day<br>";
        } else {
            echo "It's a cold day<br>";
        }


    
     
     
     $userRole = 'admin';
     if ($userRole === 'admin') {
        echo "You have access to this page <br>";
     } else {
        echo "Access denied <br>";
     }


     $temperature = 25;
     if ($temperature > 30) {
        echo "It's a hot day <br>";
     } elseif ($temperature > 20) {
        echo "It's a nice day <br>";
     } else {
        echo "It's a cold day <br>";
     }

  

    ?>

