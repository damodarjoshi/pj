<?php
?>
<label for="number">Choose a number</label>
<select>
    <?php
    for ($i = 1; $i <= 10; $i++) {    
        echo "<option value='$i'>$i</option>\n";
    }
    
    ?>
</select>
