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
        <h5>Search Engine Optimization</h5>

        <h1>Professional SEO Services to Boost Online Presence and Drive Results</h1>

        <p>
          We deliver result-driven SEO strategies that help your business rank higher on search engines, attract quality
          traffic, and convert visitors into customers. Our SEO solutions are tailored to your industry, competition,
          and growth goals.
        </p>

        <div class="points-list">
          <ul>
            <li>On-Page & Technical SEO</li>
            <li>Keyword Research & Strategy</li>
          </ul>
          <ul>
            <li>Content Optimization</li>
            <li>Link Building & Authority Growth</li>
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
      <h5>Expert SEO services for business growth.</h5>
      <h2>Trusted SEO Company in Canada for Long-Term Growth</h2>
      <p>
        If you’re reading this, chances are you want to improve your website’s online visibility and rank higher on
        search engines like Google and Bing. You may have heard about on-page SEO, off-page SEO, or technical SEO but
        aren’t sure where to begin. Or maybe you simply want fast, reliable SEO results—better keyword rankings,
        increased visibility, and more organic traffic to your website. That’s exactly where we come in.
      </p>
      <p>
        At Raising Websolutions, we’ve been providing high-quality SEO services in Canada for over a decade. Our
        experienced SEO specialists have worked with businesses of all sizes, from startups and local brands to large
        enterprises. If your website or online store is struggling to appear in search engine results, don’t
        worry—you’ve found the right SEO partner in Canada to help fix that.
      </p>


      <p>
        The Canada market is highly competitive, and reaching the top of Google isn’t easy. That’s why we focus on
        geo-targeted SEO strategies specifically designed for businesses in Canada, Abu Dhabi, Sharjah, and across the
        Canada. Our goal isn’t just to improve rankings—we aim to attract high-quality traffic that drives real business
        growth. Whether it’s strengthening your online reputation or increasing clicks and conversions, we’ve got you
        covered.
      </p>

    </div>
    <div class="right-side-development">

      <div class="year-exp">
        <h5>11+</h5>
        <p>Years Of Experience</p>
      </div>

      <div class="image-div-1 img-div">
        <img src="./images/15179.jpg" alt="15179">
      </div>
      <div class="div-2">
        <div class="image-div-2 img-div">
          <img
            src="./images/seo-optimization-concept-search-engine-optimization-seo-content-marketing-web-analytics-design-vector-illustration-isolated-white-background.png"
            alt="">
        </div>
        <div class="image-div-3 img-div">
          <img src="./images/4366.jpg" alt="4366">
        </div>
      </div>
    </div>

  </section>
  <!-- common cta -->
  <section class="seo-cta">
    <h4>Start Your SEO Journey with a Result-Driven SEO Company in Canada</h4>

    <h2>Get More Leads | Increase Sales | Build Strong Online Visibility</h2>

    <p>Search Engine Optimization is not a one-time activity—it’s a continuous, long-term strategy designed to grow your
      digital presence and generate real business results. True SEO success comes from combining proven techniques such
      as technical SEO to improve website performance, local SEO to reach nearby customers, and eCommerce SEO to boost
      online sales.
      As a leading SEO company in canada, we begin every campaign with a comprehensive SEO audit and in-depth
      keyword research to identify high-value search opportunities. This data-driven approach allows us to create a
      customized SEO strategy focused on sustainable rankings, consistent traffic, and long-term growth.</p>
    <button>
      <a href="contact-us.php">
        Contact Us
      </a>
    </button>

  </section>


  <!-- SEO SERVICES -->

  <section id="seo-service">
    <h2>Cutting-Edge Search Engine Optimization Services</h2>

    <p>
      We believe our wide range of digital marketing solutions can help your business succeed in any industry or target
      market. No matter the size of your business, our affordable SEO services in India are designed to drive growth.
      Explore our internet marketing services to see how we can support your success.
    </p>

    <div class="seo-service-body">
      <div class="swiper seo-service-swiper">
        <div class="swiper-wrapper">

          <div class="swiper-slide seo-service-card">
            <h4>On Page SEO </h4>
            <p>Our on-page optimization services refine your website’s structure, meta tags, and content. We ensure fast
              load times, mobile responsiveness, and improved performance. Combined with Graphic Design and Website
              Design expertise, we enhance user experience and search engine rankings.
            </p>

            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Off Page SEO </h4>
            <p>Strengthen your online presence with our off-page SEO strategies. We build authoritative backlinks,
              promote through Influencer Marketing, and drive engagement with high-quality content. These efforts help
              improve your rankings on search engines and increase website traffic.
            </p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>SEO Penalty Recovery</h4>
            <p>Recover lost rankings with our SEO penalty recovery services. We fix issues like spammy links and
              duplicate content. Our team ensures compliance with search engine optimization guidelines, helping your
              website regain visibility and authority
              .</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>SEO Migration </h4>
            <p>Ensure a smooth and secure transition during website changes with our SEO migration services. Whether you
              are updating website development, restructuring URLs, or switching domains, we manage the entire process
              carefully to maintain your search rankings and domain authority.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>SEO Copywriting </h4>
            <p>Improve search visibility and increase conversions with our SEO copywriting services. From creating
              optimized website content to publishing engaging blog posts, we focus on building trust and enhancing your
              website’s rankings on major search engines.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Local SEO Services</h4>
            <p>We help your business connect with nearby customers in canada, Abu Dhabi, and Sharjah. By optimizing your
              Google Business Profile and creating localized blog content, we improve your visibility on top search
              engines and strengthen brand awareness in your target location.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>International SEO</h4>
            <p>Take your business global with our International SEO services. We optimize your website for multilingual
              and multi-region audiences, ensuring better visibility across global search engines. Our strategic
              approach helps your brand connect with the right users in international markets and drive consistent
              growth.</p>
            <button>
              <a href="">Learn More</a>
            </button>
          </div>
          <div class="swiper-slide seo-service-card">
            <h4>Custom SEO Strategy</h4>
            <p>We develop customized SEO strategies tailored to your business objectives. Our process includes detailed
              keyword research, on-page optimization, and competitor analysis to improve search visibility. With
              data-driven insights and proven techniques, we help increase organic traffic and achieve long-term
              success.</p>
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


  <!-- LEADING SEO SERVICE -->

  <section id="Leading-seo">
    <h2>Leading SEO Agency canada for Business Growth</h2>

    <div class="Leading-seo-contnet-div">
      <div class="Leading-seo-card">
        <h3>Improve Your Website Rankings with Advanced Generative AI</h3>
        <p>At Raising Websolutions, we use advanced Generative AI technology to transform modern SEO strategies and
          position your
          website at the top of Google search results. By applying Natural Language Processing (NLP) and Latent Semantic
          Indexing (LSI) keywords, we develop high-quality, intent-focused content that search engines and users value.
          As a trusted SEO agency in Canada, our data-driven solutions enhance online visibility while generating
          qualified leads. Our AI-powered SEO approach helps reduce dependency on paid ads, lower marketing costs, and
          deliver long-term, sustainable growth.
        </p>
      </div>
      <div class="Leading-seo-card">
        <h3>AI-Powered Targeted Website Traffic</h3>
        <p>Our AI-driven SEO techniques ensure your website reaches the most relevant audience. At Raising Websolutions,
          we
          integrate Generative AI and NLP to study search behavior, market trends, and competitor performance. This
          enables us to identify powerful LSI keywords that attract high-intent visitors. Unlike paid advertising
          campaigns, organic SEO delivers stronger engagement and improved conversion rates. Recognized as a leading SEO
          company in Canada, we focus on bringing quality traffic that boosts performance and increases lead
          conversions.
        </p>
      </div>
      <div class="Leading-seo-card">
        <h3>Long-Term & Sustainable SEO Growth</h3>
        <p>Sustainable SEO is essential for long-term success, and at Raising Websolutions, we are committed to
          achieving lasting
          results for your website. Using Generative AI and advanced LSI keyword optimization, we create SEO strategies
          that evolve with changing search engine algorithms. Our NLP-driven on-page optimization ensures consistent
          rankings, while our affordable organic SEO solutions minimize reliance on Google Ads and support steady
          business growth. As a trusted SEO agency, we focus on delivering measurable, result-driven outcomes.
        </p>
      </div>
      <div class="Leading-seo-card">
        <h3>Achieve Higher ROI with AI-Enhanced SEO Strategies</h3>
        <p>By leveraging AI-optimized SEO methods, we help businesses maximize return on investment. Our strategic
          approach focuses on data insights, content optimization, and continuous performance improvement to ensure
          measurable results. With smart automation and targeted optimization, we drive consistent growth, higher
          rankings, and improved conversions for your business.
        </p>
      </div>

    </div>
  </section>


  <!-- Why Chose US SEO SERVICE -->


  <section id="seo-why-choose">
    <h2>Why our SEO Services are Better Than the Rest</h2>
    <p>We understand that navigating the complex world of SEO can be daunting. That’s why we’ve crafted a suite of best
      SEO services that stand out from the crowd. Here’s why our SEO services are second to none
    </p>

    <div class="why-choose-seo-cardcontainer">
      <div class="seo-why-choose-card">
        <img src="./images/icon/guarantee-certificate.svg" alt="guarantee-certificate">
        <h4>Proven Industry Experience</h4>
        <p>With extensive experience in the digital marketing industry, our team has refined its expertise over time.
          We’ve successfully navigated search engine algorithm changes, market transformations, and evolving digital
          trends—ensuring our SEO strategies remain effective, current, and results-driven.</p>
      </div>

      <div class="seo-why-choose-card">
        <img src="./images/icon/hand-shake.svg" alt="hand-shake">
        <h4>Expert SEO Specialists</h4>
        <p>Partnering with us means more than hiring a service—it means working with a dedicated team of SEO experts
          focused on your growth. From in-depth keyword analysis to authoritative link-building strategies, we take a
          comprehensive approach to strengthening your online visibility.</p>
      </div>
      <div class="seo-why-choose-card">
        <img src="./images/icon/growth.svg" alt="growth">
        <h4>Strong Partnerships, Real Results</h4>
        <p>We believe long-term success is built on strong client relationships. By understanding your business
          objectives and challenges, we create customized SEO solutions that deliver measurable and meaningful
          outcomes.</p>
      </div>
      <div class="seo-why-choose-card">
        <img src="./images/icon/access-multi-device.svg" alt="access-multi-device">
        <h4>Continuous Improvement Mindset</h4>
        <p>SEO is constantly changing, and standing still isn’t an option. Our team is always learning, optimizing, and
          improving our methods to ensure your business stays ahead in a competitive digital environment.</p>
      </div>
      <div class="seo-why-choose-card">
        <img src="./images/icon/window.svg" alt="window">
        <h4>Ethical & White-Hat SEO Practices</h4>
        <p>Integrity and ethics guide every strategy we implement. Unlike agencies that use risky shortcuts, we follow
          white-hat SEO techniques and industry best practices to achieve sustainable, long-term growth.</p>
      </div>
      <div class="seo-why-choose-card">
        <img src="./images/icon/pie-chart.svg" alt="pie-chart">
        <h4>Clear & Transparent Reporting</h4>
        <p>We believe in complete transparency. Through detailed performance reports, analytics, and regular updates,
          you’ll always have a clear understanding of how your SEO campaigns are performing and how your investment is
          being utilized.</p>
      </div>
    </div>
  </section>


  <!-- Our Adaptive SEO Methodology   -->

  <section id="adaptive-seo">
    <h2>Our Adaptive SEO Methodology for Sustainable Growth</h2>
    <p>At Raising Web solutions, we follow a flexible, results-focused SEO approach that delivers measurable growth. Our
      on-page and off-page SEO process adapts continuously to industry trends and algorithm updates, keeping your
      strategy effective and competitive. By combining modern SEO techniques with proven best practices, we help
      businesses achieve sustainable long-term success.
    </p>

    <h5>This is how our approach works:</h5>

    <div class="adaptive-contaniner">
      <div class="btn-container">
        <button class="btn btn1 active">Discover</button>
        <button class="btn btn2">Analyze</button>
        <button class="btn btn3">Strategize</button>
      </div>

      <div class="contnet-container">
        <div class="card card1 show">
          <p>Our process begins with <b>Data Discovery</b>. We immerse ourselves in the metrics that matter—analyzing
            your
            current online standing, competitor tactics, and market potential. This phase is centered on identifying
            high-impact keywords that directly correlate with your business goals. By understanding your specific
            selling points and hurdles, we translate raw data into a customized SEO roadmap, ensuring that every step we
            take is aligned with your long-term success.</p>

          <img src="./images/460815.jpg" alt="460815">
        </div>
        <div class="card card2">
          <p>
            After the discovery phase, we analyze the data in depth to extract insights that guide our strategy. We
            conduct a thorough audit of your website’s technical setup, on-page elements, and backlink profile to
            highlight improvement opportunities. Using advanced analytics tools, we monitor user behavior, traffic
            trends, and conversion performance to identify strengths and gaps. This approach allows us to focus on
            actions that deliver the greatest impact, ensuring our efforts are both strategic and results-driven.
          </p>

          <img src="./images/73.jpg" alt="73">
        </div>
        <div class="card card3">
          <p>With a wealth of data and insights at our disposal, we craft a robust search engine optimization marketing
            strategy designed to achieve your business objectives. This strategy encompasses both on-page and off-page
            SEO tactics, content marketing plans, and technical enhancements. Our approach is holistic, ensuring all
            aspects of your online presence work harmoniously to improve visibility and drive traffic. We set clear,
            measurable goals and timelines, aligning our strategy with your business priorities and ensuring that every
            action taken is purposeful and strategic.
          </p>

          <img src="./images/123935.jpg" alt="123935">
        </div>
      </div>

    </div>
  </section>

  <!--  -->

  <section id="Investment">
    <div class="container">
      <div class="left-side">

      </div>
      <div class="right-side">
        <h2>Why Search Engine Optimization is a Great Investment</h2>

        <p>
          In today’s competitive digital landscape, building a strong online presence is no longer optional—it’s
          essential for business growth. With thousands of websites competing for visibility, SEO (Search Engine
          Optimization) helps your brand stand out by improving your website’s rankings for relevant search terms.
          Professional SEO services increase organic traffic, enhance brand credibility, and connect your business with
          the right audience, resulting in higher-quality leads and better conversions.
        </p>

        <p>
          SEO is a long-term investment that delivers sustainable returns. Unlike traditional advertising, SEO offers a
          cost-effective approach by generating consistent organic traffic without ongoing ad spend. It also provides
          measurable insights, allowing businesses to track keyword performance, user behavior, and overall ROI through
          detailed analytics and reporting.
        </p>

        <p>
          we harness the true potential of SEO to help businesses achieve measurable online growth. Our
          experienced SEO specialists stay updated with evolving search engine algorithms and implement data-driven
          strategies tailored to your business goals—ensuring long-lasting results and improved search visibility.
        </p>

        <p>
          Whether you’re a startup, a local business, or an established enterprise, SEO is a powerful tool for long-term
          success. Strengthen your digital presence, outperform competitors, and drive meaningful growth with our
          professional SEO services. Start your journey toward digital excellence today.
        </p>
      </div>
    </div>
  </section>




  <!-- Service page Faq  -->
  <section id="servie-faq" class="Faq-section">
    <h2>Need more clarity?
      <br>
      <span>Don’t worry </span>— all your questions are answered right here.
    </h2>

    <div class="faq-container">

      <!-- LEFT SIDE -->
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What is SEO and why is it important?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              SEO helps your website rank higher on search engines, increasing organic traffic,
              brand visibility, and quality leads without relying heavily on paid advertising.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How long does it take to see SEO results?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              SEO is a long-term strategy. Most businesses start seeing improvements within
              3–6 months, depending on competition and website condition.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide local SEO services?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we optimize your business for local searches, Google Maps, and location-based
              keywords to attract nearby customers.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>What SEO techniques do you use?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use on-page SEO, technical SEO, content optimization, keyword research,
              link building, and AI-driven strategies aligned with Google guidelines.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Is SEO better than Google Ads?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              SEO delivers long-term and cost-effective growth, while Google Ads provide instant
              visibility. A balanced approach often works best.
            </p>
          </div>
        </div>

      </div>

      <!-- RIGHT SIDE -->
      <div class="Faq-rightside">

        <div class="box-div">
          <div class="que-header">
            <h5>Are your SEO practices safe and Google-approved?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we strictly follow white-hat SEO practices to ensure secure,
              penalty-free, and sustainable rankings.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide monthly SEO reports?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We provide detailed monthly reports including keyword rankings,
              traffic growth, performance insights, and recommendations.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Can you optimize my existing website?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we audit and optimize existing websites by improving technical structure,
              content quality, page speed, and overall SEO performance.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How do you select the right keywords?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We use advanced keyword research tools to target high-intent,
              low-competition keywords aligned with your business goals.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Why choose Raising Web solutions for SEO services?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We deliver AI-powered, data-driven SEO strategies focused on sustainable growth,
              higher rankings, and measurable business results.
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