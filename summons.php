<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:100,200,300,400,500,600,700,800,900" rel="stylesheet">

    <title>COURTCALL-SUMMONS</title>

    <!-- Bootstrap core CSS -->
    <link href="vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="assets/css/fontawesome.css">
    <link rel="stylesheet" href="assets/css/templatemo-eduwell-style.css">
    <link rel="stylesheet" href="assets/css/owl.css">
    <link rel="stylesheet" href="assets/css/lightbox.css">
<!--

TemplateMo 573 EduWell

https://templatemo.com/tm-573-eduwell

-->
  </head>

<body>


  <!-- ***** Header Area Start ***** -->
  <header class="header-area header-sticky">
      <div class="container">
          <div class="row">
              <div class="col-12">
                <nav class="main-nav">
                  <!-- ***** Logo Start ***** -->
                  <a href="index.html" class="logo">
                      <img src="COURTCALL" alt="">
                  </a>
                  <!-- ***** Logo End ***** -->
                  <!-- ***** Menu Start ***** -->
                   <ul class="nav">
  <li><a href="officierdashboard.php">Home</a></li>

<li ><a href="addcases.html">Addcase</a></li>
<li ><a href="summons.php">Add summons</a></li>

  <li><a href="view_feedback.php">Feedback</a></li>
  <li><a href="homepage.html">Logout</a></li>
</ul>          
                  <a class='menu-trigger'>
                      <span>Menu</span>
                  </a>
                  <!-- ***** Menu End ***** -->
                </nav>
              </div>
          </div>
      </div>
  </header>
  <!-- ***** Header Area End ***** -->

  <section class="page-heading">
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <div class="header-text">
            <h1>Add summons</h1>
          </div>
        </div>
      </div>
    </div>
  </section>

 
  <section class="contact-us">
    <div class="container">
      <div class="row">
        <div class="col-lg-8">
         
            <div class="row">
              <div class="col-lg-4 offset-lg-1">
                
              </div>
              <div class="col-lg-4">
                
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <form id="contact" action="summon2_save.php" method="post" enctype="multipart/form-data">
            <div class="row">
              <div class="col-lg-12">
                <div class="section-heading">
                  <h2>Add Summons</h2>
               
                 
                </div>
              </div>
			  
<div class="col-lg-12">
  <fieldset>
    <label for="cid">Case id</label>
    <select name="cid" id="cid" required>
      <option value="">Select Case name</option>
      <?php
        include 'conn.php';
        $conn = connectdb();
        $sql = "SELECT cid FROM casedb";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo '<option value="' . $row["cid"] . '">' . $row["cid"] . '</option>';
          }
        }
      ?>
    </select>
  </fieldset>
</div>


<div class="col-lg-12">
  <fieldset>
    <label for="cid">Case name</label>
    <select name="rnumber" id="rnumber" required>
      <option value="">Select recipient number</option>
      <?php
        $sql = "SELECT rnumber FROM recipient";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            echo '<option value="' . $row["rnumber"] . '">' . $row["rnumber"] . '</option>';
          }
        }
      ?>
    </select>
  </fieldset>
</div>



<!-- Case Name Dropdown -->


<!-- Message Dropdown -->

			  
              <div class="col-lg-12">
                <fieldset>
                  <input type="name" name="sid" id="sid" placeholder="SID" autocomplete="on" required>
                </fieldset>
              </div>
			  
			  
			  
			  
              

			  <div class="col-lg-12">
  <fieldset>
    <input type="file" name="fileToUpload" id="fileToUpload" accept=".pdf" required>
    
</div>

			  <div class="col-lg-12">
                <fieldset>
                  <input type="date" name="hear_date" id="hear_date" placeholder="Your Name..." autocomplete="on" required>
                </fieldset>
              </div>
              
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" name="btnsubmit" class="main-gradient-button">Submit</button>
                </fieldset>
              </div>
            </div>
          </form>
        </div>
        <div class="col-lg-12">
          <ul class="social-icons">
            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
            <li><a href="#"><i class="fa fa-rss"></i></a></li>
            <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
          </ul>
        </div>
        <div class="col-lg-12">
          <p class="copyright">Copyright © 2022 EduWell Co., Ltd. All Rights Reserved. 
          
          <br>Design: <a rel="sponsored" href="https://templatemo.com" target="_blank">TemplateMo</a></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Scripts -->
  <!-- Bootstrap core JavaScript -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <script src="assets/js/isotope.min.js"></script>
    <script src="assets/js/owl-carousel.js"></script>
    <script src="assets/js/lightbox.js"></script>
    <script src="assets/js/tabs.js"></script>
    <script src="assets/js/video.js"></script>
    <script src="assets/js/slick-slider.js"></script>
    <script src="assets/js/custom.js"></script>
    <script>
        //according to loftblog tut
        $('.nav li:first').addClass('active');

        var showSection = function showSection(section, isAnimate) {
          var
          direction = section.replace(/#/, ''),
          reqSection = $('.section').filter('[data-section="' + direction + '"]'),
          reqSectionPos = reqSection.offset().top - 0;

          if (isAnimate) {
            $('body, html').animate({
              scrollTop: reqSectionPos },
            800);
          } else {
            $('body, html').scrollTop(reqSectionPos);
          }

        };

        var checkSection = function checkSection() {
          $('.section').each(function () {
            var
            $this = $(this),
            topEdge = $this.offset().top - 80,
            bottomEdge = topEdge + $this.height(),
            wScroll = $(window).scrollTop();
            if (topEdge < wScroll && bottomEdge > wScroll) {
              var
              currentId = $this.data('section'),
              reqLink = $('a').filter('[href*=\\#' + currentId + ']');
              reqLink.closest('li').addClass('active').
              siblings().removeClass('active');
            }
          });
        };

        $('.main-menu, .responsive-menu, .scroll-to-section').on('click', 'a', function (e) {
          e.preventDefault();
          showSection($(this).attr('href'), true);
        });

        $(window).scroll(function () {
          checkSection();
        });
    </script>

</body>
</html>