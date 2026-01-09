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
        <h5>Meta Advertising</h5>

        <h1>Meta Advertising That Drives Real Business Growth</h1>

        <p>
          Meta advertising is a results-driven digital marketing solution that helps businesses achieve measurable
          growth by reaching high-intent audiences through advanced Facebook and Instagram targeting, ensuring maximum
          visibility and higher conversions.
        </p>


        <div class="btns-div">
          <button>
            <a>Schedule a Consultation</a>
          </button>
          <button>
            <a>Start Your Project</a>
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


  <section id="Development-contnet" class="smm-service meta-ad">
    <div class="left-side-development">
      <h5>Expert Meta Advertising</h5>
      <h2>Meta Advertising Solutions Designed for Canadian Businesses.</h2>
      <p>
        Meta advertising is a powerful growth solution for businesses looking to reach the right audience across Canada.
        By leveraging Facebook and Instagram’s advanced targeting capabilities, we help brands connect with high-intent
        users based on location, interests, and behavior, ensuring your message reaches those most likely to engage and
        convert.
      </p>
      <p>
        Our Meta ad strategies are built on data, creativity, and performance optimization. From compelling ad creatives
        and audience segmentation to A/B testing and retargeting, every campaign is designed to maximize visibility,
        drive qualified traffic, and improve return on ad spend for Canadian businesses.
      </p>


      <p>
        Through continuous monitoring and performance analysis, we refine campaigns to scale results and reduce wasted
        ad spend. The result is consistent lead generation, increased conversions, and measurable business growth
        through Meta advertising tailored specifically for the Canadian market.
      </p>

    </div>
    <div class="right-side-development">
    </div>

  </section>

  <section class=" contnet-section web-development">
    <h2>Sell More & Boost Your Brand</h2>

    <p>
      With RWS’s proven Meta advertising best practices, there’s no need to settle for low impressions or missed sales
      opportunities. Our social media advertising experts conduct in-depth social media audits and combine data-driven
      campaign strategies with high-impact creative ad content, including engaging posts and reel designs based on the
      latest trends.
    </p>
    <p>
      Our Meta advertising campaigns are designed to make a lasting impact on the right audience across Canada. From
      increasing brand visibility to generating high-quality leads and driving conversions, we align every campaign with
      your business goals and marketing budget. Through precise audience targeting, retargeting, and continuous
      optimization, we ensure your ads deliver measurable results
    </p>
    <p>
      At Raising Web Solutions, our team of Certified Web Designers and Developers ensures your website operates at its
      full potential, adhering to all internet regulations for optimal performance and security. With our expertise, you
      can trust that your site will run smoothly, with no risk of crashes or data display issues. iss mein
    </p>

    <button>
      <a href="">Get Free Strategy</a>
    </button>
  </section>




  <!-- common cta -->
  <section class="seo-cta">
    <h4>Launch High-Performance Meta Advertising Campaigns with a Results-Driven Agency in Canada</h4>

    <h2>Generate Qualified Leads | Increase Sales | Scale Your Business with Meta Ads</h2>

    <p class="first-chid">
      Meta advertising is a performance-driven digital marketing strategy designed to deliver measurable business
      growth.
      By leveraging Facebook and Instagram’s powerful advertising ecosystem, businesses can reach highly targeted
      Canadian
      audiences, increase brand visibility, and drive meaningful engagement that converts into real revenue.

      As a trusted Meta advertising agency in Canada, we begin every campaign with in-depth market analysis, audience
      research, and competitor insights. Using data-driven targeting and compelling ad creatives, we build customized
      Meta
      ad strategies that focus on maximizing reach, improving click-through rates, and generating high-quality leads
      across Facebook and Instagram.
    </p>

    <p class="last-child">
      Our Meta advertising approach goes beyond impressions and likes. Through continuous optimization, A/B testing,
      retargeting, and performance tracking, we ensure your ad spend delivers maximum ROI. The result is consistent lead
      generation, higher conversions, and scalable business growth tailored specifically for the Canadian market.
    </p>

    <button>
      <a href="contact-us.php">
        Contact Us
      </a>
    </button>
  </section>


  <!-- SEO SERVICES -->

  <section id="seo-service">
    <h2>Multi-Platform Meta Advertising Solutions</h2>

    <p>
      Our multi-platform Meta advertising solutions are designed to help businesses drive measurable growth through
      Facebook and Instagram while supporting brand visibility across complementary platforms. Whether you’re a startup
      or an established brand, our data-driven advertising strategies focus on audience targeting, lead generation,
      conversions, and long-term brand scalability in Canada and global markets.
    </p>

    <div class="seo-service-body">
      <div class="swiper seo-service-swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide seo-service-card">
            <h4>Facebook Advertising</h4>
            <p>
              Reach high-intent audiences with performance-focused Facebook advertising campaigns. We create targeted ad
              strategies, compelling creatives, and conversion-optimized funnels that drive leads, sales, and brand
              awareness. Our data-driven approach ensures maximum reach, engagement, and ROI.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Instagram Advertising</h4>
            <p>
              Build a powerful brand presence with visually engaging Instagram ad campaigns. From reels and stories to
              feed ads, we design creative-first strategies that capture attention, boost engagement, and convert users
              into customers through precise targeting and optimization.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Meta Retargeting Campaigns</h4>
            <p>
              Reconnect with users who have already shown interest in your brand through advanced Meta retargeting
              strategies. We use behavioral data to deliver personalized ads that increase conversions, reduce
              acquisition
              costs, and maximize campaign performance.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>LinkedIn Advertising Support</h4>
            <p>
              Complement your Meta campaigns with strategic LinkedIn advertising for B2B growth. We help businesses
              reach
              decision-makers and professionals through targeted content and paid ads that generate high-quality leads
              and build brand credibility.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Creative Ad Content & Design</h4>
            <p>
              Strong Meta advertising starts with compelling creative. We design scroll-stopping ad visuals, videos, and
              copy aligned with the latest trends to improve engagement, click-through rates, and campaign performance
              across Facebook and Instagram.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>

          <div class="swiper-slide seo-service-card">
            <h4>Paid Social Campaign</h4>
            <p>
              Maximize ROI with continuous Meta ad optimization. From A/B testing and audience refinement to performance
              tracking and scaling, we ensure your ad spend delivers consistent leads, conversions, and measurable
              business growth.
            </p>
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


  <section class="Packages">
    <h2>Affordable <span>Meta Ads</span> Packages</h2>

    <div class="Packages-container">
      <div class="Packages-card Packages-card1">
        <div class="top-bar">
          <h5>STARTER</h5>
          <span>Plan</span>
        </div>
        <div class="list-container">
          <ul>
            <li>Social Media Platforms (Choose One)</li>
            <li>FB & Insta, TikTok, LinkedIn/Twitter</li>
            <li>Target Audience</li>
            <li>Basic Selection</li>
            <li>Ad Creatives</li>
            <li>4 Ads (Images + Videos)</li>
            <li>Campaigns</li>
            <li>Single-Objective Ads</li>
            <li>Management</li>
            <li>Basic Campaign Optimization</li>
            <li>Reports</li>
            <li>Monthly Performance Summary</li>
            <li>Recommended Ad Spend</li>
            <li>CAD 600 – CAD 1,399</li>
          </ul>
        </div>

        <button>
          <a href="https://wa.me/919560034244?text=I%20want%20AI%20Meta%20Ads%20service%20price">Get Quote</a>

        </button>
      </div>



      <div class="Packages-card Packages-card2">
        <div class="top-bar">


          <h5>Standard</h5>
          <span>Plan</span>
        </div>

        <div class="list-container">
          <ul>
            <li>Social Media Platforms</li>
            <li>FB & Insta, TikTok, LinkedIn/Twitter</li>
            <li>Target Audience</li>
            <li>Advanced Targeting + A/B Testing</li>
            <li>Ad Creatives</li>
            <li>8 Ads (Images, Carousels, Videos)</li>
            <li>Campaigns</li>
            <li>Awareness, Engagement, Conversions</li>
            <li>Management</li>
            <li>Multi-Platform Optimization</li>
            <li>Reports</li>
            <li>Monthly Reports + Recommendations</li>
            <li>Recommended Ad Spend</li>
            <li>CAD 1,400 – CAD 2,999</li>
          </ul>
        </div>
        <button>
          <a href="https://wa.me/919560034244?text=I%20want%20AI%20SEO%20service%20price">Get Quote</a>
        </button>
      </div>



      <div class="Packages-card Packages-card3">
        <div class="top-bar">
          <h5>Business</h5>
          <span>Plan</span>
        </div>
        <div class="list-container">
          <ul>

            <li>Social Media Platforms</li>
            <li>FB & Insta, TikTok, LinkedIn/Twitter</li>
            <li>Target Audience</li>
            <li>Retargeting + Lookalike Audiences + A/B Tests</li>
            <li>Ad Creatives</li>
            <li>12 Ads (Reels, Videos, Carousels)</li>
            <li>Campaigns</li>
            <li>Awareness, Engagement, Conversions</li>
            <li>Management</li>
            <li>Ads Management + Community Engagement</li>
            <li>Reports</li>
            <li>Weekly Analytics + Insights</li>
            <li>Recommended Ad Spend</li>
            <li>CAD 8,000 – Onwards</li>
          </ul>
        </div>
        <button>
          <a href="https://wa.me/919560034244?text=I%20want%20AI%20SEO%20service%20price">Get Quote</a>

        </button>
      </div>
    </div>

  </section>


  <!-- Why Chose US SEO SERVICE -->

  <section id="seo-why-choose">
    <h2>Why Our Meta Ads Packages Deliver Better ROI Than Others</h2>
    <p>
      Running successful Meta Ads (Facebook & Instagram) requires more than just boosting posts. Our structured Meta Ads
      packages are designed to generate qualified leads, drive sales, and maximize ad spend efficiency. Here’s why
      businesses choose us for performance-driven Meta advertising:
    </p>

    <div class="why-choose-seo-cardcontainer">
      <div class="seo-why-choose-card">
        <img src="./images/icon/guarantee-certificate.svg" alt="guarantee-certificate">
        <h4>Proven Meta Ads Expertise</h4>
        <p>
          Our team has hands-on experience managing Meta Ads campaigns across multiple industries. We understand Meta’s
          algorithms, audience signals, and bidding strategies to ensure consistent performance and scalable results.
        </p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/hand-shake.svg" alt="hand-shake">
        <h4>Strategic Meta Ads Packages</h4>
        <p>
          Each Meta Ads package is carefully structured based on business size and goals. From campaign setup and
          audience targeting to creative planning and optimization, our packages deliver clarity and measurable growth.
        </p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/growth.svg" alt="growth">
        <h4>Performance-Focused Campaigns</h4>
        <p>
          We don’t run ads just for impressions. Our Meta Ads campaigns are optimized for real business outcomes like
          leads, sales, app installs, and conversions—ensuring every dollar works harder.
        </p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/access-multi-device.svg" alt="access-multi-device">
        <h4>Continuous Testing & Optimization</h4>
        <p>
          From A/B testing creatives to refining audiences and placements, we continuously optimize Meta Ads to improve
          CTR, reduce CPA, and maximize ROAS across all packages.
        </p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/window.svg" alt="window">
        <h4>Transparent Pricing & Ethical Practices</h4>
        <p>
          No hidden charges or misleading metrics. Our Meta Ads packages are transparent, ethical, and focused on
          sustainable growth through genuine engagement and compliant advertising practices.
        </p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/pie-chart.svg" alt="pie-chart">
        <h4>Detailed Reporting & Actionable Insights</h4>
        <p>
          We provide clear, easy-to-understand reports covering ad spend, reach, clicks, conversions, and ROI—so you
          always know how your Meta Ads investment is performing.
        </p>
      </div>
    </div>
  </section>



  <!--  -->

  <section id="Investment">
    <div class="container">
      <div class="left-side">

      </div>
      <div class="right-side">
        <h2>Why Meta Advertising is a Smart Investment for Your Business</h2>

        <p>
          In today’s performance-driven digital world, Meta advertising on platforms like Facebook and Instagram offers
          businesses unmatched targeting and reach. With billions of active users, Meta Ads allow your brand to connect
          directly with the right audience based on demographics, interests, behaviors, and intent—ensuring your message
          reaches people most likely to convert.
        </p>

        <p>
          Meta Ads are designed for measurable and scalable growth. Unlike traditional advertising, you have complete
          control over your budget, audience, and campaign objectives. From brand awareness and website traffic to lead
          generation and sales, Meta advertising delivers data-backed results with real-time performance tracking and
          optimization.
        </p>

        <p>
          Our Meta advertising strategies focus on maximizing ROI through compelling ad creatives, precise audience
          targeting, and continuous campaign optimization. We analyze user behavior, test multiple ad formats, and
          refine
          campaigns using advanced analytics to drive higher engagement, lower cost per conversion, and consistent
          growth.
        </p>

        <p>
          Whether you're launching a new brand, promoting a product, or scaling your business, Meta Ads provide a
          powerful
          platform for fast and sustainable results. Invest in professional Meta advertising services to boost
          visibility,
          generate high-quality leads, and turn clicks into loyal customers.
        </p>
      </div>
    </div>
  </section>




  <!-- Service page Faq  -->
  <section id="servie-faq" class="Faq-section">
    <h2>Need more clarity?
      <br>
      <span>Don’t worry </span>— all your Meta Ads questions are answered right here.
    </h2>

    <div class="faq-container">

      <!-- LEFT SIDE -->
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What are Meta Ads and how do they work?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Meta Ads are paid advertising campaigns run on Facebook and Instagram. They allow businesses to target
              specific audiences based on age, location, interests, behavior, and intent—helping you reach users who are
              most likely to engage, inquire, or convert.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How quickly can I see results from Meta Ads?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Meta Ads can generate visibility and leads within days. While initial results appear quickly, optimal
              performance improves over 2–4 weeks as campaigns are tested, optimized, and scaled based on real-time
              data.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you run local and geo-targeted Meta Ads?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we create highly targeted local Meta Ads using geo-location filters to reach nearby customers, making
              them ideal for local businesses, service providers, and regional campaigns.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>What types of Meta Ad campaigns do you manage?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We manage awareness, traffic, engagement, lead generation, website conversion, remarketing, and eCommerce
              sales campaigns—customized to your business goals and audience behavior.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Are Meta Ads better than organic social media marketing?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Meta Ads deliver faster and more targeted results, while organic marketing builds long-term trust.
              Combining
              both strategies ensures consistent growth, higher reach, and stronger brand visibility.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDE -->
      <div class="Faq-rightside">

        <div class="box-div">
          <div class="que-header">
            <h5>Are your Meta Ads strategies safe and policy-compliant?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Absolutely. We strictly follow Meta’s advertising policies and best practices to ensure your ads are safe,
              compliant, and approved without risking account restrictions or penalties.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide Meta Ads performance reports?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we provide detailed performance reports including impressions, clicks, leads, conversions, cost per
              result, and ROI—helping you track exactly how your ad budget is performing.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Can you optimize my existing Meta Ads campaigns?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we audit and optimize existing campaigns by improving targeting, creatives, ad copy, and bidding
              strategies to reduce costs and increase conversions.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How do you target the right audience for Meta Ads?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use advanced audience research, custom audiences, lookalike audiences, retargeting data, and behavioral
              insights to reach users most likely to take action.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Why choose Raising Web Solutions for Meta Advertising?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We specialize in ROI-driven Meta Ads strategies, combining creative excellence with data-backed
              optimization
              to generate high-quality leads, lower ad costs, and scale your business profitably.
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