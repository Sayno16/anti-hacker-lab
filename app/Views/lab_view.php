<!DOCTYPE html>
<html>
<head>
    <title>Anti-Hacker Lab</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            background:#06111f;
            font-family:Arial, Helvetica, sans-serif;
            color:white;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .container{
            width:100%;
            max-width:900px;
        }

        .main-box{
            background:#0d1d33;
            border:2px solid #00c3ff;
            border-radius:20px;
            padding:50px;
            box-shadow:0 0 30px rgba(0,195,255,0.25);
        }

        .title{
            text-align:center;
            margin-bottom:40px;
        }

        .title h1{
            font-size:60px;
            color:#00c3ff;
            text-shadow:0 0 20px #00c3ff;
            margin-bottom:15px;
        }

        .title p{
            color:#9bb8d3;
            font-size:20px;
        }

        .testing-title{
            font-size:32px;
            color:#00ff99;
            margin-bottom:25px;
        }

        form{
            margin-bottom:35px;
        }

        input[type=text]{
            width:100%;
            padding:18px;
            font-size:18px;
            border:none;
            outline:none;
            border-radius:12px;
            background:#08111d;
            color:white;
            border:2px solid #12385a;
            margin-bottom:20px;
            transition:0.3s;
        }

        input[type=text]:focus{
            border-color:#00c3ff;
            box-shadow:0 0 12px #00c3ff;
        }

        button{
            background:#00c3ff;
            color:black;
            border:none;
            padding:16px 35px;
            font-size:18px;
            font-weight:bold;
            border-radius:12px;
            cursor:pointer;
            transition:0.3s;
        }

        button:hover{
            background:#00e1ff;
            transform:scale(1.05);
        }

        .result-box{
            background:#08111d;
            border-left:5px solid #00ff99;
            padding:25px;
            border-radius:12px;
            margin-top:20px;
        }

        .result-box h2{
            color:#00ff99;
            margin-bottom:15px;
        }

        .footer{
            margin-top:40px;
            text-align:center;
            color:#7f9bb3;
            font-size:15px;
        }

        .info{
            margin-top:25px;
            background:#101b2c;
            border:1px solid #1e3955;
            border-radius:12px;
            padding:20px;
            line-height:1.8;
            color:#b8d2e8;
        }

        code{
            color:#00ff99;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="main-box">

        <div class="title">

            <h1>The Anti-Hacker Lab</h1>

            <p>
                CodeIgniter 4 XSS & CSRF Security Demonstration
            </p>

        </div>

        <div class="testing-title">
            XSS & CSRF Testing Area
        </div>

        <form method="post">

            <?= csrf_field() ?>

            <input
                type="text"
                name="username"
                placeholder="Try: <script>alert('Hacked')</script>"
            >

            <button type="submit">
                Submit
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

        <div class="info">

            <b>How to Test:</b>

            <br><br>

            • Type:
            <code>&lt;b&gt;John&lt;/b&gt;</code>

            <br>

            • Type:
            <code>&lt;script&gt;alert('Hacked')&lt;/script&gt;</code>

            <br><br>

            If the text displays literally and no popup appears,
            the application is protected against XSS attacks.

            <br><br>

            To test CSRF protection, temporarily remove:
            <code>csrf_field()</code>

            then submit the form again.
            The system should return:
            <code>403 Forbidden</code>

        </div>

        <div class="footer">

            Secure Coding Laboratory • CodeIgniter 4 • Cybersecurity Activity

        </div>

    </div>

</div>

</body>
</html>