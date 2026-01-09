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
    <div class="overlay-div seo-service">
      <div class="left-side-overlay">
        <h5>Google / PPC Advertising</h5>

        <h1>Accelerate Your Business Success with Precision Google Ads Campaigns!</h1>

        <p>
          Google Ads helps businesses boost online visibility, reach the right audience, and drive high-converting
          traffic. At ROI Mantra, we deliver targeted, results-driven campaigns that maximize ROI and fuel measurable
          growth
        </p>

        <div class="points-list">
          <ul>
            <li>Google Ads Experts</li>
            <li>Intent Targeting</li>

          </ul>
          <ul>
            <li>Lead Generation Ads</li>
            <li>Multi Ads Type Expertise</li>

          </ul>
          <ul>
            <li>Result Driven Ads Strategy</li>
            <li>ROAS Focused</li>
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


  <section id="Development-contnet" class="smm-service ppc">
    <div class="left-side-development">
      <h5>Expert Google / PPC Advertising</h5>
      <h2>Boost Your Brand’s Growth with Google & PPC Advertising</h2>
      <p>
        Elevate your brand’s digital presence with targeted Google and PPC campaigns designed to reach the right
        audience at the right time. We focus on driving high-quality traffic, increasing visibility, and generating
        leads that align with your business goals for maximum ROI.
      </p>
      <p>
        Our data-driven approach combines strategic ad placement, compelling creatives, and continuous performance
        optimization. By analyzing click-through rates, conversion metrics, and user behavior, we create campaigns that
        deliver measurable results and maximize your advertising investment.
      </p>
      <p>
        With ongoing monitoring and campaign adjustments, we ensure your ads stay effective in a competitive digital
        landscape. Our goal is to deliver sustainable growth, improved online authority, and a strong return on every
        advertising dollar spent.
      </p>

    </div>
    <div class="right-side-development  ">
    </div>

  </section>
  <!-- common cta -->
  <section class="seo-cta">
    <h4>Start Your Google & PPC Advertising Journey with a Result-Driven Marketing Agency in Canada</h4>

    <h2>Generate Leads | Boost Sales | Maximize ROI</h2>

    <p>Google and PPC advertising is not a one-time effort—it’s a strategic, ongoing approach designed to increase your
      online visibility, drive targeted traffic, and deliver measurable business growth. Real success comes from
      combining precise audience targeting, compelling ad creatives, bid optimization, and continuous performance
      monitoring.

      As a trusted PPC agency in Canada, we start every campaign with a detailed competitor analysis and audience
      research to understand your market and customers. Using data-driven insights, we create customized Google Ads
      campaigns that focus on generating qualified leads, boosting conversions, and maximizing ROI across search and
      display networks.</p>
    <button>
      <a href="contact-us.php">
        Contact Us
      </a>
    </button>

  </section>



  <!-- SEO SERVICES -->

  <section id="seo-service">
    <h2>End-to-End Google Ads Services Customized for Your Brand</h2>

    <p>
      Our Google and PPC advertising solutions help businesses grow across industries and markets. From startups to
      established brands, our affordable PPC services in India, Canada drive targeted traffic, generate
      quality leads, and maximize ROI.
    </p>


    <div class="seo-service-body">
      <div class="swiper seo-service-swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide seo-service-card">
            <h4>Google Search Ads</h4>
            <p>Appear at the top of Google search results and reach customers actively searching for your products or
              services. We create keyword-focused search ad campaigns that drive high-intent traffic, generate quality
              leads, and improve conversions with continuous optimization.</p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Google Display Ads</h4>
            <p>Expand your brand reach with visually engaging display ads across websites, apps, and blogs. Our targeted
              display campaigns increase brand awareness, retarget interested users, and keep your business top-of-mind
              across the Google Display Network.</p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Google Video Ads</h4>
            <p>Engage your audience with compelling video ads on YouTube and partner platforms. We create and optimize
              video ad campaigns that build brand awareness, increase engagement, and drive conversions through powerful
              storytelling and audience targeting.</p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Google Shopping Ads</h4>
            <p>Boost your eCommerce sales with high-performing Google Shopping Ads. We optimize product feeds, manage
              bids, and improve product visibility to attract purchase-ready customers and maximize return on ad spend.
            </p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Performance Max Campaigns</h4>
            <p>Leverage Google’s AI-powered Performance Max campaigns to reach customers across all Google channels. We
              optimize ads for conversions, engagement, and ROI using smart automation and data-driven strategies.</p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Demand Gen Campaigns</h4>
            <p>Drive demand and capture attention with Google Demand Gen campaigns across YouTube, Discover, and Gmail.
              We create visually rich ads and use advanced audience targeting to increase brand awareness, leads, and
              sales.</p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>

        </div>

        <!-- Pagination -->
        <div class="swiper-pagination"></div>

        <!-- Navigation -->
        <div class="swiper-button-prev">
          <i class="fa-solid fa-angle-left"></i>
        </div>

        <div class="swiper-button-next">
          <i class="fa-solid fa-angle-right"></i>
        </div>

      </div>
    </div>

  </section>

  <!-- Social Media Platforms -->
  <section id="GoogleAdsStrategy">
    <h2>How We Drive Results: Our Google Ads Strategy</h2>
    <p>At ROI Mantra, we leverage deep Google Ads expertise to drive business growth. Through strategic research,
      precise targeting, and continuous optimization, we create high-performing campaigns that maximize visibility,
      conversions, and ROI.</p>

    <div class="container">
      <div class="left-side"></div>
      <div class="right-side">

        <div class="box active">
          <div class="que">
            <i class="fa-solid fa-plus"></i>
            <h5>Discover & Understand</h5>
          </div>

          <div class="ans active">
            <p>Before creating a campaign, we understand your business inside out. We delve into your profit margins,
              target audience intricacies, and customers’ value. It’s all about laying a solid foundation for success.
            </p>
          </div>
        </div>

        <div class="box ">
          <div class="que">
            <i class="fa-solid fa-plus"></i>
            <h5>Know Your Competition</h5>
          </div>

          <div class="ans ">
            <p>Knowing your competitors is crucial. We conduct thorough analyses of your industry landscape and identify
              key players. Using cutting-edge tools, we monitor competitor campaigns to get insights and stay ahead of
              them.
            </p>
          </div>
        </div>

        <div class="box ">
          <div class="que">
            <i class="fa-solid fa-plus"></i>
            <h5>Analyze & Learn</h5>
          </div>

          <div class="ans ">
            <p>Your account’s history is a goldmine of information. We meticulously check past data to get valuable
              trends that inform our strategies.
            </p>
          </div>
        </div>
        <div class="box ">
          <div class="que">
            <i class="fa-solid fa-plus"></i>
            <h5>Craft & Execute</h5>
          </div>

          <div class="ans ">
            <p>Armed with insights from our research and analysis, we craft a bespoke PPC strategy. Our Google Ads
              specialists map out a comprehensive action plan aimed at achieving your business objectives. It’s not just
              about clicks; it’s about meaningful results.
            </p>
          </div>
        </div>

        <div class="box ">
          <div class="que">
            <i class="fa-solid fa-plus"></i>
            <h5>Refine & Repeat</h5>
          </div>

          <div class="ans ">
            <p>Launching a campaign is just the beginning. We continuously optimize your ads using A/B testing
              methodologies to maximize click-through and conversion rates. This cycle of refinement aims to deliver
              ever-improving outcomes for your business.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Why Chose US SEO SERVICE -->


  <section id="seo-why-choose">
    <h2>The Benefits of Our Google Ads Services</h2>
    <p>Google Ads is one of the fastest and most effective ways to reach high-intent customers. Our expert Google Ads
      services are designed to drive targeted traffic, generate quality leads, and maximize return on ad spend. Here’s
      why businesses trust us to manage their Google advertising campaigns:
    </p>

    <div class="why-choose-seo-cardcontainer">
      <div class="seo-why-choose-card">
        <img src="./images/icon/guarantee-certificate.svg" alt="guarantee-certificate">
        <h4>Proven Google Ads Expertise</h4>
        <p>Our team brings years of hands-on experience managing successful Google Ads campaigns across industries. We
          understand bidding strategies, quality scores, and platform algorithms to deliver consistent, high-performing
          results.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/hand-shake.svg" alt="hand-shake">
        <h4>Certified PPC Specialists</h4>
        <p>Work with certified Google Ads professionals who create data-driven campaigns aligned with your business
          goals. From keyword research to ad copy creation and optimization, every step is focused on ROI.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/growth.svg" alt="growth">
        <h4>Performance-Focused Campaigns</h4>
        <p>We design Google Ads campaigns that drive measurable outcomes—more leads, higher conversions, and increased
          sales. Every campaign is optimized to deliver real business growth.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/access-multi-device.svg" alt="access-multi-device">
        <h4>Continuous Optimization & Testing</h4>
        <p>Google Ads success depends on constant improvement. We continuously monitor performance, run A/B tests, and
          optimize bids, ads, and targeting to keep your campaigns ahead of competitors.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/window.svg" alt="window">
        <h4>Ethical & Policy-Compliant Advertising</h4>
        <p>We strictly follow Google Ads policies and best practices to ensure safe, compliant, and sustainable campaign
          growth—no shortcuts, only proven strategies.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/pie-chart.svg" alt="pie-chart">
        <h4>Transparent Reporting & ROI Tracking</h4>
        <p>Stay informed with detailed reports covering clicks, conversions, cost per lead, and ROI. We provide complete
          transparency so you always know how your ad budget is performing.</p>
      </div>
    </div>
  </section>

  <!--  -->

  <section id="Investment">
    <div class="container">
      <div class="left-side">

      </div>
      <div class="right-side">
        <h2>Why Google Ads & PPC Advertising Is a Smart Investment</h2>

        <p>
          In today’s competitive digital marketplace, reaching the right audience at the right time is critical for
          business growth. Google Ads and PPC advertising allow your business to appear instantly in front of
          high-intent
          users who are actively searching for your products or services. This targeted visibility helps you generate
          qualified traffic, increase brand awareness, and drive faster conversions.
        </p>

        <p>
          PPC advertising is a highly cost-effective and measurable investment. Unlike traditional marketing, you only
          pay when users interact with your ads, ensuring better control over your budget. With detailed performance
          tracking, businesses can monitor clicks, leads, conversions, and return on ad spend (ROAS) in real time.
        </p>

        <p>
          We leverage advanced keyword research, audience targeting, and continuous optimization to maximize the impact
          of your Google Ads campaigns. Our PPC experts analyze data, refine bidding strategies, and optimize ad
          creatives
          to ensure your campaigns consistently deliver high-quality leads and strong ROI.
        </p>

        <p>
          Whether you’re a startup, local business, or established enterprise, Google Ads and PPC marketing offer
          scalable
          growth opportunities. Drive immediate traffic, generate qualified leads, and achieve measurable business
          results with our professional Google Ads services. Start accelerating your online growth today.
        </p>
      </div>
    </div>
  </section>






  <!-- Service page Faq  -->
  <section id="servie-faq" class="Faq-section">
    <h2>Need more clarity?
      <br>
      <span>Don’t worry </span>— all your Google Ads & PPC questions are answered here.
    </h2>

    <div class="faq-container">

      <!-- LEFT SIDE -->
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What is Google Ads & PPC advertising?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Google Ads and PPC advertising allow businesses to display ads on search engines and partner platforms,
              driving targeted traffic by paying only when users click on the ads.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How quickly can I see results from PPC campaigns?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              PPC delivers immediate visibility. Most businesses start seeing traffic and leads within days, while
              optimized performance improves steadily over the first 30–90 days.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you run local Google Ads campaigns?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we create geo-targeted PPC campaigns to reach local customers through location-based keywords,
              call-only ads, and Google Maps listings.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>What types of Google Ads do you manage?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We manage Search Ads, Display Ads, Shopping Ads, YouTube Ads, Remarketing campaigns, and Performance Max
              campaigns based on your business goals.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Is PPC better than SEO?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              PPC delivers instant results, while SEO builds long-term visibility. A combined strategy often produces
              the
              strongest and most sustainable growth.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDE -->
      <div class="Faq-rightside">

        <div class="box-div">
          <div class="que-header">
            <h5>Are your Google Ads practices policy-compliant?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we strictly follow Google Ads policies and best practices to ensure safe, compliant, and
              penalty-free campaigns.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide PPC performance reports?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We provide detailed monthly reports covering clicks, conversions, cost-per-click (CPC), ROAS, and
              actionable
              insights to improve performance.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Can you optimize my existing Google Ads account?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we audit and optimize existing campaigns by improving keywords, ad copy, bidding strategies, and
              conversion tracking.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How do you target the right audience?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use in-depth keyword research, audience intent analysis, demographics, remarketing, and conversion data
              to reach high-intent users.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Why choose Raising Web Solutions for Google Ads?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We deliver ROI-driven Google Ads strategies focused on quality leads, optimized ad spend, and measurable
              business growth.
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
  <!--  -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      new Swiper(".seo-service-swiper", {
        loop: true,
        speed: 1000,
        spaceBetween: 20,

        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },

        pagination: {
          el: ".swiper-pagination",
          clickable: true,
          dynamicBullets: true,
        },

        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },

        breakpoints: {
          0: {
            slidesPerView: 1,
          },
          768: {
            slidesPerView: 2,
          },
          1200: {
            slidesPerView: 3,
          },
        },
      });
    });
  </script>
  <!--  -->
  <script>
    const buttons = document.querySelectorAll(".btn-container .btn");
    const cards = document.querySelectorAll(".contnet-container .card");

    buttons.forEach((btn, index) => {
      btn.addEventListener("click", () => {
        // remove active class from all buttons
        buttons.forEach((b) => b.classList.remove("active"));
        btn.classList.add("active");

        // show corresponding card and hide others
        cards.forEach((c) => (c.classList.remove("show")));
        cards[index].classList.add("show"); // because your CSS uses flex
      });
    });

    // Initially show first card only
    // cards.forEach((c, i) => (c.classList = i === 0 ? "flex" : "none"));
  </script>
  <!--  -->
  <script>
    const boxes = document.querySelectorAll('#GoogleAdsStrategy .box');

    boxes.forEach(box => {
      const que = box.querySelector('.que');
      const ans = box.querySelector('.ans');
      const icon = que.querySelector('i');

      que.addEventListener('click', () => {
        // Close all other boxes
        boxes.forEach(otherBox => {
          if (otherBox !== box) {
            otherBox.classList.remove('active');
            otherBox.querySelector('.ans').classList.remove('active');
            otherBox.querySelector('.que i').classList.remove('fa-minus');
            otherBox.querySelector('.que i').classList.add('fa-plus');
          }
        });

        // Toggle current box
        box.classList.toggle('active');
        ans.classList.toggle('active');
        icon.classList.toggle('fa-plus');
        icon.classList.toggle('fa-minus');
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