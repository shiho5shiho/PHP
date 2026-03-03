<?php
// 別のファイル（config/status_codes.php）の読み込み。 once: 読み込み済みかチェックする → ((2回目はスルーする)※この時Onceがないと、同じファイルを複数回読み込んでしまう可能性がある。
require_once('config/status_codes.php');


//そのファイルの中で $status_codes という配列から、array_rand関数を使って「4つのランダムなキー」を取得して、$random_numbersに代入
$random_indexes = array_rand($status_codes, 4);

// echo('<pre>');
// var_dump($random_indexes);
// echo('</pre>');

// $random_indexes(つまり、array-randで取得した「4つのランダムなキー」）を1つずつ$indexに代入して
foreach ($random_indexes as $index) {

    // 元の大きなリスト$status_codesからそのキーに該当する中身$indexを取り出し、「4つのランダムなステータスコード」を新しい配列$optionsに代入する
    $options[] = $status_codes[$index];
}
$question = $options[mt_rand(0, 3)]; // $optionsの中からランダムに1つ選んで$questionに代入する。mt_randは「乱数」を生成する関数。引数は「最小値」と「最大値」。今回は「0から3の中からランダムに1つ選ぶ」という意味になる。

// echo ('<pre>');
// var_dump($options);
// echo ('</pre>');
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
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
<!-- 　　header: 一番上の黒いところ -->
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/php03">
            Status Code Quiz
        </a>
        </div>
    </header>

    <main><!-- ←main／div class="quiz__content": header下の全体の枠（緑色の枠） -->
    <div class="quiz__content">
        <div class="question"><!-- div class="question":問題文（黄色枠） -->
            <p class="question__text">Q. 以下の内容に当てはまるステータスコードを選んでください。
            </p>
            <p class="question__text"><?php echo $question['description'] ?>
            <!-- $question という配列（または連想配列）の中から、'description'（説明文）というキーに対応するデータを取り出しています。-->
            </p>
        </div>

        <form class="quiz-form" action="result.php" method="post"><!-- form:　問題の解答選択肢と回答ボタンの入った枠（ピンク色の枠） action:送り先（送信ボタンを押したとき、どのファイルにデータを飛ばすかを指定）　method:送り方（データの運び方。postは「封筒に入れて中見が見えないように送る」安全な方法　※method="get"の場合、送信後のURL後ろにresult.php?answer=200のようにデータが丸見えになる。パスワードや個人情報などを扱う場合はpostを使うのが鉄則 -->
            
            <input type="hidden" name="answer_code" value="<?php echo $question['code'] ?>"><!-- input type="hidden":隠し入力（ユーザーからは見えないけど、送信するときに一緒に送るデータを指定するためのタグ) name:送るときのデータの名前（受け取り側PHP（result.php)で「どのデータか」を識別するためのラベル value:送るときのデータの値（配列$questionの中にあるcode(例200や404）をここに表示する。）-->
            <div class="quiz-form__item"><!-- div class="quiz-form__item":　回答選択肢 -->
                <?php foreach ($options as $option): ?><!-- // $optionsで取得した「4つのランダムなキー」）を1つずつ$optionに代入-->
                    <div class="quiz-form__group">
                        <input class="quiz-form__radio" id="<?php echo $option['code'] ?>" type="radio" name="option" value="<?php echo $option['code'] ?>">
                        <!-- input type="radio":ラジオボタン（複数の選択肢の中から1つだけ選ぶときに使うタグ）id:識別子※後続の <label for=""> と紐付けることで、文字をクリックしてもチェックが入るようになります。  name:送るときのデータ名（受け取り側で「どのデータか」を識別するためのラベル。※同じnameをつけると、複数の選択肢の中から1つしか選べなくなる value:送るときのデータの値（ここに入ってるいる値が送信される。) -->
                        <label class="quiz-form__label" for="<?php echo $option['code'] ?>">
                            <?php echo $option['code'] ?>
                        </label>                
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="quiz-form__button"><!-- div class="quiz-form__button":　回答ボタン -->
                <button class="quiz-form__button-submit" type="submit"><!-- type="submit":送信機能の起動ボタン。クリックされると、＜form＞タグのaction属性で指定されたファイル(今回はresult.php）にデータを送信する --> 
                    回答
                </button>
            </div>
        </form>
    </div>
    </main>
</body>
</html>