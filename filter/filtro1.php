<?php

$email = "info@gmail.com";

echo filter_var($email,FILTER_VALIDATE_EMAIL);

?>