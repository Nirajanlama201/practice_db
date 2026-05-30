<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h2>Upload File</h2>
        <form action="upload.php" method="post" enctype="multipart/form-data">
            <label for="file" class="form-label">Select file</label>
            <input type="file" name="file" id="file" class="form-control">
            <button type="submit" class="btn">Upload</button>
        </form>
    </div>
</body>
</html>
