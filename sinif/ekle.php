<?php
if(isset($_POST["kaydet"]))
{
    include "baglan.php";

    // SQL sorgusu
    $sql = "INSERT INTO `ogrenci` (`ogrno`, `ograd`, `ogrsoyad`, `cinsiyet`, `dtarih`, `sinif`, `puan`) VALUES (NULL, ?, ?, ?, ?, ?, '0');";
    
    $dizi =[
        $_POST["ad"],
        $_POST["sad"],
        $_POST["cins"],
        $_POST["dtarih"],
        $_POST["sinif"]
    ];
 
    $sth = $baglanti->prepare($sql);
    $sonuc = $sth->execute($dizi);

    // Bağlantıyı kapat ve sonra yönlendir
    $baglanti = null; // PDO kullanıyorsan bu şekilde kapatılır
    // mysqli_close($baglanti); // Eğer mysqli tabanlı bir bağlantıysa bunu kullan

    if($sonuc) {
        header("Location:index.php?durum=basarili");
    } else {
        header("Location:index.php?durum=hata");
    }
    exit; // Yönlendirmeden sonra kodun çalışmaya devam etmemesi için mutlaka ekle
}
?>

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
    <form action=""method="post" class="row mt-4 g-3">
      
          <div class="col-6">
            <label for="ad" class="form-label">Adınız</label>
            <input type="text" class="form-control" name="ad">
          </div>
          <div class="col-6">
            <label for="sad" class="form-label">Soyadınız</label>
            <input type="text" class="form-control" name="sad">
          </div>
          <div class="col-6">
            <label for="sinif" class="form-label">Sınıf</label>
            <input type="text" class="form-control" name="sinif">
          </div>
          <div class="col-6">
            <label for="dtarih" class="form-label">Doğum Tarihi</label>
            <input type="date" class="form-control" name="dtarih">
          </div>
            <div class="col">
                <label for="" class="form-label">Kız
                    <input type="radio" name="cins" value="K">
                </label>
                <label for="" class="form-label">Erkek
                    <input type="radio" name="cins" value="E">
                </label>
            </div>
           <button type="submit"  class="btn btn-primary" name="kaydet">Kaydet</button>
        </div>
         
    </form>
</div>

  </main>
  <footer></footer>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  </body>
</html>
