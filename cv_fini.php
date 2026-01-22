<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        <?php 
        $path = __DIR__ . DIRECTORY_SEPARATOR . 'css' . DIRECTORY_SEPARATOR . 'style_cv.css';
        
        if (file_exists($path)) {
            echo file_get_contents($path);
        }
        ?>
    </style>
</head>
<body>
    <div class="row">
        <?php echo $cvHtml; ?>
    </div>
</body>
</html>