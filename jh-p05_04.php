<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>４．川と生きる人々 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper {
            /* 右カラムの幅の80%を使い、中央に配置 */
            width: 80%; 
            margin-left: auto;
            margin-right: auto;
            /* 縦に並ぶ画像間のスペース */
            margin-bottom: 20px; 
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
            <h1>４．川と生きる人々</h1>
            
            <div class="content-row">
                <div class="text-column">
                    <p style="font-size: 1.1em; font-weight: bold;">
                        ● あちこちに存在する浅瀬や渦巻、堆積する土砂
                    </p>
                    <br>
                    <p style="font-size: 1.1em;">
                        → 航路維持に苦心
                    </p>
                </div>

                <div class="map-column">
                    
                    <div class="image-wrapper">
                        <img src="img/pwp6_6.jpg" alt="現在の北上川">
                    </div>

                    <div class="image-wrapper">
                        <img src="img/pwp6_7.jpg" alt="北上川開之航路図">
                        <figcaption style="text-align: center; font-size: 0.9em;">
                            北上川開之航路図 岩手県立図書館蔵
                        </figcaption>
                    </div>

                </div>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p05_03.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 4 -</span> <a href="jh_p06.php" class="page-nav-button">次のページへ →</a> </footer>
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