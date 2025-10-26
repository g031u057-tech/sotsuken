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
        
        /* 横並びにする各画像の"いれもの" */
        .image-item {
            /* 幅を40%に設定 */
            width: 40%; 
            min-width: 0; 
        }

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
            
            <div class="text-section" style="text-align: center;">
                <h2>御蔵 (おくら)</h2>
                <p style="font-size: 1.1em;">
                   ● 3万俵程度の収蔵能力 
                </p>
            </div>

            <div class="image-flex-container">
                
                <div class="image-item">
                    <img src="img/pwp5_11.jpg" alt="御蔵（模型）">
                    <figcaption style="text-align: center; font-size: 0.9em;">
                        御蔵（模型より） 
                    </figcaption>
                </div>
                
                <div class="image-item">
                    <img src="img/pwp5_12.jpg" alt="米俵">
                    <figcaption style="text-align: center; font-size: 0.9em;">
                        参考資料 米俵 
                    </figcaption>
                </div>

            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p04_12.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 13 -</span> <a href="jh-p04_14.php" class="page-nav-button">次のページへ →</a> </footer>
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