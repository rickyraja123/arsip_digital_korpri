<?php

echo "<pre>";

echo "PHP SAPI : " . php_sapi_name() . "\n\n";

echo "exec : ";
var_dump(function_exists('exec'));

echo "\n\n";

echo "disable_functions : ";
echo ini_get('disable_functions');

echo "\n\n";

phpinfo();