<!--/ Intro Skew Star /-->
<div class="intro intro-single route bg-image" style="background-image: url(assets/img/bg.jpg)">
  <div class="overlay-mf"></div>
  <div class="intro-content display-table">
    <div class="table-cell">
      <div class="container">
        <h2 class="intro-title mb-4">Profil Sekolah</h2>
        <ol class="breadcrumb d-flex justify-content-center">
          <li class="breadcrumb-item">
            <a href="<?php echo base_url(); ?>">Home</a>
          </li>
          <li class="breadcrumb-item active">Profil</li>
        </ol>
      </div>
    </div>
  </div>
</div>
<!--/ Intro Skew End /-->

<!--/ Section Blog-Single Star /-->

<section class="blog-wrapper sect-pt4" id="blog">
  <div class="container">
    <div class="row">
      <div class="col-md-12">

        <?php if (count($halaman) == 0) { ?>
          <center>
            <h3 class="mt-5 mb-5">Halaman Ini Tidak Ditemukan.</h3>
          </center>
          <?php } ?>

        <?php foreach ($halaman as $a) { ?>

          <div class="post-box">
            <img src="<?php echo base_url(); ?>assets/img/bg.jpg" class="img-fluid">
            <div class="article-content">
              <?php echo $a->halaman_konten ?>
            </div>
          </div>
          <?php } ?>
      </div>

    </div>
  </div>
</section>
<!--/ Section Blog-Single End /-->