Exercise 1
<?php
function hello_world (){
    echo "Hello world!";
}
hello_world();
?> 

Exercise 2
<?php
for($i=1; $i<=5; $i++){
for ($j=1; $j<=$i; $j++){
echo"*";
}
echo"\n";
}
?>

Exercise 3
<?php
function triangle($size) {
for($i=1; $i<=$size; $i++){
for($j=1; $j<=$i; $j++){
echo "*";
}
echo"\n";
}
}
triangle(5);
?>

Exercise 4
<?php
function word_count($input_str) {
    $count = 0;
    $new_word = false;
    for ($i = 0; $i < strlen($input_str); $i++) {
        $char = $input_str[$i];
        if ($char != ' ') {
            if (!$new_word) {
                $count++;
            }
            $new_word = true;
        } else {
            $new_word = false; 
        }
    }

    return $count;
}
$input_str = "Rollercoster, is a very fun activity!";
$result = word_count($input_str);
echo $result;  
?> 
Exercise 5
<?php
function countWords($str) {
    $words = explode(" ", strtolower($str));
    $count = array();
    foreach ($words as $word) {
        if (array_key_exists($word, $count)) {
            $count[$word]++;
        } else {
            $count[$word] = 1;
        }
    }
    return $count;
}
print_r(countWords("The best player from elite league won the best player of the year!"))
?>

Exercise 6
<?php
function remove_all($str, $char) {
    return str_replace($char, '', $str);
}

$originalString = "holiday season is here!";
$charToRemove = 'e';
$newString = remove_all($originalString, $charToRemove);
echo $newString;
?>