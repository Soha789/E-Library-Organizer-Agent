<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Library Organizer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            text-align: center;
            color: white;
            padding: 40px;
        }

        .greeting-page {
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            font-size: 3em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        p {
            font-size: 1.3em;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        .btn {
            background-color: white;
            color: #667eea;
            padding: 15px 40px;
            font-size: 1.2em;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
            background-color: #f0f0f0;
        }

        .embed-page {
            display: none;
            width: 100%;
            height: 100vh;
        }

        .embed-page.active {
            display: block;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container greeting-page" id="greetingPage">
        <h1>📚 Welcome to E-Library Organizer</h1>
        <p>Organize and manage your digital library with ease</p>
        <button class="btn" onclick="showLibrary()">Get Started</button>
    </div>

    <div class="embed-page" id="embedPage">
        <iframe src="https://v0-e-library-organizer-agent.vercel.app/" 
                title="E-Library Organizer Agent"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture">
        </iframe>
    </div>

    <script>
        function showLibrary() {
            document.getElementById('greetingPage').style.display = 'none';
            document.getElementById('embedPage').classList.add('active');
        }
    </script>
</body>
</html>
