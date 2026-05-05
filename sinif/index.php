
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <header>
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="display-1 text-center">PROJE</h1>
                </div>
            </div>
            <div class="row">
                <div class="col"></div>
                <div class="btn-group">
                    <a href="index.php" class="btn btn-outline-primary">Tüm Öğrenciler</a>
                    <a href="ekle.php" class="btn btn-outline-primary">Öğrenci Ekle</a>
                </div>
            </div>
        </div>
    </header>
  <main>
   <div class="container">
    <div class="row mt-5">
        <div class="col">
    <table class="table table-striped  table-hover table-dark" >
    <thead>
        <tbody>
         <?php
include("baglan.php");

$sorgu=$baglanti->query("Select * from ogrenci");



        while($kayit=$sorgu->fetch_assoc()) 
            {
                  echo"
          
        <tr>
        
      <td>".$kayit['ogrno']."</td>
       <td>".$kayit['ograd']."</td>
       <td>".$kayit['ogrsoyad']."</td>
       <td>".$kayit['cinsiyet']."</td>
       <td>".$kayit['dtarih']."</td>
       <td>".$kayit['sinif']."</td>
       <td>".$kayit['puan']."</td>
      <td>
    <div class= btn-group>
        <a href='#' class='btn btn-success'>Detay</a>
        <a href='#' class='btn btn-danger'>Kaldır</a>
        <a href='#' class='btn btn-secondary'>Güncelle</a>
    </div> 
    </td> 
    
    </tr>
                   
                ";
                
            }
     

$baglanti->close();

?>
       
</tbody>
  </thead>
    </table>

        </div>
    </div>
   </div>
   </div>
  </main>
  <footer></footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  </body>
</html>
