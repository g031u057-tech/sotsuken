<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>3. 簡易GISツール - 学習支援システム</title>
    <style>
        /* CSSはここに全て含まれています */
        body, html { margin: 0; padding: 0; height: 100%; font-family: 'Helvetica Neue', Arial, 'Hirino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif; }
        /* ハンバーガーメニューボタン */
        #hamburger-btn { position: fixed; top: 15px; left: 15px; z-index: 1001; width: 40px; height: 40px; background: white; border: 1px solid #ccc; border-radius: 5px; cursor: pointer; padding: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        #hamburger-btn span { display: block; width: 100%; height: 3px; background: #333; margin: 4px 0; transition: all 0.3s; }
        #hamburger-btn.active span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
        #hamburger-btn.active span:nth-child(2) { opacity: 0; }
        #hamburger-btn.active span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }
        /* スライド式サイドバー */
        .sidebar { position: fixed; top: 0; left: 0; height: 100%; width: 450px; background-color: #f4f4f9; z-index: 1000; transform: translateX(-100%); transition: transform 0.4s ease-in-out; box-shadow: 2px 0 10px rgba(0,0,0,0.1); border-right: 1px solid #ccc; }
        .sidebar.show { transform: translateX(0); }
        .content-panel { padding: 20px; height: 100%; overflow-y: auto; }
        .content-panel header h1 { font-size: 1.5em; }
        .cp_navi .back-button { margin-bottom: 20px; text-align: center; }
        .content-panel .em { font-size: 0.9em; color: #555; border-bottom: 1px solid #ddd; padding-bottom: 15px; }
        .cp_navi ul { list-style-type: none; padding: 0; }
        .cp_navi li a { display: block; padding: 12px 15px; margin: 5px 0; background: #e0e0e0; color: #333; text-decoration: none; border-radius: 4px; }
        .cp_navi li a:hover { background: #c0c0c0; }
        /* コンテンツページのスタイル */
        .content-page-container { max-width: 1000px; margin: 20px auto; padding: 20px 40px; background: #fff; border-radius: 8px; }
        .back-button { display: inline-block; padding: 8px 15px; background: #f0f0f0; color: #333; text-decoration: none; border-radius: 5px; margin-bottom: 15px; }
        .content-body h1 { font-size: 1.8em; }
        .content-body h2 { color: #333; }
        .content-body p { line-height: 1.8; font-size: 1.1em; }
        .unit-card { border: 1px solid #ddd; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        .supplement { margin-top: 30px; padding: 15px; background: #e6f3ff; border-left: 5px solid #005a9c; }
        .content-page-container.with-fixed-menu { margin-top: 0; padding-top: 70px; }
    </style>
</head>
<body>

    <button id="hamburger-btn"><span></span><span></span><span></span></button>
    <div class="sidebar">
        <div class="content-panel">
            <header><h1>GIS学習メニュー</h1></header>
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
            <h1>3. 簡易GISツール</h1>
            <p>
                インターネット環境のもとで利用する簡易型のGISで、**WebGIS**とも呼ばれます。特別なソフトをインストールしなくても、Webブラウザ上で誰でも利用できるのが特徴です。
            </p>
            <div class="supplement">
                <h2>国が無償で提供するサイト（ツール）</h2>
                <div class="unit-card" style="margin-top: 15px;">
                    <h3>地理院地図</h3>
                    <p>
                        <strong>提供：</strong>国土地理院<br>
                        <strong>URL：</strong><a href="https://maps.gsi.go.jp/" target="_blank" rel="noopener noreferrer">https://maps.gsi.go.jp/</a><br>
                        デジタル地図に加えて、地理教育（土地の成り立ち）や防災教育（ハザードマップや震災遺構など）全般に役立つ多様な情報が提供されています。
                    </p>
                </div>
                <div class="unit-card">
                    <h3>RESAS（地域経済分析システム）</h3>
                    <p>
                        <strong>提供：</strong>内閣府<br>
                        <strong>URL：</strong><a href="https://resas.go.jp/" target="_blank" rel="noopener noreferrer">https://resas.go.jp/</a><br>
                        地域経済に関する官民の様々なデータを、地図やグラフ等で分かりやすく「見える化」する統計GISです。
                    </p>
                </div>
                <div class="unit-card">
                    <h3>jSTAT MAP</h3>
                    <p>
                        <strong>提供：</strong>総務省<br>
                        <strong>URL：</strong><a href="https://jstatmap.e-stat.go.jp/" target="_blank" rel="noopener noreferrer">https://jstatmap.e-stat.go.jp/</a><br>
                        国の統計データを地図上に表示し、分析することができる統計GISです。
                    </p>
                </div>
            </div>
            <div class="supplement">
                <h2>県や市町村が提供する地域住民向けサイト</h2>
                <div class="unit-card" style="margin-top: 15px;">
                    <h3>いわてデジタルマップ</h3>
                    <p>
                        <strong>提供：</strong>岩手県<br>
                        <strong>URL：</strong><a href="https://www.sonicweb-asp.jp/iwate" target="_blank" rel="noopener noreferrer">https://www.sonicweb-asp.jp/iwate</a><br>
                        岩手県内の様々な情報を地図上で閲覧できるサイトです。
                    </p>
                </div>
            </div>
        </main>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script>
        // ハンバーガーメニューの処理
        $('#hamburger-btn').on('click', function() {
            $(this).toggleClass('active');
            $('.sidebar').toggleClass('show');
        });
    </script>
</body>
</html>