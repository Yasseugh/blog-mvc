<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title><?= $titre ?></title>

    <style>
        /* RESET */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Inter", "Segoe UI", sans-serif;
        }

        body {
            background: linear-gradient(135deg, #eceff4, #f4f5f7);
            padding: 40px 0;
            color: #333;
        }

        /* CONTAINER PRINCIPAL */
        #global {
            width: 900px;
            margin: auto;
            background: #fff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.08);
            animation: fadeIn 0.5s ease;
        }

        /* ANIMATION LÉGÈRE */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* HEADER */
        header {
            text-align: center;
            padding-bottom: 25px;
            border-bottom: 1px solid #e6e6e6;
        }

        #titreBlog {
            font-size: 40px;
            font-weight: 700;
            color: #222;
            letter-spacing: -1px;
            transition: 0.3s ease;
        }

        header p {
            margin-top: 8px;
            font-size: 16px;
            color: #555;
        }

        a {
            text-decoration: none;
        }

        a:hover #titreBlog {
            color: #0066ff;
            transform: scale(1.03);
        }

        /* CONTENU */
        #contenu {
            margin-top: 35px;
        }

        article {
            padding: 25px 0;
        }

        .titreBillet {
            font-size: 29px;
            font-weight: 600;
            color: #1a1a1a;
            margin-bottom: 6px;
        }

        time {
            color: #888;
            font-size: 14px;
        }

        p {
            margin-top: 12px;
            line-height: 1.8;
            font-size: 17px;
            color: #444;
        }

        /* SÉPARATEUR */
        hr {
            border: none;
            border-top: 1px solid #e2e2e2;
            margin: 30px 0;
        }

        /* FOOTER */
        footer {
            margin-top: 35px;
            text-align: center;
            padding-top: 20px;
            border-top: 1px solid #e6e6e6;
            font-size: 15px;
            color: #666;
        }
    </style>

</head>

<body>
<div id="global">

    <header>
        <a href="index.php"><h1 id="titreBlog">Mon Blog</h1></a>
        <p>Je vous souhaite la bienvenue sur ce modeste blog.</p>
    </header>

    <div id="contenu">
        <?= $contenu ?>
    </div>

    <footer>
        Blog réalisé avec PHP, HTML5 et CSS.
    </footer>

</div>
</body>
</html>


