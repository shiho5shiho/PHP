<?php
function triangle($base, $height)
{
     return $base * $height / 2;
}
function square($base, $height)
{
     return $base * $height;
}
function trapezoid($upperBase, $lowerBase, $height)
{
     return ($upperBase + $lowerBase) * $height / 2;
}

echo triangle(5,3) . "m2" . "<br>";
echo square(6, 7) . "m2"> . "<br>";
echo trapezoid(3,5,4) . "m2" . "<br>";



// function text($score1, $score2, $score3) {
//      $value = $score1 + $score2 + $score3;
//      return $value;
// }
// $total = text(30, 80, 100);
// if($total>210)
// echo "合計点は".$total."点なので合格です";
// else
// echo "合計点は".$total."点なので不合格です";
・
// function text($number1, $number2) { 
//      $value = $number1 + $number2;
//      return $value;
// }
// $total = text(1, 4);
// echo $total;

// // 1. function text($number1, $number2) { ... }
// // "text" という名前の関数を定義しています。
// // この関数は、$number1 と $number2 の2つの入力値（引数）を受け取ります。
// function text($number1, $number2) {
//     // 2. $value = $number1 + $number2;
//     // 受け取った2つの値を足して、$value という変数に入れます。
//     $value = $number1 + $number2;
    
//     // 3. return $value;
//     // 計算結果である $value を関数の外へ返します。
//     return $value;
// }

// // 4. $total = text(2, 4);
// // 上で定義した関数を呼び出します（2と4を渡す）。
// // $number1=2, $number2=4 が渡され、2+4=6 が計算されて、$total に6が入ります。
// $total = text(2, 4);

// // 5. echo $total;
// // 計算結果の 6 を画面に出力します。
// echo $total;


// function outputHello()
// {
//   echo "Hello world";
// }

// outputHello(); 

// function outputNumber($a)
// {
//   echo "引数の値は" . $a . "です";
//   return;
// }

// outputNumber(2);

?>