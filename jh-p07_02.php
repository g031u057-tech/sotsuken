<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>６．近年の研究 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper {
            width: 90%; /* 画像の幅をカラムの90%に設定 */
            margin-left: auto;
            margin-right: auto;
        }
        .image-wrapper img {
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
            
            <div class="content-row">
                <div class="text-column">
                    <h2>盛岡藩の場合（おさらい）</h2>
                    <ul style="font-size: 1.1em; list-style-type: '●'; padding-left: 2em; line-height: 1.8;">
                        <li>
                            黒沢尻河岸が<ruby>廻米<rt>かいまい</rt></ruby>の積出拠点。
                            <ul style="font-size: 0.9em; list-style-type: '・'; padding-left: 1.5em;">
                                <li>小型船（小繰船）から大型船（<ruby>艜<rt>ひらた</rt></ruby>船）に積み替える中継地。</li>
                                <li>→御<ruby>艜<rt>ひらた</rt></ruby>所、米蔵、造船所など公的施設が集中。</li>
                                <li>→船は藩所有、商人や船頭に預からせて運航。</li>
                            </ul>
                        </li>
                        <li style="margin-top: 15px;">
                            なおかつ黒沢尻河岸は他領往来荷物の玄関口。
                            <ul style="font-size: 0.9em; list-style-type: '・'; padding-left: 1.5em;">
                                <li>→<ruby>物留番所<rt>ものとめばんしょ</rt></ruby>の設置。</li>
                            </ul>
                        </li>
                    </ul>
                </div>

                <div class="map-column">
                    <div class="image-wrapper">
                        <img src="img/pwp5_9.jpg" alt="黒沢尻川岸絵図">
                        <figcaption style="text-align: center; font-size: 0.9em;">
                            「黒沢尻川岸絵図」文政11年（1828） 個人蔵
                        </figcaption>
                    </div>
                </div>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p07.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 2 -</span> <a href="jh-p07_03.php" class="page-nav-button">次のページへ →</a>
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