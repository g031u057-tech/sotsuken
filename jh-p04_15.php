<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>３．盛岡藩の藩米輸送と黒沢尻川岸 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper {
            /* 右カラム (map-column) の幅いっぱいに広げる */
            width: 80%; 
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
            <h1>３．盛岡藩の藩米輸送と黒沢尻川岸</h1>
            
            <div class="content-row">
                <div class="text-column">
                    <h2>御船繕所 (おふねつくろいしょ)</h2>
                    <p style="font-size: 1.1em;">
                        ●安永7年（1778）「黒沢尻御開所御定目」には...
                    </p>
                    <ul style="font-size: 1.1em; list-style-type: '＊'; padding-left: 2em;">
                        <li>
                            御船大工27名<br>
                            （内訳）盛岡14、花巻4、黒岩村4、黒沢尻5
                        </li>
                    </ul>
                </div>

                <div class="map-column">
                    <div class="image-wrapper">
                        <img src="img/pwp5_14.jpg" alt="御船繕所（模型）">
                        <figcaption style="text-align: center; font-size: 0.9em;">御船繕所（模型より）</figcaption>
                    </div>
                </div>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p04_14.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 15 -</span> <a href="jh-p04_16.php" class="page-nav-button">次のページへ →</a> </footer>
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