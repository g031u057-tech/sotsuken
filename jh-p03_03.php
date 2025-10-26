<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>２．北上川舟運の始まり - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper {
            /* 1枚の画像なので、幅を少し広めに設定 (60%) */
            width: 60%; 
            /* ブロック全体をカラム内で中央に配置 */
            margin-left: auto;
            margin-right: auto;
        }
        /* "いれもの" の中の画像 */
        .image-wrapper img {
            /* "いれもの" の幅 100% に合わせる */
            width: 100%; 
            height: auto; /* 高さは自動 */
            border: 1px solid #ccc;
        }
    </style>
    </head>
<body>
    
    <?php include 'jh-menu.php'; ?>

    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>２．北上川舟運の始まり</h1>
            
            <div class="content-row">
                <div class="text-column">
                    <h3>舟運は両藩の「生命線」</h3>
                    <p>
                        ●仙台藩にとっては<br>
                        →領内屈指の穀倉地帯からの安定輸送
                    </p>
                    <p>
                        ●盛岡藩にとっても<br>
                        →北上川流域が穀倉地帯<br>
                        （生命線）
                    </p>
                </div>

                <div class="map-column">
                    <div class="image-wrapper">
                        <img src="img/pwp4_4.jpg" alt="現在の河口周辺">
                        <figcaption style="text-align: center; font-size: 0.9em;">現在</figcaption>
                    </div>
                </div>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p03_02.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 3 -</span> <a href="jh-p04.php" class="page-nav-button">次のページへ →</a>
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