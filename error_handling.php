<?php


// //using set_exception_handler and log error in error2.log
// set_exception_handler(function ($e) {
//     error_log($e->getMessage(), 3, "error2.log");
//     echo "Something went wrong";
// });
// throw new Exception("Db not found!");

// //using try and catch and log error in error.log 
// try {
//     throw new Exception("No db found!");
// } catch (Exception $e) {
//     error_log($e->getMessage(), 3, 'errors.log');
// }

// display_error and error_reporting 
// ini_set("display_errors", 0);
// error_reporting(E_ALL);
// echo $x;
