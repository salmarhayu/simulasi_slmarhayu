<?php include 'navbar.php' ?>

<div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    <img src="image/DSC_1160.jpg" alt="" class="w-100 h-10">
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION SAMBUTAN -->
    <div class="container my-5">
        <div class="row align-items-stretch">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <center> <img src="image/kepalasekolah.png" alt="Kepala Sekolah" class="img-fluid rounded shadow h-100 border" style="object-fit: cover; background-color: #3f7bb8ff;"></center>
            </div>

            <div class="col-lg-6 d-flex">
                <div class="card flex-fill">
                    <div class="card-body d-flex flex-column">
                        <h2 class="card-title text-center">Sambutan Kepala Sekolah</h2>
                        <div class="card-text mt-3" style="overflow-y: auto;">
                            <p>Assalamualaikum Warahmatullahi Wabarakatuh</p>

                            <p>Segala puji dan syukur kita panjatkan kehadirat Allah SWT, semoga kita semua ada dalam lindungan-Nya. Dan atas perkenan-Nya pula kami dapat menghadirkan website SMK Negeri 4 Tasikmalaya ini. Kami berharap dengan adanya website di SMK Negeri 4 Tasikmalaya ini para pengunjung dapat mengenal lebih jauh tentang sekolah kami sehingga dapat mempererat tali silaturrahmi antara sekolah dengan masyarakat demi kemajuan kita bersama. Tiada gading yang tak retak, website kami ini masih dalam proses pengembangan, masih banyak kekurangan yang harus kami perbaiki. Kritik dan sarannya yang membangun sangat kami harapkan untuk pengembangan ke depan.</p>

                            <p>Akhirnya, saya mengucapkan terimakasih yang sebesar-besarnya kepada semua pihak yang tidak dapat disebutkan satu segala bantuan dan persatu atas fasilitasnya yang telah diberikan semoga semua yang kita lakukan bermanfaat bagi masyarakat.</p>

                            <p>Wassalamu'alaikum Warahmatullahi Wabarakatuh.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- TUTUP SECTION SAMBUTAN -->

    <?php
    $berita=[
        ["img"=>"image/fto jln sehat.JPG","nama"=>"Jalan Santai"],
        ["img" => "image/MBG.JPG","nama"=>"MBG"]
    ];
    ?>

    <div class="container">
    <!-- SECTION BERITA -->
    <div class="row">
        <div class="col-lg-12">
            <h2 class="cente">Berita</h2>
            <div class="row">
                <?php foreach ($berita as $item): ?>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header">
                            <img src="<?=$item ['img']?>" width="600" height="350" alt="">
                        </div>
                        <div class="card-body">
                            <h3><?=$item ['nama']?></h3>
                            <a class="btn btn-danger" href="#">Baca selengkapnya</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <!-- TUTUP SECTION BERITA -->

    <?php 
                $galeri =[
                    "image/fto jln sehat.JPG",
                    "image/MBG.JPG",
                    "image/DSC_1160.jpg",
                    "image/JOB FAIR.JPG",
                ]; 
                $i = 0;
                ?>

    <!-- SECTION GALERI -->
     
    <div class="row">
        <div class="col-lg-12">
            <h2>Galeri</h2>
            <div class="row">
                <?php while ($i < count($galeri)): ?>
                <div class="col-lg-3">
                    <div class="card">
                        <div class="card-body">
                            <h3></h3>
                            <img src="<?=$galeri[$i]?>" width="265" height="150" alt="">
                        </div>
                    </div>
            </div>
                    <?php $i++; ?>
                    <?php endwhile;?>
                <div class="text-center my-4">
                                <a class="btn btn-danger" href="galeri.php">Intip selanjutnya</a>
                            </div>
                            
            </div>
        </div>
     </div>
     <!-- TUTUP SECTION GALERI -->

     <!-- SECTION STATISTIK -->
<div class="row g-4">
  <div class="col-lg-3">
    <div class="card bg-danger text-white text-center rounded p-4">
      <h2>1500</h2>
      peserta didik
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card bg-danger text-white text-center rounded p-4">
      <h2>100</h2>
      pendidik
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card bg-danger text-white text-center rounded p-4">
      <h2>45</h2>
      rombel
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card bg-danger text-white text-center rounded p-4">
      <h2>5</h2>
      program keahlian
    </div>
  </div>
</div>
<br><br>
<!-- TUTUP SECTION STATISTIK -->

<!-- SECTION FOOTER -->
<div class="row">
    <div class="col-lg-12">
        <div class="row">
            <div class="col-lg-4">
                <div class="card border-0">
                    <div class="card-body">
                        <h3>Alamat</h3>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.213163631709!2d108.25189907588084!3d-7.329939972091708!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1755673543639!5m2!1sid!2sid" width="400" height="300" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

              <div class="col-lg-4">
                <div class="card border-0">
                    <div class="card-body">
                        <h2>Kontak</h2>
                        <hr>
                            <p class="bi bi-telephone m-1"> +6226312059</p>
                            <p class="bi bi-envelope"> info@smkn4-tsm.sch.id</p>
                            <hr>   
                            <h2>Sosial Media</h2> 
                            <hr>
                            <div class="d-flex gap-3">
    <a href="https://facebook.com" target="_blank" class="text-decoration-none text-dark">
        <i class="bi bi-facebook"></i>
    </a>
    <a href="https://instagram.com" target="_blank" class="text-decoration-none text-dark">
        <i class="bi bi-instagram"></i>
    </a>
    <a href="https://tiktok.com" target="_blank" class="text-decoration-none text-dark">
        <i class="bi bi-tiktok"></i>
    </a>
    <a href="https://www.youtube.com/@smkn4tasikmalayamediaoffic704" target="_blank" class="text-decoration-none text-dark">
        <i class="bi bi-youtube"></i>
    </a>
</div>
                    </div>
                </div>
            </div>
                        <div class="col-lg-4">
                <div class="card border-0">
                    <div class="card-body">
                        <h3>Link Lainnya</h3>
                        <hr>
                        <a class="text-decoration-none text-black"
                        href="https://kemendikdasmen.go.id/">Kemendikdub</a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

</div>
<!-- TUTUP SECTION FOOTER -->