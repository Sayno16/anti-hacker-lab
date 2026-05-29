<!DOCTYPE html>
<html>
<head>
    <title>Anti-Hacker Lab</title>

    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Orbitron', sans-serif;
            background:
                radial-gradient(circle at top left,#12233f,#050b14 45%),
                radial-gradient(circle at bottom right,#001a2d,#050b14 40%);
            min-height:100vh;
            overflow-x:hidden;
            color:white;
            padding:40px;
        }

        .bg-grid{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            height:100%;
            background-image:
                linear-gradient(rgba(0,255,255,0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0,255,255,0.05) 1px, transparent 1px);
            background-size:40px 40px;
            z-index:-1;
        }

        .container{
            max-width:1100px;
            margin:auto;
        }

        .hero{
            text-align:center;
            margin-bottom:50px;
            animation:fadeIn 1s ease;
        }

        .hero h1{
            font-size:72px;
            color:#00e5ff;
            text-shadow:
                0 0 10px #00e5ff,
                0 0 30px #00e5ff,
                0 0 60px #00e5ff;
            margin-bottom:20px;
        }

        .hero p{
            font-size:20px;
            color:#9dd6ff;
            letter-spacing:2px;
        }

        .main-panel{
            background:rgba(8,18,32,0.85);
            border:1px solid rgba(0,229,255,0.4);
            border-radius:25px;
            padding:50px;
            backdrop-filter:blur(12px);
            box-shadow:
                0 0 20px rgba(0,229,255,0.15),
                inset 0 0 25px rgba(0,229,255,0.05);
            animation:slideUp 1s ease;
        }

        .section-title{
            font-size:34px;
            color:#00ffcc;
            margin-bottom:30px;
            display:flex;
            align-items:center;
            gap:15px;
        }

        .section-title::before{
            content:'⚡';
            font-size:40px;
        }

        .form-group{
            position:relative;
            margin-bottom:25px;
        }

        input[type=text]{
            width:100%;
            background:#08111f;
            border:2px solid rgba(0,229,255,0.2);
            padding:22px;
            border-radius:18px;
            color:white;
            font-size:18px;
            transition:0.4s;
            outline:none;
        }

        input[type=text]:focus{
            border-color:#00e5ff;
            box-shadow:
                0 0 15px rgba(0,229,255,0.5),
                inset 0 0 10px rgba(0,229,255,0.15);
            transform:scale(1.01);
        }

        input[type=text]::placeholder{
            color:#5c88a8;
        }

        .btn{
            background:linear-gradient(135deg,#00e5ff,#00ff99);
            border:none;
            padding:18px 40px;
            color:#021018;
            font-size:18px;
            font-weight:bold;
            border-radius:16px;
            cursor:pointer;
            transition:0.3s;
            box-shadow:0 0 15px rgba(0,255,170,0.3);
        }

        .btn:hover{
            transform:translateY(-4px) scale(1.03);
            box-shadow:
                0 0 20px rgba(0,255,170,0.6),
                0 0 40px rgba(0,229,255,0.4);
        }

        .result-box{
            margin-top:35px;
            background:rgba(0,255,170,0.06);
            border:1px solid rgba(0,255,170,0.3);
            border-left:6px solid #00ff99;
            padding:30px;
            border-radius:18px;
            animation:fadeIn 0.6s ease;
        }

        .result-box h2{
            color:#00ff99;
            margin-bottom:18px;
            font-size:28px;
        }

        .guide{
            margin-top:35px;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:25px;
        }

        .guide-card{
            background:rgba(255,255,255,0.03);
            border:1px solid rgba(0,229,255,0.15);
            border-radius:18px;
            padding:25px;
            transition:0.3s;
        }

        .guide-card:hover{
            transform:translateY(-5px);
            border-color:#00e5ff;
            box-shadow:0 0 20px rgba(0,229,255,0.15);
        }

        .guide-card h3{
            color:#00e5ff;
            margin-bottom:15px;
            font-size:24px;
        }

        .guide-card p{
            color:#b7d4ea;
            line-height:1.8;
            font-size:15px;
        }

        code{
            color:#00ff99;
            background:#08111f;
            padding:4px 8px;
            border-radius:8px;
        }

        .footer{
            text-align:center;
            margin-top:45px;
            color:#6f97b5;
            font-size:14px;
            letter-spacing:1px;
        }

        @keyframes fadeIn{
            from{
                opacity:0;
                transform:translateY(20px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @keyframes slideUp{
            from{
                opacity:0;
                transform:translateY(40px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }

        @media(max-width:768px){

            .hero h1{
                font-size:48px;
            }

            .guide{
                grid-template-columns:1fr;
            }

            .main-panel{
                padding:30px;
            }

        }

    </style>

</head>
<body>

<div class="bg-grid"></div>

<div class="container">

    <div class="hero">

        <h1>ANTI-HACKER LAB</h1>

        <p>
            Advanced XSS & CSRF Security Simulation • CodeIgniter 4
        </p>

    </div>

    <div class="main-panel">

        <div class="section-title">
            Security Testing Console
        </div>

        <form method="post">

            <?= csrf_field() ?>

            <div class="form-group">

                <input
                    type="text"
                    name="username"
                    placeholder="Inject payload here..."
                >

            </div>

            <button type="submit" class="btn">
                Run Security Test
            </button>

        </form>

        <?php

        if(isset($_POST['username']))
        {
            $user_input = $_POST['username'];

            echo "<div class='result-box'>";

            echo "<h2>XSS Test Result</h2>";

            echo esc($user_input);

            echo "</div>";
        }

        ?>

        <div class="guide">

            <div class="guide-card">

                <h3>XSS Test</h3>

                <p>
                    Try:
                    <br><br>

                    <code>&lt;script&gt;alert('Hacked')&lt;/script&gt;</code>

                    <br><br>

                    If no popup appears, the application is protected using
                    <code>esc()</code>.
                </p>

            </div>

            <div class="guide-card">

                <h3>CSRF Test</h3>

                <p>
                    Temporarily remove
                    <code>csrf_field()</code>
                    from the form and submit again.

                    <br><br>

                    The application should return:
                    <code>403 Forbidden</code>
                </p>

            </div>

        </div>

        <div class="footer">

            CYBERSECURITY LABORATORY • SECURE WEB APPLICATION TESTING

        </div>

    </div>

</div>

</body>
</html>