<!DOCTYPE html>
<html>
<!-- metoda https://knureigs.github.io/itech/lb/ITech1_Web/index.html 


Створити два довільні цілочисленні масиви. Написати сценарій, який:

    прибирає всі елементи, що дублюються, з кожного масиву;
    
    виводить кількість дублюючих елементів двох масивів;
    
    зливає два масиви в один, прибираючи всі значення, що дублюються;
    
    змінює місцями значення масиву 
    (перший елемент масиву стає останнім, передостанній – другим, …, останній першим).
    Використовувати для цього цикл foreach (замість вже наявної функції reverse).

-->

<head>
    <title>Laba 4</title>
    <link rel="stylesheet" href="styles.css">
    <h1>arrays magik</h1>
</head>




<body>
  <?php
    $nums = [3, 7, 12, 5];
    function print_arr(array $arr, string $name = 'Array') {
        $cols = count($arr);
        echo "<table><tr><th colspan='$cols'>$name</th></tr><tr>";
        for($i=0; $i<count($arr); $i++ ){
            echo "<td>". $arr[$i] . "</td>"; 
        }
        echo"</tr></table>";
    }
    function create_array($len=1){
        $arr = [];
        for($i=0; $i<$len; $i++ ){
           $arr[$i] = rand(1, 100); 
        }
        return $arr;
    }
    $arr2 = create_array(10);
    print_arr($arr2);
    print_arr($nums,"name");
    echo "<p>Sum: " . array_sum($nums) . "</p>";
  ?>
</body>
</html>
