<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>４．川と生きる人々 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 3列レイアウト内の画像スタイル */
        .image-wrapper-three-col {
            /* カラム幅いっぱいに広げる */
            width: 100%; 
            margin-left: auto;
            margin-right: auto;
        }
        .image-wrapper-three-col img {
            width: 100%; 
            height: auto;
            border: 1px solid #ccc;
        }

        /* ▼▼▼ ここから追加 ▼▼▼ */
        /* 2枚目の画像を小さくするためのスタイル */
        .image-wrapper-small {
            /* 面積を約1/4にするため、幅を50%に設定 */
            width: 50%; 
            /* カラム内で中央に配置 */
            margin-left: auto;
            margin-right: auto;
        }
        /* ▲▲▲ ここまで追加 ▲▲▲ */
    </style>
</head>
<body>
    
    <?php include 'jh-menu.php'; ?>

    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>４．川と生きる人々</h1>
            
            <div class="content-row">
                
                <div class="text-column">
                    <p style="font-size: 1.1em; font-weight: bold;">
                        ● 水上の安全は、舟運に
                        関わる人々の共通の願い
                    </p>
                    <br>
                    <p style="font-size: 1.1em;">
                        →安全祈願
                        （住吉神社や船絵馬）
                    </p>
                </div>

                <div class="text-column">
                    <div class="image-wrapper-three-col">
                        <img src="img/pwp6.jpg" alt="住吉大明神織">
                        <figcaption style="text-align: center; font-size: 0.9em;">
                            住吉大明神織 文化13年（1816）<br>北上市立博物館蔵
                        </figcaption>
                    </div>
                </div>

                <div class="text-column">
                    <div class="image-wrapper-three-col image-wrapper-small">
                        <img src="img/pwp6_2.jpg" alt="住吉神社">
                        </div>
                </div>

            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p04_16.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 1 -</span>
            <a href="jh-p05_02.php" class="page-nav-button">次のページへ →</a>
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