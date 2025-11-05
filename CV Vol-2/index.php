<?php
include 'database.php';
$sql = "SELECT * FROM bilgiler";
$sql2 = "SELECT * FROM yetenekler";
$result = mysqli_query($conn, $sql);
$result2 = mysqli_query($conn, $sql2);
($row = mysqli_fetch_assoc($result)) ;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="script.js" defer></script>
  <title>CV</title>
</head>
<body>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
    crossorigin="anonymous"></script>
  <div class="container text-center">
    <div class="row align-items-start">
      <div class="col-sm-3">
        <img class="img-thumbnail" src="pictures/businessman.png">
        <h1 class="isim"><?php echo $row["ad"] . " " . $row["soyad"]; ?></h1>
        <p class="cvmetin">
          Mail: <a href="mailto:<?php echo $row['mail'] ?>"><?php echo $row['mail'] ?></a><br>
          Adres: <?php echo $row['adres']; ?>
          <br>
          Telefon: <?php echo $row['telefon']; ?>
        </p>
      </div>
      <div class="col-sm-9">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
          <div class="container-fluid">
            <a class="navbar-brand" href="index.html">Anasayfa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
              aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
              <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                  <a class="nav-link" href="iletisim.html">İletişim</a>
                </li>
                <li class="nav-item dropdown">
                  <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    Bazı Bilgiler
                  </a>
                  <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                    <li><a class="dropdown-item" href="#">Özellikler</a></li>
                    <li><a class="dropdown-item" href="#">Hobiler</a></li>
                    <li>
                      <hr class="dropdown-divider">
                    </li>
                    <li><a class="dropdown-item" href="#">Sormak İstedikleriniz</a></li>
                  </ul>
                </li>
              </ul>
              <form class="d-flex">
                <input class="form-control me-2" type="search" placeholder="Aramak İstediğin Özelliği Yaz"
                  aria-label="Search">
                <button class="btn btn-outline-success" type="submit">Arama </button>
              </form>
            </div>
          </div>
        </nav>
        <div class="main">
          <p>
          <h2>Eğitim</h2>
          <?php echo nl2br($row['okul']);
          ?>
          <br>
          </p>
        </div>
        <div class="collapse" id="collapseEgitim">
          <br>
          <h2>İş Deneyimi</h2>
          <?php echo nl2br($row['isdeneyimi']); ?>
          <br>
          <h2>Sertifikalar</h2>
          <?php echo nl2br($row['sertifikalar']); ?>  
          <br>  
          <?php
          $result = $conn->query("SELECT * FROM yetenekler");
          while ($row = $result->fetch_assoc()) {
            echo '<div class="row py-1 border-bottom">';
            echo '<div class="col-5">' . $row['ad'] . '</div>';
            echo '<div class="col-5 text-end">' . str_repeat('★ ', $row['seviye']) . '</div>';
            echo '</div>';
          }
          ?>
        </div>
      </div>
    </div>
  </div>
  </div>
  <div class="d-flex flex-row-reverse">
    <div class="p-2">
      <a class="btn btn-link" data-bs-toggle="collapse" href="#collapseEgitim" role="button" aria-expanded="false"
        aria-controls="collapseEgitim">
        Devamını oku
      </a>
    </div>
</body>
</html>