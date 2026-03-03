<?php
for ($i = 1; $i < 6; $i++) {
  for ($j = 1; $j < 6; $j++) {
    echo "●";
  }
    echo "<br>";
}


// $Fizz = "Fizz";
// $Buzz = "Buzz";
// $FizzBuzz = "FizzBuzz";

// for ($i = 1; $i <= 50; $i++) {
//   if ($i % 15 == 0) {
//     echo $FizzBuzz."<br>";
//   } else if ($i % 3 == 0) {
//     echo $Fizz."<br>";
//   } else if ($i % 5 == 0) {
//     echo $Buzz."<br>";
//   } else {
//     echo $i."<br>";
//   }
// }

// $num = 0;
// do {
//   echo "num = " . $num . '<br />';
//   $num++;
// } while ($num < 3);

// $i = 0;
// do {
//   echo $i . '<br />';
//   $i++;
// } while ($i < 5);

// $count = 0;
// while ($count <= 100) {
//     if($count == 20) {
//         break;
//         // $countが20の時、ループから抜ける。
//     }
//   if ($count % 3 === 0) {
//     $count++;
//      continue;
//     // $countが3の倍数の時、$countに1を足す処理をし、スキップをする。
//   }
//   echo $count . "<br>";
//   $count++;
// }

// $i = 0;
// while ($i < 10) {
//   if ($i == 5) {
//     break;
//     // $iが5の時、ループから抜ける。
//   }
//   echo $i;
//   $i++;
// }

// $count = 0;

// while ($count < 20) {              // 条件式：$count が 10 未満なら {} 内を実行
//   $count += 1;
//   echo $count . "<br />";        // 「count = [現在の$countの値]」と改行を出力
// }

// $i = 0;

// while ($i < 3) {              // 条件式：$i が 3 未満なら {} 内を実行
//   echo "i = " . $i . "<br />"; // 「i = [現在の$iの値]」と改行を出力
//   $i += 1;                    // $i の値を1増やす（$i = $i + 1 と同等）
// }

// 真の時に実行
// 繰り返しの処理の中で変数の値を変化させる


// for ($i = 1; $i <=5; $i ++) {  
//      //$iは$i ++によって1, 2, 3, 4, 5の順で変化する  
//         $i <=5は、$iが5回繰り返すという意味//
//   echo $i*2 . "<br>";
// } 
// 
// 
// for ($i = 初期値; $i <= 回数; 増減式) {
// 処理
// }


// for ($i = 0; $i < 4; $i++) {
//   echo $i;
// }