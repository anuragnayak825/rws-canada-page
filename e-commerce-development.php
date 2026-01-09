<?php
// images/img folder se sari images auto load
$images = glob("images/service-hero-section/*.{jpg,jpeg,png,webp,gif,svg}", GLOB_BRACE);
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
        <h5>E-commerce Development</h5>

        <h1>Professional E-commerce Development That Drives Real Sales</h1>

        <p>
          We design and build e-commerce websites that enable businesses to grow online with confidence. Whether
          launching a new store or improving an existing one, our focus remains on speed, usability, and long-term
          scalability.
        </p>

        <div class="points-list e-commerc">
          <ul>
            <li>Responsive & User-Friendly Design</li>
            <li>Seamless Payment Gateway Integration</li>
          </ul>
          <ul>
            <li>SEO-Ready Setup for Better Visibility</li>
            <li>Ongoing Support & Maintenance</li>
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

        <?php include 'includes/servicepage-form.php'; ?>

      </div>
    </div>
  </section>

  <!-- ACHIEVEMENT -->
  <?php include 'includes/achievement.php'; ?>


  <section id="Development-contnet" class="e-commer">
    <div class="left-side-development ">
      <h5>We Provide Best E-commerce Services</h5>
      <h2>Empowering Your Online Presence with E-commerce Services</h2>
      <p>
        Enhance your digital presence with expert e-commerce solutions crafted by trusted web development professionals
        in Canada. In today’s competitive online marketplace, a strong and conversion-focused e-commerce presence is
        essential for business growth. We specialize in building scalable, secure, and high-performing e-commerce
        websites tailored to your business objectives.
      </p>
      <p>
        From responsive storefronts to fully customized e-commerce platforms, our experienced team helps transform your
        online store into a powerful sales engine. We understand that every brand has a unique identity, which is why
        our solutions are designed to reflect your vision while delivering seamless functionality, intuitive navigation,
        and optimized performance.
      </p>


      <p>
        In a digital environment where customers shop across multiple devices, having a responsive and user-centric
        e-commerce experience is crucial. As a leading e-commerce web development company in Canada, our designers and
        developers work closely with you to create visually engaging, mobile-friendly, and conversion-optimized online
        stores. The result is a consistent, smooth, and engaging shopping experience across desktops, tablets, and
        smartphones—helping your business attract, engage, and convert customers with confidence.
      </p>

    </div>
    <div class="right-side-development e-commer-right-side">
      <img src="./images/2151896838.jpg" alt="2151896838" class="flot-img">

      <img src="./images/2177.jpg" alt="2177">
    </div>

  </section>



  <!-- FEATURES -->
  <section id="e-commer-features">

    <h2>Advanced eCommerce Features That Enhance Online Selling</h2>
    <p>Modern eCommerce websites benefit from advanced features designed to improve user experience, increase
      conversions, and support scalable growth. We integrate carefully selected functionalities that add real value to
      your online store without unnecessary complexity.
    </p>

    <div class="features-cardlist">

      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/customer-reviews_17627702.svg" alt="customer-reviews_17627702">
        </div>
        <h4>Customer Reviews</h4>
        <p>Build trust and credibility with authentic customer reviews that influence buying decisions.</p>
      </div>

      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/cart_483215.svg" alt="cart_483215">
        </div>
        <h4>Abandoned Cart Recovery</h4>
        <p>Recover lost revenue with automated cart reminders that encourage customers to complete purchases.</p>
      </div>


      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/branding_15738888.svg" alt="branding_15738888">
        </div>
        <h4>Loyalty Program</h4>
        <p>Encourage repeat purchases and long-term engagement through structured customer loyalty rewards.</p>
      </div>



      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/filtering_17540730.svg" alt="filtering_17540730">
        </div>
        <h4>Product Filter</h4>
        <p>Help users discover products quickly and easily with smart filtering options.</p>
      </div>


      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/3d_7009600.svg" alt="3d_7009600">
        </div>
        <h4>360° Product View</h4>
        <p>Present products clearly with interactive, multi-angle views for better buying decisions.</p>
      </div>


      <!-- 6 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/limited-time_9449623.svg" alt="limited-time_9449623">
        </div>
        <h4>Stock Level Alerts</h4>
        <p>Automatically notify customers when products are restocked or inventory levels are low.</p>
      </div>


      <!--  7-->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/bell-notification_17160802.svg" alt="bell-notification_17160802">
        </div>
        <h4>Notify Me When Available</h4>
        <p>Allow customers to subscribe for instant alerts on restocked or newly launched products.</p>
      </div>

      <!-- 7 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/robot_1767096.svg" alt="robot_1767096">
        </div>
        <h4>WhatsApp Chatbot</h4>
        <p>Offer instant customer support, order updates, and quick responses via WhatsApp.</p>
      </div>
      <!-- 8 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/email_18101883.svg" alt="email_18101883">
        </div>
        <h4>Email Integration</h4>
        <p>Reconnect with customers through personalized and targeted email communications.</p>
      </div>

      <!-- 9 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/answer_10014873.svg" alt="answer_10014873">
        </div>
        <h4>AI Suggestions</h4>
        <p>Recommend relevant products using AI-driven insights based on user behavior.</p>
      </div>

      <!-- 10 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/wish-list_18796322.svg" alt="wish-list_18796322">
        </div>
        <h4>Wishlist Saving</h4>
        <p>Allow users to save favorite products for future purchases.</p>
      </div>

      <!-- 11 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/black-friday_8730239.svg" alt="black-friday_8730239">
        </div>
        <h4>Popup Offers</h4>
        <p>Promote special deals and discounts to capture customer attention.</p>
      </div>

      <!-- 12 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/currency-exchange_18043783.svg" alt="currency-exchange_18043783">
        </div>
        <h4>Multi-Language & Currency</h4>
        <p>Serve global customers with localized language and currency options.</p>
      </div>

      <!-- 13 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/folder_5412359.svg" alt="folder_5412359">
        </div>
        <h4>Return Management</h4>
        <p>Simplify product returns and exchanges with a smooth process.</p>
      </div>

      <!-- 14 -->
      <div class="feature-card feature-card1">
        <div class="icon-div">
          <img src="./images/features-icon/customer-support_12583556.svg" alt="customer-support_12583556">
        </div>
        <h4>Marketplace Support</h4>
        <p>Enable multiple sellers to manage and sell products on one platform.</p>
      </div>




    </div>

  </section>


  <!-- common cta -->
  <?php include 'includes/cta.php'; ?>

  <!--  PROCESS -->
  <section id="process-section">

    <div class="proces-container">

      <h2>Custom E-commerce Development Process</h2>
      <p>Our approach is a structured, end-to-end journey to build custom web solutions tailored to your platform
        requirements and future scalability. We ensure each step brings clarity and efficiency, delivering a product
        that drives real results.</p>

      <div class="card-container">
        <div class="card">
          <h5>01</h5>
          <h4>Discovery & Planning</h4>
          <p>We analyze your goals, audience, and product needs to define scope and plan a smooth development journey.
          </p>
        </div>
        <div class="card">
          <h5>02</h5>
          <h4>UI/UX Design</h4>
          <p>We design intuitive, user-friendly interfaces that enhance usability and reflect your brand identity.</p>
        </div>
        <div class="card">
          <h5>03</h5>
          <h4>Development & Integration</h4>
          <p>Developing high-performance eCommerce platforms with secure payments and smooth integrations.</p>
        </div>
        <div class="card">
          <h5>04</h5>
          <h4>Content & Quality Testing</h4>
          <p>horough content checks and quality testing to deliver a secure, high-performance user experience.</p>
        </div>
        <div class="card">
          <h5>05</h5>
          <h4>Post-Launch Support</h4>
          <p>Ongoing support, updates, and improvements to keep your eCommerce platform running smoothly.</p>
        </div>
      </div>

    </div>

  </section>







  <!--  ==========  why chose us ===== -->

  <section id="why-web-choose">
    <h2>Why RWS is the best eCommerce development <br> Company in Canada</h2>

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
    <h2>Need more clarity?
      <br>
      <span>Don’t worry </span>— all your questions are answered right here.
    </h2>
    <div class="faq-container">
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What’s included in eCommerce website development services?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Our services include UI/UX design, development, payment integration, and testing.
              We also provide launch support for smooth performance.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide custom eCommerce website development?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Yes, we build fully customized eCommerce websites tailored to your business needs.
              Each solution is scalable, secure, and performance-driven.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How do eCommerce websites support business growth?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>They help increase online visibility, improve conversions, and boost sales.
              Advanced features enhance customer experience and retention.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How long does eCommerce website development take?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Timelines depend on project scope and required features.
              Most eCommerce websites are completed within a few weeks.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Which eCommerce platform is best for my business?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>The best platform depends on your goals, budget, and feature needs.
              We help you choose the right solution for long-term growth.</p>
          </div>
        </div>

      </div>

      <div class="Faq-rightside">

        <div class="box-div">
          <div class="que-header">
            <h5>Does an eCommerce website work for B2B companies?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Yes, eCommerce websites can be customized for B2B businesses.
              They support bulk orders, pricing rules, and account management.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Is SEO included in eCommerce website development?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Yes, SEO-friendly structure and best practices are included from day one.
              This helps improve search rankings and organic traffic.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you offer payment gateway integration?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Yes, we integrate secure and reliable payment gateways.
              This ensures smooth and safe online transactions.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide post-launch support?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Yes, we offer ongoing support, updates, and performance improvements.
              Our team ensures your website runs smoothly after launch.</p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>What factors affect eCommerce website development cost?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>Cost depends on design complexity, features, and integrations.
              Platform choice and customization level also impact pricing.</p>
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
    document.addEventListener("DOMContentLoaded", function () {
      new Swiper(".heroSwiper", {
        slidesPerView: 1,
        loop: true,
        speed: 1200,

        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },

        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },

        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
      });
    });
  </script>


  <script>
    const list_faq_Boxes = document.querySelectorAll(".box-div ");

    list_faq_Boxes.forEach((box) => {
      const faq_que = box.querySelector(".que-header");
      const faq_ans = box.querySelector(".ans");
      const faq_icon = box.querySelector(".fa-solid");

      faq_que.addEventListener("click", () => {
        // sab close karo except current
        list_faq_Boxes.forEach((item) => {
          if (item !== box) {
            item.querySelector(".ans").classList.remove("active");
            item.querySelector(".fa-solid").classList.remove("active");
          }
        });

        // current toggle
        faq_ans.classList.toggle("active");
        faq_icon.classList.toggle("active");
      });
    });
  </script>




</body>

</html>