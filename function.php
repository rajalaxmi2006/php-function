<?php

//Function:

//function is a block of reusable code to do a specific task.
//function is not execute automatically.
//function is executed pnly when it is called.
// function contains parameters and argumnet and return.


// function helloRaj($name){
//     // echo "Hello Raj!!";
//     // return "Hello Raj!!";

//     return $name;
// }
// $greet=helloRaj();
// $greet="helloRaj";
// $greet("Raj");

//return : stop the process immediately,ignore the rest past by compiler

//Function as a string:

// function greet()
// {
//     echo "Hello Buddy !!";
// }

// $res="greet";

// $res();


//default params:

// function setAge($age = 20)
// { //age =backup
//     if ($age > 18) {
//         echo "Adult";
//     } else {
//         echo "Minor";
//     }
// }

// setAge(18); //if its active default parameter will no work ...if its inactive default parameter will work...


//spread operator:
// function printNo($num, ...$x){
//     echo $num;
//     echo "<br>";
//     print_r($x);
// }
// printNo(25,23,78,4,59,);

// ... : spread operator (using inside funtion ) [it returns an array which is know as variadic function].


//PHP is loosely type language.
//Strict 

declare(strict_types=1);

// function add( int $num1,int $num2){
//     return $num1 + $num2;
// }

// echo add(10,20);
//echo add(10,"20");//error


// function add( float $num1,int $num2){
//     return $num1 + $num2;
// }

// echo add(10,20);
// echo add(10,20); // no error bcz 10 = 10.0

function add( string $num1,int $num2){
    return $num1 + $num2;
}

echo add("10",20);

?>