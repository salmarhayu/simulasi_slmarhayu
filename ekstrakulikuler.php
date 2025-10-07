<?php include 'navbar.php' ?>

<?php
//data ekskul
$ekskul = [
    ["img" => "image/bulutangkis.png", "nama" => "Bulu Tangkis"],
    ["img" => "image/cinematography.png", "nama" =>"Cinematography"],
    ["img" => "image/irma.png", "nama" =>"Irma"],
    ["img" => "image/itclub.png", "nama" =>"IT Club"],
    ["img" => "image/paskibra.png", "nama" =>"Paskibra"],
    ["img" => "image/pd.jpg", "nama" =>"Perisai Diri"],
    ["img" => "image/pks.png", "nama" =>"Paskibra"],
    ["img" => "image/plh.png", "nama" =>"PLH"],
    ["img" => "image/pmr.jfif", "nama" =>"PMR"],
    ["img" => "image/pramuka.png", "nama" =>"Pramuka"],
    ["img" => "image/sepakbola.jpeg", "nama" =>"Sepak Bola"],
    ["img" => "image/volly.jpeg", "nama" =>"Volly"]
];
?>

<!-- SECTION ESKUL -->
     <section>
        <div class="container px-5 mt-3">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card border-0">
                        <h3 class="mb-0">Ekstrakulikuler</h3>
                        <h3 class="text-danger ">Siswa</h3>
                        <div class="row">
                            <?php foreach ($ekskul as $item): ?>
                            <div class="col-lg-4">
                                <div class="card shadow rounded m-3 p-4 d-flex align-items-center">
                                    <img src="<?=$item ['img']?>" alt="" width="150" height="150">
                                <div class="card-body  border-0">
                                       <h4><?=$item ['nama']?></h4>
                                </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
     </section>
    <!-- TUTUP SECTION ESKUL -->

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
                            <div class="d flex gap-3">
                                <i class="bi bi-facebook"></i>
                                <i class="bi bi-instagram"></i>
                                <i class="bi bi-tiktok"></i>
                                <i class="bi bi-youtube"></i>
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
<!-- TUTUP SECTION FOOTER -->