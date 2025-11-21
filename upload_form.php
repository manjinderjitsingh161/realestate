<!DOCTYPE html>
<html>
<head>
    <title>Image Upload</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 400px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        label {
            font-size: 16px;
            font-weight: bold;
            display: block;
            margin-bottom: 8px;
            color: #444;
        }

        input[type="text"], 
        input[type="file"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0056b3;
        }
    </style>

</head>
<body>

<div class="container">
    <h2>Upload Imanfgndfkjne</h2>

    <form action="upload_action.php" method="POST" enctype="multipart/form-data">

        <label>Title:</label>
        <input type="text" name="title" required>

        <label>Select Image:</label>
        <input type="file" name="image" required>

        <button type="submit" name="submit">Upload</button>

    </form>
</div>

</body>
</html>
