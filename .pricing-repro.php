<?php
define('ABSPATH',__DIR__);function add_action(){} function get_the_ID(){return 1;} function metadata_exists(){return true;} function get_field(){return false;}
require __DIR__.'/inc/wordpress-reference.php';
try{di_wp_reference_plans();echo "No error\n";}catch(Throwable $e){echo get_class($e).': '.$e->getMessage()."\n";}
