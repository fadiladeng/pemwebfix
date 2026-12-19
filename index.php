<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap Layout</title>
    <link href="css/bootstrap.min.css" rel="stylesheet" />
  </head>
  <body>
  <div class="container-fluid">
	<div class="row">
		<div class="col-md-12">
            <?php include_once 'header.php'; ?>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12">
            <?php include_once 'menu.php'; ?>
		</div>
	</div>
      <br/>
	<div class="row">
		<div class="col-md-8">
            <?php //include_once 'main.php'; ?>
            <?php
            //tampilkan halaman web sesuai request di url
            $req = $_GET['hal'] ?? 'home';
            $allowedPages = ['home', 'about', 'contact', 'katalog', 'gallery','Ruang Paud Literasi'];

            if (!in_array($req, $allowedPages, true)) {
                  $req = 'home'; 
            }

            include_once $req.'.php';
            ?>
            </div>
		<div class="col-md-4">
            <?php include_once 'sidebar.php'; ?>
		</div>
	</div>
      <br/>
	<div class="row">
		<div class="col-md-12">
            <?php include_once 'footer.php'; ?>
		</div>
	</div>
   </div>
    <script src="js/bootstrap.bundle.min.js"></script>
  </body>
</html>