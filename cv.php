<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 0; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #fff; }
        .row { width: 100%; display: table; table-layout: fixed; height: 297mm; }
        .col-md-4 { width: 30%; height: 3508px; display: table-cell; background-color: #0d6efd; color: white; padding: 20px; vertical-align: top; }
        .col-md-8 { width: 70%; display: table-cell; padding: 20px; vertical-align: top; }
        .bg-primary { background-color: #0d6efd !important; }
        .text-white { color: white !important; }
        .text-primary { color: #0d6efd !important; }
        .badge { display: inline-block; padding: 4px 6px; margin: 2px; border-radius: 4px; font-size: 11px; background-color: #eee; color: #333; }
        .bg-primary .badge { background-color: rgba(255,255,255,0.2); color: white; }
        h2 { font-size: 22px; margin: 0; }
        h5 { font-size: 16px; margin: 15px 0 5px 0; text-transform: uppercase; }
        p { font-size: 13px; margin: 5px 0; }
        hr { border: 0; border-top: 1px solid #ccc; margin: 10px 0; }
        .border-white { border-top: 1px solid white; }
    </style>
</head>
<body>
    <div class="row">
        <?php echo $cvHtml; ?>
    </div>
</body>
</html>