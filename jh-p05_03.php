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
            width: 100%; 
            margin-left: auto;
            margin-right: auto;
        }
        .image-wrapper-three-col img {
            width: 100%; 
            height: auto;
            border: 1px solid #ccc;
        }

        /* ▼▼▼ CSSをここに追加 ▼▼▼ */
        /* 画像を小さくするためのスタイル */
        .image-wrapper-small {
            /* 幅をカラムの50%（半分）に設定 */
            width: 50%; 
            /* カラム内で中央に配置 */
            margin-left: auto;
            margin-right: auto;
        }
        /* ▲▲▲ CSSを追加 ▲▲▲ */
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
                        ● たいへんな労働<br>（危険と隣合せ）
                    </p>
                    <hr>
                    <p style="font-size: 0.9em;">
                        <b>ひこ綱（上）</b><br>
                        <b>肩の部分（中）肩あて（下）</b><br>
                        北上市立博物館に展示中
                    </p>
                </div>

                <div class="text-column">
                    <div class="image-wrapper-three-col">
                        <img src="img/pwp6_4.jpg" alt="復元した「天神丸」を引く人々">
                        <figcaption style="text-align: center; font-size: 0.9em;">
                            復元した「天神丸」を引く人々<br>
                            昭和62年（1987）<br>
                            『甦る開 復元建造報告書』より転載
                        </figcaption>
                    </div>
                </div>

                <div class="text-column">
                    <div class="image-wrapper-three-col image-wrapper-small">
                        <img src="img/pwp6_5.jpg" alt="ひこ綱、肩の部分、肩あて">
                        <figcaption style="text-align: center; font-size: 0.9em;">
                            （上）ひこ綱<br>
                            （中）肩の部分<br>
                            （下）肩あて
                        </figcaption>
                    </div>
                </div>

            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p05_02.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 3 -</span>
            <a href="jh-p05_04.php" class="page-nav-button">次のページへ →</a>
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