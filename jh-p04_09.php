<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>３．盛岡藩の藩米輸送と黒沢尻川岸 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像を横並びにするためのコンテナ */
        .image-flex-container {
            display: flex;
            gap: 15px; /* 画像の間のスペース */
            align-items: flex-start; /* 画像の上端を揃える */
            justify-content: center; /* コンテナの中身を中央揃えにします */
            margin-top: 20px;
        }
        
        /* ▼▼▼ ここを修正 ▼▼▼ */
        /* 横並びにする各画像の"いれもの" */
        .image-item {
            /* 幅を 45% から 40% に変更 */
            width: 40%; 
            min-width: 0; 
        }
        /* ▲▲▲ 修正完了 ▲▲▲ */

        /* "いれもの"の中の画像 */
        .image-item img {
            width: 100%; /* "いれもの" の幅いっぱいに広げる */
            height: auto; 
            border: 1px solid #ccc;
        }
    </style>
    </head>
<body>
    
    <?php include 'jh-menu.php'; ?>

    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>３．盛岡藩の藩米輸送と黒沢尻川岸</h1>
            
            <div class="image-flex-container">
                
                <div class="image-item">
                    <img src="img/pwp5_7.jpg" alt="りくつ炉">
                    <figcaption style="text-align: center; font-size: 0.9em;">
                        りくつ炉<br>北上市立博物館に展示中
                    </figcaption>
                </div>
                
                <div class="image-item">
                    <img src="img/pwp5_8.jpg" alt="為御登穀川通手形">
                    <figcaption style="text-align: center; font-size: 0.9em;">
                        文化3年（1806）為御登穀川通手形<br>北上市立中央図書館所蔵
                    </figcaption>
                </div>

            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p04_08.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 9 -</span> <a href="jh-p04_10.php" class="page-nav-button">次のページへ →</a> </footer>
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