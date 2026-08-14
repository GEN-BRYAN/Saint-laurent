<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 400px;
            width: 100%;
        }
        h2 {
            color: white;
            margin-bottom: 30px;
            font-size: 24px;
        }
        button {
            background-color: #fff;
            color: #667eea;
            border: none;
            padding: 15px 30px;
            margin: 10px;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 200px;
        }
        button:hover {
            background-color: #667eea;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        a {
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Login as</h2>
        <a href="stude_log.html"><button>Student</button></a><br>
        <a href="index.html"><button>Visitor</button></a><br>
        <a href="project.html"><button>Headmaster</button></a>
    </div>
</body>
</html>