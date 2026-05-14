<?php

echo "ADMIN => " . password_hash("Admin?123", PASSWORD_DEFAULT) . "<br>";
echo "USER => " . password_hash("MotDePasse?123", PASSWORD_DEFAULT) . "<br>";

?>