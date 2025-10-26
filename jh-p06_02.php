<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>５．古文書でみる諸相 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper-large-center {
            /* ▼▼▼ 幅を 80% から 40% に変更 ▼▼▼ */
            width: 40%; 
            /* ▲▲▲ 修正 ▲▲▲ */
            margin: 20px auto; 
        }
        /* "いれもの" の中の画像 */
        .image-wrapper-large-center img {
            width: 100%; 
            height: auto;
            border: 1px solid #ccc;
            margin-bottom: 15px; 
        }
    </style>
</head>
<body>
    
    <?php include 'jh-menu.php'; ?>

    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>５．古文書でみる諸相</h1>
            
            <div class="image-wrapper-large-center">
                
                <img src="img/pwp7_2.jpg" alt="日形村の北上川">
                
                <img src="img/pwp7_3.jpg" alt="清五郎の墓碑（広角）">
                
                <img src="img/pwp7_4.jpg" alt="清五郎の墓碑（接写）">

                <figcaption style="text-align: center; font-size: 0.9em; margin-top: 5px;">
                    清五郎の墓碑と日形村の北上川
                </figcaption>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p06.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 2 -</span> <a href="jh-p06_03.php" class="page-nav-button">次のページへ →</a> </footer>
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