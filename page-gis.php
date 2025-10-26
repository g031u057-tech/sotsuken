<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1. 地理情報システムとは - 学習支援システム</title>
    <style>
        /* (CSS部分は変更なしのため省略) */
        body, html { margin: 0; padding: 0; height: 100%; font-family: 'Helvetica Neue', Arial, 'Hirino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif; }
        #hamburger-btn { position: fixed; top: 15px; left: 15px; z-index: 1001; width: 40px; height: 40px; background: white; border: 1px solid #ccc; border-radius: 5px; cursor: pointer; padding: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        #hamburger-btn span { display: block; width: 100%; height: 3px; background: #333; margin: 4px 0; transition: all 0.3s; }
        #hamburger-btn.active span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        #hamburger-btn.active span:nth-child(2) { opacity: 0; }
        #hamburger-btn.active span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
        .sidebar { position: fixed; top: 0; left: 0; height: 100%; width: 450px; background-color: #f4f4f9; z-index: 1000; transform: translateX(-100%); transition: transform 0.4s ease-in-out; box-shadow: 2px 0 10px rgba(0,0,0,0.1); border-right: 1px solid #ccc; }
        .sidebar.show { transform: translateX(0); }
        .content-panel { padding: 20px; height: 100%; overflow-y: auto; }
        .content-panel header h1 { font-size: 1.5em; }
        .cp_navi .back-button { margin-bottom: 20px; text-align: center; }
        .content-panel .em { font-size: 0.9em; color: #555; border-bottom: 1px solid #ddd; padding-bottom: 15px; }
        .cp_navi ul { list-style-type: none; padding: 0; }
        .cp_navi li a { display: block; padding: 12px 15px; margin: 5px 0; background: #e0e0e0; color: #333; text-decoration: none; border-radius: 4px; }
        .cp_navi li a:hover { background: #c0c0c0; }
        .content-page-container { max-width: 1000px; margin: 20px auto; padding: 20px 40px; background: #fff; border: 1px solid #ddd; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); }
        .back-button { display: inline-block; padding: 8px 15px; background: #f0f0f0; color: #333; text-decoration: none; border-radius: 5px; margin-bottom: 15px; }
        .content-body h1 { font-size: 1.8em; }
        .content-body h2 { color: #333; }
        .content-body p { line-height: 1.8; font-size: 1.1em; }
        .example-box { background: #f9f9f9; border: 1px solid #ddd; padding: 15px; margin-top: 15px; border-radius: 5px; }
        .content-body figure { margin: 20px 0; text-align: center; }
        .content-body img { max-width: 100%; height: auto; border: 1px solid #ccc; }
        .content-body figcaption { font-size: 0.9em; color: #666; margin-top: 5px; }
        .content-row { display: flex; gap: 20px; }
        .text-column { flex: 1; }
        .supplement { margin-top: 30px; padding: 15px; background: #e6f3ff; border-left: 5px solid #005a9c; }
        .content-page-container.with-fixed-menu { margin-top: 0; padding-top: 70px; }
    </style>
</head>
<body>
    
    <button id="hamburger-btn">
        <span></span>
        <span></span>
        <span></span>
    </button>

    <div class="sidebar">
        <div class="content-panel">
            <header>
                <h1>GIS学習メニュー</h1>
            </header>
            <nav class="cp_navi">
                <a href="index.php" class="back-button">← モード選択に戻る</a>
                <p class="em">高校「地理総合」対応</p>
                <ul>
                    <li><a href="page-gis.php">1. 地理情報システムとは</a></li>
                    <li><a href="page-model.php">2. GISで扱うデータモデルと分析手法</a></li>
                    <li><a href="page-tools.php">3. 簡易GISツール</a></li>
                </ul>
            </nav>
        </div>
    </div>
    <div class="content-page-container with-fixed-menu">
        <main class="content-body">
            <h1>1. 地理情報システムとは (GIS)</h1>
            <h2>G空間情報（地理空間情報）とは</h2>
            <p>
                2007年に「地理空間情報活用推進基本法」が成立し、G空間情報（地理空間情報）の活用が推進されています。G空間情報は、以下の2つの情報から構成されます。
            </p>
            <div class="example-box">
                <ol>
                    <li>空間上の特定の地点又は区域の位置を示す情報（位置情報）</li>
                    <li>上記の位置情報に関連付けられた、様々な情報</li>
                </ol>
            </div>
            <figure style="margin-top: 30px;">
                <img src="img/gis_g_space.png" alt="G空間情報とGISの関係を示した図">
                <figcaption>出典：国土交通省「GISとは」</figcaption>
            </figure>
            <div class="content-row" style="margin-top: 30px;">
                <div class="text-column">
                    <h3>地理情報システム (GIS)</h3>
                    <p>G空間情報をコンピュータ上でデータベース化し、それを検索・分析・表示できるようにした仕組みです。様々な空間データを種類（レイヤー）毎に分けて記録し、これを基盤地図（背景図）に重ね合わせて、データの検索やデータ間の関連性分析を行います。</p>
                </div>
                <div class="text-column">
                    <h3>衛星測位システム (GNSS)</h3>
                    <p>GPSや日本の「みちびき」などがこれにあたります。人工衛星からの電波を利用して、現在位置を正確に知ることができます。これにより、精度の高い位置情報（G空間情報）の取得が可能になります。</p>
                </div>
            </div>
            <div class="supplement">
                <p>GISとGNSSの技術を組み合わせることで、G空間情報を高度に活用し、国土の整備・保全、防災、行政の効率化、新産業の創出など、安全で豊かな社会の実現に貢献することが期待されています。</p>
            </div>
        </main>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script>
        /* ===== ハンバーガーメニューの処理 ===== */
        $('#hamburger-btn').on('click', function() {
            $(this).toggleClass('active');
            $('.sidebar').toggleClass('show');
        });
    </script>
</body>
</html>