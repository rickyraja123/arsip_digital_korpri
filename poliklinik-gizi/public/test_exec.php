<?php

echo "<pre>";

var_dump(function_exists('exec'));

exec('where mysqldump', $output, $status);

var_dump($status);

print_r($output);

echo "</pre>";