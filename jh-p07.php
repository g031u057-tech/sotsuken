<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>６．近年の研究 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper-large-center {
            /* ページ幅の80%を使い、中央に配置 */
            width: 40%; 
            /* 左右は自動で中央揃え、上下に余白 */
            margin: 20px auto; 
        }
        /* "いれもの" の中の画像 */
        .image-wrapper-large-center img {
            width: 100%; 
            height: auto;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>
    
    <?php include 'jh-menu.php'; ?>

    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>６．近年の研究</h1>
            
            <div class="text-section">
                <h2 style="text-align: center;">これまでの研究（おさらい）</h2>
                <p style="font-size: 1.1em; margin-top: 20px;">
                    ● <ruby>廻米<rt>かいまい</rt></ruby>に関する研究がもっぱら → 米を運ぶ川の道
                </p>
                <p style="font-size: 1.0em; padding-left: 2em;">
                    （「盛岡藩家老席日記　雑書」をはじめ、廻米の記録が多く残る。）
                </p>
            </div>

            <div class="image-wrapper-large-center">
                
                <img src="img/pwp5_13.jpg" alt="黒沢尻御艜所御定目">
                
                <figcaption style="text-align: center; font-size: 0.9em; margin-top: 5px;">
                    「黒沢尻御<ruby>艜<rt>ひらた</rt></ruby>所御定目」安永7年（1778）<br>
                    岩手県立図書館蔵
                </figcaption>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p06_04.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 1 -</span> <a href="jh-p07_02.php" class="page-nav-button">次のページへ →</a>
        </footer>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script>
        $('#hamburger-btn').on('click', function() {
            $(this).toggleClass('active');
            $('.sidebar').toggleClass('show');
        });
    </script>
</body>
</html>