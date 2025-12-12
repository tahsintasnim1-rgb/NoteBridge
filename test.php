<!DOCTYPE html>
<html>
<head>
    <title>Homepage - CryptoProject</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(45deg, rgba(61, 148, 255, 0.7), rgba(255, 128, 128, 0.7));
            color: #333;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-size: cover;
        }

        .container {
            width: 650px;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.85); 
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logout {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .logout:hover {
            background-color: #c0392b;
            transform: scale(1.1);
        }

        h2 {
            color: rgb(38, 70, 120);
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            color: #2c3e50;
            display: block;
            margin-bottom: 10px;
        }

        textarea {
            width: calc(100% - 30px);
            padding: 20px;
            margin: 15px 0;
            border: 1px solid #dcdde1;
            border-radius: 12px;
            font-size: 16px;
            resize: none;
            min-height: 180px;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: border-color 0.3s ease, transform 0.3s ease;
        }

        textarea:focus {
            border-color: #3498db;
            outline: none;
            transform: scale(1.02);
        }

        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 14px 28px;
            font-size: 18px;
            font-weight: 500;
            border-radius: 25px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        button:hover {
            background-color: #2980b9;
            transform: scale(1.05);
        }

        .see-posts {
            display: inline-block;
            margin-top: 25px;
            background-color: #2ecc71;
            color: white;
            padding: 14px 30px;
            font-size: 16px;
            font-weight: 500;
            border-radius: 25px;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
        }

        .see-posts:hover {
            background-color: #27ae60;
            transform: scale(1.05);
        }

        a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        a:hover {
            color: #2980b9;
        }

        .buttons {
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Welcome Back</h2>

        <form action="" method="POST">
            <div class="form-group">
                <label for="content">Create New Post:</label>
                <textarea id="content" name="content" required placeholder="Share your thoughts..."></textarea>
            </div>
            <button type="submit">Post</button>
        </form>

        <div class="buttons">
            <a href="timeline.php" class="see-posts">My Posts</a>
            <a href="newsfeed.php" class="see-posts">Other Posts</a>
        </div>
    </div>
</body>
</html>
