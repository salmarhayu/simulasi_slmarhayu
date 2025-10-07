<?php include 'navbar.php' ?>

<?php
$hutRI = [
    "image/fto jln sehat.JPG",
    "image/jalan sehat.JPG",
    "image/jalan sehat2.JPG"
];
$i = 0;
?>

<!-- SECTION GALERI -->
<div class="container mt-5 my-5">
    <div class="card shadow p-4">
        <h3 class="text-center"> Peringatan HUT RI Ke-80</h3>
        <hr>
        <div class="row g-3">
            <?php while ($i < count($hutRI)): ?>
                <div class="col-md-4 col-sm-6">
                    <img src="<?= $hutRI[$i] ?>" class="img-fluid rounded">
                </div>
                <?php $i++; ?>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div class="container mt-5 my-5">
    <div class="card shadow p-4">
        <h3 class="text-center"> KEGIATAN TALKSHOW WITH INTERNSHIP STUDENTS FROM AMERICA ATTENDED BY ENGLISH CLUB OF SMKN 4 TASIKMALAYA 2025</h3>
        <hr>
        <?php
        $talkshow = [
            "image/talkshow.JPG",
            "image/talkshow2.JPG",
            "image/talkshow3.JPG"
        ];
        $i = 0;
        ?>
        <div class="row g-3">
            <?php while ($i < count($talkshow)): ?>
                <div class="col-md-4 col-sm-6">
                    <img src="<?= $talkshow[$i] ?>" class="img-fluid rounded">
                </div>
                <?php $i++; ?>
            <?php endwhile; ?>
        </div>
    </div>
</div>
<!-- TUTUP SECTION GALERI -->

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