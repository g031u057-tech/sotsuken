<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>まとめ - 学習支援システム</title>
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
            <h1>まとめ</h1>
            
            <div class="text-section" style="text-align: center;">
                <h2 style="font-size: 1.2em;">
                    米を主とした物流の大動脈<br>
                    → 黒沢尻は集散拠点
                </h2>
            </div>

            <div class="image-wrapper-large-center">
                
                <img src="img/pwp9.jpg" alt="北上市周辺の航空写真">
                
            </div>

        </main>
        
        <footer class="textbook-footer">
            <a href="jh-p06-research.php" class="page-nav-button">← 前のページへ</a>
            <span class="page-number">- 1 -</span> <a href="jh-top.php" class="page-nav-button">単元一覧へ戻る</a>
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