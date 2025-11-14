<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IBM iNotes - Login</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f5f5f5;
            min-height: 100vh;
        }

        header {
            background-color: #101111ff;
            color: white;
            padding: 12px 16px;
            border-bottom: 4px solid #008abf; /* garis biru agak tebal */
            margin: 0; /* pastikan gak ada jarak luar */
        }


        header h1 {
            font-size: 18px;
            font-weight: normal;
        }

        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 15px;
            position: relative;
        }

        .login-box {
            background-color: white;
            border: 1px solid #ccc;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 32px; 
            /* width: 100%; */
            width: 540px;
            margin: 0 16px;
            position: relative;
            margin-top: 20px;
        }

        .login-header {
            margin-bottom: 24px;
            margin-left: 20px;
        }

        .login-header h2 {
            font-size: 22px;
            color: #4a4a4a;
            font-weight: normal;
            margin-bottom: 4px;
            /* margin-left: 20px; */
        }

        .login-header p {
            font-size: 22px;
            color: #4a4a4a;
            font-weight: normal;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            color: #4a4a4a;
            margin-bottom: 4px;
            margin-left: 20px;
        }

        input[type="text"],
        input[type="password"] {
            width: 50%;
            /* padding: 6px 8px; */
            margin-left: 20px;
            border: 1px solid #999;
            font-size: 13px;
            font-family: Arial, Helvetica, sans-serif;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            outline: 2px solid #0066cc;
            outline-offset: 0;
        }

        .form-footer {
            display: flex;
            align-items: center;
            justify-content: flex-start;
            margin-top: 24px;
        }

        .btn-login {
            /* padding: 6px 16px; */
            padding-left: 6px;
            padding-right: 6px;
            margin-left: 20px;
            margin-top: -15px;
            border: 2px solid #999;
            background-color: #f0f0f0;
            color: #333;
            font-size: 10px;
            cursor: pointer;
            font-family: Arial, Helvetica, sans-serif;
        }

        .btn-login:hover {
            background-color: #e5e5e5;
        }

        .btn-login:active {
            background-color: #d5d5d5;
        }

        /* ✅ Logo IBM terpisah dan bisa diatur bebas */
        .ibm-logo {
            position: absolute;
            bottom: -10px; /* jarak dari bawah kotak login */
            margin-left: 380px;
            width: 80px;
            height: auto;
            opacity: 0.9;
        }

        .license-text {
            margin-top: 5px;
            font-size: 10px;
            color: #666;
            line-height: 1.3;
            /* text-align: justify; */
            max-width: 960px;
            margin-left: 420px;
            margin-right: 420px;
            text-align: left;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .login-box {
                padding: 24px;
            }

            .login-header h2 {
                font-size: 20px;
            }

            .login-header p {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>IBM iNotes</h1>
    </header>

    <div class="container">
        <div class="login-box">
            <div class="login-header">
                <h2>Welcome to IBM iNotes</h2>
                <p>Social Edition</p>
            </div>

            <form id="loginForm" method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label for="username">User name:</label>
                    <input type="text" id="username" name="username" required>
                </div>

                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn-login">Log In</button>
                </div>
            </form>



            <!-- ✅ Logo IBM terpisah dari tombol -->
            <img src="{{ asset('img/ibm.png') }}" alt="IBM Logo" class="ibm-logo">
        </div>
    </div>

    <div class="license-text">
        <p>
            Licensed Materials - Property of IBM Corp. L-GHUS-968PRV © Copyright 1985, 2013 IBM Corporation and by other(s). 
            IBM, the IBM logo, Lotus, iNotes and Notes are trademarks of IBM Corporation, registered in many jurisdictions worldwide. 
            Java and all Java-based trademarks and logos are trademarks or registered trademarks of Oracle and/or its affiliates. 
            This Program is licensed under the terms of the license agreement accompanying the Program. 
            This license agreement may be either located in a Program directory folder or library identified as "License" or "Non_IBM_License", 
            if applicable, or provided as a printed license agreement. Please read this agreement carefully before using the Program. 
            By using the Program, you agree to these terms.
        </p>
    </div>

    <!-- <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            console.log('Login attempted with:', { username, password });
            alert('Login functionality would be implemented here.');
        });
    </script> -->
</body>
</html>
