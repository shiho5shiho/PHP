<?php

require_once('config/status_codes.php');
// 別のファイル（config/status_codes.php）の読み込み。 once: 読み込み済みかチェックする → ((2回目はスルーする)※この時Onceがないと、同じファイルを複数回読み込んでしまう可能性がある。

$answer_code = htmlspecialchars($_POST['answer_code'], ENT_QUOTES);
//  htmlspecialchars:HTMLタグを無効化する関数。第一引数に「変換したい文字列」、第二引数に「変換方法」を指定する。ENT_QUOTESは「シングルクォートとダブルクォートを両方とも変換する」という意味。これを使うことで、ユーザーが悪意のあるコードを入力しても、コードがそのまま表示されてしまうことを防げる。 $_POST['answer_code']: <input type="hidden"> で送った「正解のコード」を受け取っています。
$option = htmlspecialchars($_POST['option'], ENT_QUOTES);
// $_POST['option']:ユーザーがラジオボタンで選んだ「回答のコード」を受け取っています。

if (empty($option)) { //empty関数は「中身が空かどうか」を判定する関数。今回は、ユーザーが何も選択せずに送信ボタンを押したときに、$optionの中身は空になるので、そのときに「index.phpに戻る」という処理を行います。※if (!options) と書いても同じ意味になりますが、empty関数を使うと「変数が存在しない場合」と「変数は存在するけど中身が空の場合」の両方を判定できるので、より安全にコードを書くことができます。
  header('Location: index.php');
  exit;
  //header 関数とは、別ページに移動させたり、リダイレクトを行ったりしてくれます。//今回は、ユーザーが何も選択せずに送信ボタンを押したときに、index.phpに戻るようにしています。
}
foreach ($status_codes as $status_code) { //全てのステータスコードが入った大きなリスト（$status_codes）を、上から1つずつチェックし$status__codeに代入し
    if ($status_code['code'] === $answer_code) {//「今見ているデータの番号」と「あらかじめ隠しておいた正解の番号」が完全に一致するかを判定
        $code = $status_code['code'];
        $description = $status_code['description'];//変数の代入（$code = ..., $description = ...) 一致したものが見つかったら、その番号（例: 200）を $code に、その説明（例: OK）を $description という変数に保存します
    }
}
$result = $option === $code; //ユーザーが選んだ回答（$option）と、正解のコード（$code）が完全に一致するかを判定して、結果を$resultに保存します。正解ならtrue、不正解ならfalseが入ります。

?>

<!DOCTYPE html>
<html lang="ja">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Status Code Quiz</title>
  <link rel="stylesheet" href="css/sanitize.css">
  <link rel="stylesheet" href="css/common.css">
  <link rel="stylesheet" href="css/result.css">
</head>

<body>
  <header class="header">
    <div class="header__inner">
      <a class="header__logo" href="/">
        Status Code Quiz
      </a>
    </div>
  </header>
  <main>  <!-- ← ↓　main／div class="result__content": header下の全体の枠（緑色の枠） -->
      <div class="result__content">
        <div class="result">　　　 <!-- ← div class="result": 正解か不正解の結果を表示させる枠（黄色の枠） -->
          <?php if ($result): ?>
          <h2 class="result__text--correct">正解</h2>
          <?php else: ?>
          <h2 class="result__text--incorrect">不正解</h2>
          <?php endif; ?>
        </div>
        <div class="answer-table">  <!-- ← div class="answer-table": 結果の具体的な内容と説明を表示させる枠（ピンク色の枠） -->
            <table class="answer-table__inner">
                <tr class="answer-table__row">
                  <th class="answer-table__header">ステータスコード</th>
                  <td class="answer-table__text">
                    <?php echo $code; ?>
                  </td>
                </tr>
                  <tr class="answer-table__row">
                  <th class="answer-table__header">説明</th>
                  <td class="answer-table__text">
                    <?php echo $description; ?>
                  </td>  
                </tr>
            </table>
        </div>       
     </div>
  </main>
</body>


</html>
