<?php
// images/img folder se sari images auto load
$images = glob("images/service-hero-section/*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);
?>
<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
  <!-- Common Header Link -->
  <?php include 'includes/common-header.php'; ?>
</head>

<body>

  <!-- Header -->
  <?php include 'includes/header.php'; ?>

  <section class="Hero-Section">
    <div class="swiper heroSwiper">
      <div class="swiper-wrapper">
        <?php foreach ($images as $img): ?>
          <div class="swiper-slide herocard">
            <img src="<?= $img ?>" alt="<?= $img ?>">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ==================  OverlY ================== -->
    <div class="overlay-div">
      <div class="left-side-overlay">
        <h5>Website Design & Development Services</h5>

        <h1>Professional Website Design & Development .</h1>

        <p>
          We build fast, secure, and conversion-focused websites tailored to your business goals—designed to grow your
          brand and boost online presence.
        </p>

        <div class="points-list">
          <ul>
            <li>SEO Optimized</li>
            <li>Fast Performance</li>
          </ul>
          <ul>
            <li>Mobile Friendly</li>
            <li>Secure Development</li>
          </ul>
        </div>

        <div class="btns-div">
          <button>
            <span>Schedule a Consultation</span>
          </button>
          <button>
            <span>Start Your Project</span>
          </button>
        </div>

        <div>

        </div>
      </div>
      <div class="right-overlay-div">
        <!-- Form -->
        <?php include 'includes/servicepage-form.php'; ?>

      </div>
    </div>
  </section>



  <!-- ACHIEVEMENT -->
  <?php include 'includes/achievement.php'; ?>


  <section id="Development-contnet">

    <div class="left-side-development">
      <h5>Expert web development services designed for growth.</h5>
      <h2>Empowering Your Online Presence with <span>Dynamic Websites</span></h2>
      <p>
        Enhance your digital impact with the expertise of leading web development professionals in Canada.
        A strong online presence is essential for the success of any modern business. We specialize in delivering
        advanced web development solutions in Canada, carefully tailored to meet the unique goals of each client.
      </p>
      <p>
        From responsive design to fully customized web applications, our experienced team helps elevate your business to
        the next level. We understand that every brand is different, which is why we create solutions that align
        perfectly with your vision. Whether you need a powerful web application or a custom eCommerce platform, our team
        has the expertise to bring your ideas to life
      </p>


      <p>
        In today’s digital landscape, where users access online platforms across multiple devices, having a responsive
        and custom-built solution for every screen size is essential. Our team of experienced designers and developers
        at a leading web designing company in Canada works closely with you to create visually appealing and
        user-friendly designs, ensuring a seamless browsing experience across desktops, tablets, and smartphones.
      </p>

    </div>
    <div class="right-side-development">

      <div class="year-exp">
        <h5>11+</h5>
        <p>Years Of Experience</p>
      </div>

      <div class="image-div-1 img-div">
        <img src="./images/2151873114.jpg" alt="">
      </div>
      <div class="div-2">
        <div class="image-div-2 img-div">
          <img src="./images/2150376770.jpg" alt="">
        </div>
        <div class="image-div-3 img-div">
          <img src="./images/2150376772.jpg" alt="">
        </div>
      </div>
    </div>

  </section>

  <section class=" contnet-section web-development">
    <h2>Advanced Digital Solutions by RWS</h2>

    <p>
      As a leading web development company, we specialize in creating custom digital solutions that strengthen brand
      identity and deliver exceptional user experiences. A strong online platform should not only look impressive but
      also perform well in search engine results to attract visitors and generate quality leads. Our SEO experts work
      closely with you to improve visibility, optimize content for the right search terms, and increase organic
      traffic—helping your business stay ahead of the competition and connect with the right audience.
    </p>
    <p>
      RWS delivers premium digital solutions designed to help businesses build a strong and impactful online presence.
      Our team focuses on creating modern, user-centric, and performance-driven solutions that align with your brand
      goals and support long-term growth.With a deep understanding of design, development, and technology, we craft
      tailored digital experiences that are
      secure, scalable, and optimized for results. From concept to execution, RWS ensures every solution is built to
      engage users and drive measurable success.
    </p>
    <p>
      At Raising Web Solutions, our team of Certified Web Designers and Developers ensures your website operates at its
      full potential, adhering to all internet regulations for optimal performance and security. With our expertise, you
      can trust that your site will run smoothly, with no risk of crashes or data display issues. iss mein
    </p>
  </section>

  <!-- common cta -->
  <?php include 'includes/cta.php'; ?>

  <!--  ==========  why chose us ===== -->

  <section id="why-web-choose">
    <h2>Why RWS is the best Web development <br> Company in Canada</h2>

    <p>At Raising Web Solutions, we deliver transparent, reliable, and value-driven digital solutions tailored to your
      business needs. Through honest communication and realistic commitments, we create high-quality web design and
      development services that drive real growth.
    </p>


    <div class="points-contnainer">
      <div class="card">
        <div class="img-div">
          <img src="./images/icon/stop-corruption.svg" alt="">
        </div>
        <h4>No Hidden Charges</h4>
        <p>We offer transparent pricing with no hidden costs, so you always know exactly what you’re paying for—simple,
          honest, and upfront.
        </p>
      </div>

      <div class="card">
        <div class="img-div">
          <img src="./images/icon/mockup.svg" alt="">
        </div>
        <h4>100% Custom UI/UX Designs</h4>
        <p>We create fully custom UI/UX designs tailored to your brand, ensuring a unique, high-performance website with
          no templates used.</p>
      </div>

      <div class="card">
        <div class="img-div">
          <img src="./images/icon/seo.svg" alt="">
        </div>
        <h4>SEO-Friendly from the Start</h4>
        <p>We integrate SEO from the start to ensure fast loading, mobile-friendly design, clean code, and better search
          engine visibility.</p>
      </div>


      <div class="card">
        <div class="img-div">
          <img src="./images/icon/statistics.svg" alt="">
        </div>
        <h4>Data-Driven Design</h4>
        <p>We use user behavior and performance data to design websites that look great and deliver higher conversions.
        </p>
      </div>

    </div>



  </section>


  <!-- Technologies  -->

  <?php include 'includes/technologies.php'; ?>


  <!-- Service page Faq  -->
  <section id="servie-faq" class="Faq-section">
    <h2>
      Need more clarity?
      <br />
      <span>Don’t worry</span> — all your questions are answered right here.
    </h2>

    <div class="faq-container">
      <!-- LEFT SIDE -->
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What website design and development services do you offer?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We offer complete website design and development services including
              custom UI/UX design, responsive websites, business websites,
              eCommerce platforms, landing pages, and CMS-based solutions.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Will my website be mobile-friendly and responsive?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, all our websites are fully responsive and optimized to work
              seamlessly across mobiles, tablets, and desktops for the best user
              experience.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you create SEO-friendly websites?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Absolutely. We follow SEO best practices including clean code,
              fast loading speed, optimized structure, and on-page SEO setup to
              help your website rank better on search engines.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Can you redesign or upgrade my existing website?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we specialize in website redesigns to improve performance,
              design, speed, and conversions while keeping your existing content
              and branding intact.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Which technologies do you use for website development?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use modern technologies such as HTML, CSS, JavaScript, React,
              WordPress, PHP, Node.js, and MERN stack depending on project
              requirements.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDE -->
      <div class="Faq-rightside">

        <div class="box-div">
          <div class="que-header">
            <h5>How long does it take to develop a website?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              The timeline depends on the project scope. A basic website usually
              takes 7–10 days, while complex or custom websites may take 3–6 weeks.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Will I be able to manage my website content?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we provide easy-to-manage CMS solutions and also offer training
              so you can update content, images, and pages on your own.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide website maintenance and support?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we offer ongoing website maintenance, security updates,
              performance optimization, and technical support after launch.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Will my website be fast and secure?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Definitely. We optimize website speed, use secure coding practices,
              SSL integration, and security measures to keep your website safe and
              fast.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How much does a website design and development cost?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Website cost depends on features, design complexity, and
              functionality. We offer affordable and flexible pricing tailored to
              your business needs.
            </p>
          </div>
        </div>

      </div>
    </div>
  </section>




  <!-- =============== Footer ==================== -->
  <?php include 'includes/footer.php'; ?>


  <!-- JS LINK -->
  <?php include 'includes/common-JS-link.php'; ?>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


  <script>
    const list_faq_Boxes = document.querySelectorAll(".box-div");

    list_faq_Boxes.forEach((box) => {
      const faq_que = box.querySelector(".que-header");
      const faq_ans = box.querySelector(".ans");
      const faq_icon = box.querySelector(".fa-solid");

      faq_que.addEventListener("click", () => {
        // close all except current
        list_faq_Boxes.forEach((item) => {
          if (item !== box) {
            item.querySelector(".ans").classList.remove("active");
            item.querySelector(".fa-solid").classList.remove("active");
          }
        });

        // toggle current
        faq_ans.classList.toggle("active");
        faq_icon.classList.toggle("active");
      });
    });
  </script>


</body>

</html>