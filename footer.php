<div class="alert alert-primary" role="alert">
<?php
    // Masukkan link toko Shopee kamu di sini
    $link_ig     = "https://www.instagram.com/username_kamu";
    $link_fb     = "https://www.facebook.com/username_kamu";
    $link_shopee = "https://id.shp.ee/YCTRFmuz";
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .sosmed-container {
            display: flex;
            align-items: center;
            gap: 15px; /* Jarak antar ikon */
        }
        .sosmed-icon {
            font-size: 32px;
            text-decoration: none;
            transition: transform 0.2s ease;
            display: inline-flex;
            align-items: center;
        }
        .sosmed-icon:hover {
            transform: scale(1.15);
        }
        .fa-instagram { color: #E1306C; }
        .fa-facebook { color: #1877F2; }
        
        /* Mengatur ukuran gambar logo Shopee agar sejajar dengan ikon lain */
        .logo-shopee {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }
    </style>
</head>
<body>

<div class="sosmed-container">
    <!-- Instagram -->
    <a href="<?php echo $link_ig; ?>" target="_blank" rel="noopener noreferrer" class="sosmed-icon" title="Kunjungi Instagram">
        <i class="fa-brands fa-instagram"></i>
    </a>

    <!-- Facebook -->
    <a href="<?php echo $link_fb; ?>" target="_blank" rel="noopener noreferrer" class="sosmed-icon" title="Kunjungi Facebook">
        <i class="fa-brands fa-facebook"></i>
    </a>

    <!-- Shopee (Menggunakan file gambar) -->
    <a href="<?php echo $link_shopee; ?>" target="_blank" rel="noopener noreferrer" class="sosmed-icon" title="Kunjungi Toko Shopee">
        <img src="images/shopee.png" alt="Shopee" class="logo-shopee">
    </a>
</div>



  Develop By: Fadil
  <dl>
        <dt>Ruang Paud</dt>
        <dd>A description list is perfect for defining terms.</dd>
    </dl>
    <address>
        <strong>Jl. Margonda No. 48B, Pancoran Mas, Kota Depok</strong>
        <br/>
        <abbr title="Phone">P:</abbr>
        <span>+62 857-1622-4231</span>
      </address>
</div>
</body>
</html> 