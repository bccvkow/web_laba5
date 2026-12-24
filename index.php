<?php
    /*
    Створити два довільні цілочисленні масиви. Написати сценарій, який:

    x прибирає всі елементи, що дублюються, з кожного масиву;
    
    x виводить кількість дублюючих елементів двох масивів;
    
    x зливає два масиви в один, прибираючи всі значення, що дублюються;
    
    x змінює місцями значення масиву 
    (перший елемент масиву стає останнім, передостанній – другим, …, останній першим).
    Використовувати для цього цикл foreach (замість вже наявної функції reverse).

    */
    function print_arr(array $arr, string $name = 'Array') {
        $len = count($arr);
        echo "<table><tr><th colspan='$len'>$name</th></tr><tr>";
        for($i=0; $i< $len; $i++ ){
            echo "<td>". $arr[$i] . "</td>"; 
        }
        echo"</tr></table>";
    }

    function create_array($len=1){
        $arr = [];
        for($i=0; $i<$len; $i++ ){
           $arr[$i] = rand(1, 16); 
        }
        return $arr;
    }
    
        
    function reverse_array(array $arr){
        $len = count($arr);
        $buff = [];
        foreach ($arr as $key => $value) {
            array_unshift($buff, $value);
        }
        return $buff;
    }

    function merge_uniq_arrays(array $arr1,array $arr2){
        return array_values(array_unique(array_merge($arr1,$arr2)));    
    }

    function uniqify_arrays(array $arr1,array $arr2){
        print_arr(array_values(array_unique($arr1)),"arr1 unique only");
        print_arr(array_values(array_unique($arr2)),"arr2 unique only");
    }

    function count_dupes(array $arr){
        $buff = [[], []];
        $buff[0] = array_values(array_unique($arr));
        $buff[1] = array_fill(0, count($buff[0]), 0);//gets rid of warnings

        foreach ($arr as $value) {
            foreach ($buff[0] as $index =>$value2){
                if ($value == $value2) {
                    $buff[1][$index]++;
                }
            }
            
        }
        echo "<table><tr><th colspan='2'>dupes count</th></tr>";
        for($i=0; $i<count($buff[0]); $i++ ){
            echo "<tr>";
            echo "<td>" . $buff[0][$i] . "</td>";
            echo "<td>" . $buff[1][$i] . "</td>";
            echo "</tr>"; 
        }
        echo "</table>";
    }


    function main(){
        $arr1 = create_array(5);
        $arr2 = create_array(10);
        print_arr($arr1, "array 1");
        print_arr($arr2, "array 2");
        
        echo "<p>x зливає два масиви в один, прибираючи всі значення, що дублюються;</p>";
        print_arr(merge_uniq_arrays($arr1, $arr2), "merged");

        echo "<p>прибирає всі елементи, що дублюються, з кожного масиву;</p>";
        uniqify_arrays($arr1, $arr2);

        echo "<p>x виводить кількість дублюючих елементів двох масивів;</p>";
        count_dupes($arr1); 
        count_dupes($arr2);

        echo "<p>x змінює місцями значення масиву;</p>";
        print_arr(reverse_array($arr2), "reversed array 2");
        
    }


?>







<!DOCTYPE html>
<html>


<head>
    <title>Laba 4</title>
    <link rel="stylesheet" href="styles.css">
    <h1>arrays magik</h1>
</head>




<body>
  <?php
  main();
  ?>
</body>
</html>
