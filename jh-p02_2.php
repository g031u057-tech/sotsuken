<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>１．江戸時代の水運 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像を横並びにするためのコンテナ */
        .image-flex-container {
            display: flex;
            gap: 10px; /* 画像の間のスペース */
            align-items: flex-start; /* 画像の上端を揃える */
            justify-content: center; /* コンテナの中身を中央揃えにします */
        }
        
        /* 横並びにする各画像の"いれもの" */
        .image-item {
            /* "いれもの"自体に幅を持たせます (ご希望の40%に設定) */
            width: 40%; 
            min-width: 0; 
        }

        /* "いれもの"の中の画像 */
        .image-item img {
            /* "いれもの" (image-item) の幅いっぱいに広げます */
            width: 100%; 
            /* 高さは自動にして、画像の比率を保ちます */
            height: auto; 
            border: 1px solid #ccc;
        }
    </style>
    </head>
<body>
    
    <?php include 'jh-menu.php'; ?>

    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>１．江戸時代の水運（東日本）</h1>
            
            <div class="image-flex-container" style="margin-top: 20px;">
                
                <div class="image-item">
                    <img src="img/pwp3.jpg" alt="江戸時代の水運（東日本）">
                    <figcaption style="text-align: center; font-size: 0.9em;">東日本の航路図</figcaption>
                </div>
                
                <div class="image-item">
                    <img src="img/pwp3_2.jpg" alt="東北地方の拡大図">
                    <figcaption style="text-align: center; font-size: 0.9em;">東北地方の拡大図</figcaption>
                </div>

            </div>
            </main>
        
        <footer class="textbook-footer">
            <a href="jh-p02.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 2 -</span>
            <a href="jh-p03.php" class="page-nav-button">次のページへ →</a>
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