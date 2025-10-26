<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>４．川と生きる人々 - 学習支援システム</title>
    <link rel="stylesheet" href="style.css">
    
    <style>
        /* 画像とキャプションをまとめる "いれもの" のスタイル */
        .image-wrapper-large-center {
            /* ページ幅の80%を使い、中央に配置 */
            width: 80%; 
            /* 左右は自動で中央揃え、上下に余白 */
            margin: 20px auto; 
        }
        /* "いれもの" の中の画像 */
        .image-wrapper-large-center img {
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
            
            <div class="image-wrapper-large-center">
                
                <img src="img/pwp6_3.jpg" alt="船絵馬">
                
                <figcaption style="text-align: center; font-size: 0.9em; margin-top: 5px;">
                    鬼柳八幡神社蔵 文政9年（1826） 北上市指定文化財
                </figcaption>
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p05.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 2 -</span> <a href="jh-p05_03.php" class="page-nav-button">次のページへ →</a> </footer>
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