<?php
// images/img folder se sari images auto load
$images = glob("images/ima/*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);
?>

<?php
// images/img folder se sari images auto load
$images_logo = glob("images/logo/*.{jpg,jpeg,png,webp,gif}", GLOB_BRACE);
?>
<?php include 'includes/config.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <!-- Common Header Link -->
  <?php include 'includes/common-header.php'; ?>
</head>

<body>

  <!-- =============== HEADER ====================== -->
  <?php include 'includes/header.php'; ?>


  <!-- =============== HERO SECTION ====================== -->
  <section class="hero-section">
    <div class="left-side-section">

      <h1> <b>Best</b><span> Digital <br> Marketing <br class="hide">Agency in Canada.</span></h1>

      <p>
        With 11+ years of experience serving Canada and a 90% client retention rate, we offer SEO, social media, web
        design, and eCommerce services that ensure steady, measurable growth.
      </p>


      <h5>What you can expect from us</h5>
      <div class="expect-from">
        <li>Growth Strategies Focused on ROI</li>
        <li>Clear, Fast & Measurable Results</li>
        <li> SEO, Social Media & Web Solutions</li>
        <li>Experienced In-House Team</li>
      </div>

      <div class="btns-div">
        <button><span>Discover Our Work</span></button>
        <button onclick="Call_to_action()"><span>Get a Free Consultation</span></button>
      </div>

    </div>
    <div class="right-side-section">

      <img src="./images/canada.png" alt="" class="canda-img">
      <img src="./images/hero-business-man.png" alt="" class="hero-image-man">
      <img src="./images/social-media-logo-frame.png" alt="" class="social-media-logo-frame">

      <div class="grow-card">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
          height="25" width="25">
          <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v18h18M7 14l4-4 3 3 5-5" />
        </svg>

        <div style="display: flex; gap: 6px; align-items: center;">
          <p>Growth </p> <span style="font-size: 13px;">150%</span>
        </div>
      </div>
      <div class="seo-card">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="25" height="25">
          <path
            d="M10.5 3c4.14 0 7.5 3.36 7.5 7.5S14.64 18 10.5 18c-1.77 0-3.37-.61-4.66-1.64l-4.74 4.74a1 1 0 0 1-1.42-1.42l4.74-4.74A7.464 7.464 0 0 1 3 10.5C3 6.36 6.36 3 10.5 3zm0 2C7.46 5 5 7.46 5 10.5S7.46 16 10.5 16 16 13.54 16 10.5 13.54 5 10.5 5z" />
        </svg>
        <p>Seo optimized</p>
      </div>


    </div>
  </section>


  <!-- =============== SERVICE SILDER LIST ====================== -->

  <aside class="list-slide">
    <div class="slide-track">
      <div class="star-text">
        <p>Web Development</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>SEO Services</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Social Media Marketing</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>eCommerce Solutions</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Branding & Identity</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Content Creation</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Digital Strategy</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Online Advertising</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Email Marketing</p><span><i class="fa-solid fa-star"></i></span>
      </div>
      <div class="star-text">
        <p>Analytics & Reporting</p><span><i class="fa-solid fa-star"></i></span>
      </div>
    </div>
  </aside>

  <!-- =============== ABOUT SECTION ====================== -->

  <section class="new-about-section">
    <div class="left-section">
      <img src="./images/digitaltree.webp" alt="" width="">
    </div>
    <div class="right-section">
      <div class="title-div">
        <h6>Get to Know Us</h6>
        <div class="underline">
          <div class="flow-track"></div>
        </div>
      </div>

      <h2>Struggling to Get Real Results Online? <span>Raising Websolutions</span> Has the Solution.</h2>
      <p>
        Most people come across businesses online well before making direct contact. When your digital platforms are not
        working together, potential opportunities are lost. Raising Web Solutions Pvt Ltd aligns your SEO, social media,
        paid advertising, and website into one clear strategy designed to boost visibility and drive growth for
        businesses
        across Canada.
      </p>

      <p>
        Digital marketing delivers the best results when it is consistently refined and optimized. Raising Web Solutions
        Pvt
        Ltd manages regular updates, performance tracking, and ongoing improvements to ensure your campaigns remain
        effective,
        goal-focused, and competitive within the Canadian market.
      </p>

    </div>

  </section>

  <!-- =============== FIRST HOME PAGE CTA ====================== -->
  <section class="cta-section">
    <div class="left-side">
      <h4>Get Fast & Reliable Services <br> Across Canada</h4>

      <p>
        Our expert team is ready to assist you with top-quality solutions tailored for Canadian businesses and
        homeowners. Enter your phone number below and our team will contact you shortly.
      </p>

      <div class="phone-div">
        <img src="./images/canada_6211324.svg" alt="Canada">

        <input type="text" id="canadaPhone" placeholder="+1 (647) 555-1298" maxlength="18" />

        <button class="Request">Request a Call Back</button>
        <button class="send-btn">Send</button>
      </div>
    </div>

    <div class="right-side"></div>
  </section>



  <!-- =============== SERVICE SECTION ====================== -->
  <section class="service-section">

    <div class="left_side">
      <div class="image-wrapper">
        <div class="service-image-box">
          <img src="./images/106626.jpg" />
        </div>
        <div class="service-image-box">
          <img src="./images/Gemini_Generated_Image_qy9ohdqy9ohdqy9o.webp" />
        </div>
        <div class="service-image-box">
          <img src="./images/Gemini_Generated_Image_ok9ezyok9ezyok9e.webp" />
        </div>
        <div class="service-image-box">
          <img src="./images/Gemini_Generated_Image_b8q8r8b8q8r8b8q8.webp" />
        </div>
        <div class="service-image-box">
          <img src="./images/Gemini_Generated_Image_ldumr3ldumr3ldum.webp" />
        </div>
      </div>
    </div>
    <div class="right_side">

      <div class="service-block" id="service-1">

        <div class="image-div-table">
          <img src="./images/106626.jpg" />
        </div>

        <h3>Your <span>One-Stop</span> Digital Marketing Company in Canada.</h3>
        <p>
          Businesses across Canada often work with separate teams for SEO, social media, paid ads, and website
          management — which slows down digital growth and makes it harder to manage.
          Our expert digital marketing services in Canada bring all these efforts together into one coordinated system.
          You get a clear plan, one team handling everything, and simple, transparent updates that help you understand
          how your marketing is performing at every stage.
        </p>

        <p>
          By managing SEO improvements, PPC campaigns, content marketing, website optimization, and branding in one
          place, we make your online growth faster and more effective.
          This unified approach removes delays, reduces confusion, and ensures you’re not dealing with multiple agencies
          or vendors. It also helps your brand deliver a smoother experience for customers, leading to stronger
          engagement and better results across Canada and North America.
        </p>

        <p>With our all-in-one digital marketing services, you get faster growth, clearer insights, and better ROI
          across Canada.
        </p>

        <button>
          <a href="">Read More</a>

        </button>
      </div>

      <div class="service-block" id="service-2">
        <div class="image-div-table">
          <img src="./images/Gemini_Generated_Image_qy9ohdqy9ohdqy9o.webp" />
        </div>

        <h5>Website Design & Development</h5>
        <p>Your website is often the first impression customers have of your brand, so it must load fast, look
          professional, and make it easy for people in Canada to take action.
          Our website design services in Canada focus on creating clean, modern, and high-performing websites that
          support real business growth. Whether you're a startup or an established company, we build English and French
          websites that feel intuitive, trustworthy, and designed to convert Canadian visitors into customers.
        </p>

        <ul>
          <li>
            <strong>Custom Website Design:</strong> We design your website to match your brand identity, target
            audience, and business goals — ensuring every page is clean, modern, and easy to navigate on any device.
          </li>
          <li>
            <strong>Responsive Web Design:</strong>
            Your website is fully optimized for desktop, mobile, and tablet, giving visitors across Canada a fast,
            smooth, and consistent browsing experience anywhere they go.
          </li>
          <li>
            <strong>SEO Ready & Content Rich:</strong> Every website we build includes a strong SEO structure and
            high-quality English/French optimized content tailored for Canadian search trends — giving your business a
            solid foundation for better Google rankings at no extra cost.
          </li>

          <li>
            <strong>Free Ongoing Support:</strong>
            Our team handles updates, performance improvements, security checks, and routine fixes to keep your website
            stable, secure, and performing at its best throughout the year.
          </li>
        </ul>

        <button>
          <a href="">Read More</a>

        </button>

      </div>

      <div class="service-block" id="service-3">

        <div class="image-div-table">
          <img src="./images/Gemini_Generated_Image_ok9ezyok9ezyok9e.webp" />
        </div>
        <h5>Social Media Marketing – SMM</h5>

        <p>
          Your audience in Canada spends hours each day on social media platforms, and your brand needs content that
          captures attention, builds trust, and drives real results.
          We create English and French social media content that increases engagement, strengthens brand visibility, and
          supports lead generation across the platforms your customers use the most.
        </p>

        <ul>
          <li>
            <strong>Social Media Strategy:</strong>
            We build clear, data-driven strategies tailored to your goals, Canadian market trends, and audience
            behavior.
          </li>
          <li>
            <strong>Full Social Media Management:</strong>
            We handle scheduling, posting, engagement, customer interactions, and content approvals to keep your social
            presence consistent and effective.
          </li>
          <li>
            <strong>Creative Production:</strong>
            We create reels, short videos, graphics, carousels, and brand-focused visuals designed to keep your feed
            active, modern, and engaging.
          </li>

          <li>
            <strong>Social Media Ads:</strong>
            We run high-performing ad campaigns on Instagram, Facebook, TikTok, and LinkedIn to increase reach,
            engagement, and conversions across Canada.
          </li>

          <li>
            <strong>Influencer Marketing:</strong>
            We connect your brand with influencers who align naturally with your audience, helping you expand
            visibility, build trust, and increase credibility.
          </li>

        </ul>

        <button>
          <a href="">Read More</a>

        </button>
      </div>

      <div class="service-block" id="service-4">

        <div class="image-div-table">
          <img src="./images/Gemini_Generated_Image_b8q8r8b8q8r8b8q8.webp" />

        </div>

        <h5>Search Engine Optimization – SEO</h5>
        <p>
          Your customers in Canada search everywhere — on Google and now also on ChatGPT, Google Gemini, Perplexity, and
          Microsoft Copilot.
          That’s why our SEO services in Canada focus on strengthening your visibility across traditional search engines
          and AI-powered answer platforms.
        </p>

        <ul>
          <li>
            <strong>Clear SEO Strategy:</strong>
            Built around what people in Canada search for and the questions they ask AI tools.
          </li>

          <li>
            <strong>Technical SEO:</strong>
            We fix speed issues, structural errors, and indexing problems so search engines and AI systems can easily
            understand your website.
          </li>
          <li>
            <strong>On-Page SEO:</strong>
            Optimized content, metadata, headings, and internal links that improve relevance and visibility.
          </li>

          <li>
            <strong>Off-Page SEO:</strong>
            High-quality link building, digital PR, and brand mentions that support long-term authority and ranking
            growth.
          </li>

          <li>
            <strong>Local SEO:</strong>
            Boost visibility on Google Maps, local keywords, and nearby Canadian search results for your service areas.
          </li>

          <li>
            <strong>Search Engine Marketing – SEM:</strong>
            Google Ads campaigns designed to bring immediate traffic and leads while organic SEO continues to build
            strong momentum.
          </li>
        </ul>

        <button>
          <a href="">Read More</a>

        </button>
      </div>

      <div class="service-block" id="service-5">
        <div class="image-div-table">
          <img src="./images/Gemini_Generated_Image_ldumr3ldumr3ldum.webp" />
        </div>

        <h5>eCommerce Solutions</h5>
        <p>
          Your online store should make buying simple. We build eCommerce websites that load fast, showcase your
          products clearly, and guide customers smoothly from browsing to checkout. Our eCommerce development services
          in Dubai focus on creating English and Arabic online stores that are optimized for higher conversions, mobile
          performance, and long-term growth.
        </p>

        <ul>
          <li><strong>Strategic eCommerce Planning:</strong> We review your catalog, pricing, audience, and competitors
            to create a clear structure that supports successful online selling.</li>

          <li><strong>Shopify, Woo Commerce & Custom Development:</strong> We develop stable, scalable, and
            easy-to-manage online stores on the platform that best fits your business needs.</li>

          <li><strong>Mobile App Development:</strong> We turn your eCommerce store into a fast, easy-to-use mobile
            application so customers can browse and checkout smoothly on any device.</li>

          <li><strong>Payment Gateway Integration:</strong> We set up secure, trusted, and United Arab Emirates
            compliant payment gateways so customers can pay easily and confidently.</li>

          <li><strong>System Integration:</strong> We connect your store with delivery partners, inventory tools, CRM
            systems, and other platforms you use every day to streamline your operations.</li>
        </ul>

        <button>
          <a href="">Read More</a>

        </button>
      </div>
    </div>
  </section>


  <!-- =============== COMPANIES LOGO SECTION ====================== -->
  <section class="companies">
    <h2>
      The Trusted <span>Digital Partner</span> for <br />
      Businesses Worldwide
    </h2>

    <p>
      We help businesses worldwide build a strong digital presence through modern websites,
      creative design, and effective marketing solutions. Our team delivers reliable,
      high-quality results that boost growth and brand trust.
      Partner with us to take your business to the next level.
    </p>

    <div class="company-list-wrap">
      <div class="logo-wrapper">
        <?php foreach ($images_logo as $img): ?>
          <div class="logo">
            <img src="<?= $img ?>" alt="Company Logo">
          </div>
        <?php endforeach; ?>
      </div>

      <div class="logo-wrapper-2">
        <?php foreach ($images_logo as $img): ?>
          <div class="logo">
            <img src="<?= $img ?>" alt="Company Logo">
          </div>
        <?php endforeach; ?>
      </div>
    </div>

  </section>



  <!-- =============== PORTFOLIO SECTION ====================== -->

  <section class="portfolio">
    <h2>Explore Our Creations</h2>
    <p>Each project reflects our commitment to quality, creativity, and innovation. We focus on delivering solutions
      that not only look great but also drive real results. Our work showcases the trust businesses place in us to bring
      their ideas to life with excellence.
    </p>
    <div class="portfolio-container">
      <div class="portfolio-box portfolio-box1">
        <img src="./images/ima/screencapture-zirconinteriors-ca-2025-12-15-15_22_06.webp" alt="zirconinteriors">

        <div class="overloy-div">
          <span>development</span>
          <span>seo</span>
          <span>SMM</span>
          <span>PPC</span>
        </div>
      </div>

      <div class="portfolio-box portfolio-box1">
        <img src="./images/ima/tajprivatetours.webp" alt="zirconinteriors">
        <div class="overloy-div">
          <span>development</span>
          <span>seo</span>
          <span>SMM</span>
          <span>PPC</span>
        </div>
      </div>
      <div class="portfolio-box portfolio-box1">
        <img src="./images/ima/phalifestream.webp" alt="phalifestream">
        <div class="overloy-div">
          <span>development</span>
          <span>seo</span>
          <span>SMM</span>
          <span>PPC</span>
        </div>
      </div>
      <div class="portfolio-box portfolio-box1">
        <img src="./images/ima/bluestreampools.webp" alt="phalifestream">
        <div class="overloy-div">
          <span>development</span>
          <span>seo</span>
          <span>SMM</span>
          <span>PPC</span>
        </div>
      </div>
      <div class="portfolio-box portfolio-box1">
        <img src="./images/ima/thehairperfect.webp" alt="phalifestream">
        <div class="overloy-div">
          <span>development</span>
          <span>seo</span>
          <span>SMM</span>
          <span>PPC</span>
        </div>
      </div>
      <div class="portfolio-box portfolio-box1">
        <img src="./images/ima/tanresources.webp" alt="phalifestream">
        <div class="overloy-div">
          <span>development</span>
          <span>seo</span>
          <span>SMM</span>
          <span>PPC</span>
        </div>
      </div>


    </div>

    <div style=" display:  flex; justify-content: center;">
      <button>View All</button>
    </div>
  </section>



  <!-- =============== GROW BUSINESS ====================== -->
  <section class="grow-business">
    <div class="grow-container">
      <div class="grow-card">
        <div class="leftside">
          <h2>How We Help Your Business Grow</h2>
          <p>
            We help businesses grow by enhancing visibility, increasing engagement, and building a strong digital
            presence.
          </p>
          <div class="list-box">
            <div class="que">
              <h4>Improve Sales Performance</h4>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="ans">
              We refine your targeting, messaging, and digital campaigns to support higher revenue across key digital
              channels.
            </div>
          </div>
          <div class="list-box">
            <div class="que">
              <h4>Generate More Qualified Leads</h4>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="ans">
              We build structured lead-generation systems that attract relevant, ready-to-convert customers.
            </div>
          </div>
          <div class="list-box">
            <div class="que">
              <h4>Strengthen your Online Visibility</h4>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="ans">
              We enhance your brand presence through clearer messaging, improved content strategy, and consistent
              activity across platforms.
            </div>
          </div>
          <div class="list-box">
            <div class="que">
              <h4>Get Clarity on your Marketing Direction</h4>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="ans">
              We define a unified digital plan that aligns your goals, channels, and priorities with a clear path
              forward.
            </div>
          </div>
          <div class="list-box">
            <div class="que">
              <h4>Increase Website Conversions</h4>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="ans">
              We improve user experience, page flow, and calls-to-action to convert visitors into inquiries and sales.
            </div>
          </div>
          <div class="list-box">
            <div class="que">
              <h4>Enhance Performance Across Digital Channels</h4>
              <i class="fa-solid fa-caret-down"></i>
            </div>
            <div class="ans">
              We manage SEO, paid ads, and social media campaigns that drive stronger visibility, organic traffic, and
              engagement.
            </div>
          </div>


          <div class="btn-div">
            <button>
              get free consultation
            </button>
          </div>
        </div>


        <div class="rightside">
          <img src="./images/play_9351660.png" alt="">
        </div>
      </div>
    </div>
  </section>


  <!-- =============== Industries SERVE ====================== -->
  <section class="industries-serve">
    <div class="left-side">
      <h2>Industries We Stand Behind</h2>
      <p>
        We are a web & development and mobile application development agency that has experience in gathering client
        needs and then developing the best solutions to meet them. After testing, we launch our work in the market and
        make it taste successful for our clients by providing the best services that are accessible at affordable rates.
      </p>

      <div class="industries-list">
        <div class="box box-1">
          <div class="icon-div">
            <lottie-player src="./images/health.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>Healthcare</p>
        </div>
        <!--  -->
        <div class="box box-2">
          <div class="icon-div">
            <lottie-player src="./images/ebook_19026278.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>
            Education e‑Learning
          </p>
        </div>
        <!--  -->
        <div class="box box-3">
          <div class="icon-div">
            <lottie-player src="./images/video-player_19034752.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>Media & Entertainment</p>
        </div>
        <!--  -->
        <div class="box box-4">
          <div class="icon-div">
            <lottie-player src="./images/online-store_17905411.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>E‑commerce</p>
        </div>

        <!--  -->
        <div class="box box-5">
          <div class="icon-div">
            <lottie-player src="./images/bank_18818462.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>Banking & Finance</p>
        </div>

        <!--  -->

        <div class="box box-6">
          <div class="icon-div">
            <lottie-player src="./images/solo-traveller_17270739.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>Tour & Travels</p>
        </div>

        <!--  -->

        <div class="box box-7">
          <div class="icon-div">
            <lottie-player src="./images/pallets_11614815.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>Logistics</p>
        </div>
        <!--  -->
        <div class="box box-7">
          <div class="icon-div">
            <lottie-player src="./images/content-media_15594441.json" background="transparent" speed="1"
              style="width: 60px; height: 60px;" loop autoplay>
            </lottie-player>
          </div>
          <p>Social Networking</p>
        </div>


      </div>
    </div>

    <div class="iwss-center_020">
      <div class="iwss-bg-ring_020"></div>
      <div class="iwss-ring-container_020">
        <div class="iwss-icon_020">
          <lottie-player src="./images/health.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/ebook_19026278.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/video-player_19034752.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/online-store_17905411.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/bank_18818462.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/solo-traveller_17270739.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/pallets_11614815.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
        <div class="iwss-icon_020">
          <lottie-player src="./images/content-media_15594441.json" background="transparent" speed="1"
            style="width: 60px; height: 60px;" loop autoplay>
          </lottie-player>
        </div>
      </div>
      <div class="iwss-center-logo_020">
        <img src="https://cdn-icons-png.flaticon.com/512/1148/1148006.png" alt="Industries" width="28">
        <p>Industries<br>We Serve</p>
      </div>
    </div>
  </section>


  <!-- =============== BLOG SECTION ====================== -->
  <section class="blog-section">
    <h2>Stay Updated with Our <br> <span> Latest Blogs</span> </h2>
    <div class="body">
      <div class="blog-container swiper ">
        <div class="slider  card-wrapper">
          <div class="slides swiper-wrapper">
            <div class="card card-1 swiper-slide">
              <div class="imge-div">
                <img src="./images/20348.jpg" alt="">
                <h5>Breaking the Network Barrier: Can Arattai Challenge WhatsApp’s Dominance?</h5>

                <p>In India’s fast-moving digital ecosystem, a new messaging platform, Arattai, is beginning to draw
                  attention. Positioned as a privacy-first alternative, it enters a market dominated by an established
                  giant.
                </p>

                <div class="post-div">

                  <p>
                    <i class="fa-solid fa-user"></i>
                    <span>Raising Web Solutions</span>
                  </p>

                  <p>
                    <i class="fa-solid fa-clock"></i>
                    <span>13/12/2025</span>
                  </p>
                </div>

              </div>
            </div>
            <div class="card card-1 swiper-slide">
              <div class="imge-div">
                <img src="./images/83.jpg" alt="">
                <h5>Breaking the Network Barrier: Can Arattai Challenge WhatsApp’s Dominance?</h5>

                <p>In India’s fast-moving digital ecosystem, a new messaging platform, Arattai, is beginning to draw
                  attention. Positioned as a privacy-first alternative, it enters a market dominated by an established
                  giant.
                </p>

                <div class="post-div">

                  <p>
                    <i class="fa-solid fa-user"></i>
                    <span>Raising Web Solutions</span>
                  </p>

                  <p>
                    <i class="fa-solid fa-clock"></i>
                    <span>13/12/2025</span>
                  </p>
                </div>

              </div>
            </div>
            <div class="card card-1 swiper-slide">
              <div class="imge-div">
                <img src="./images/3781925_46747.jpg" alt="">
                <h5>Breaking the Network Barrier: Can Arattai Challenge WhatsApp’s Dominance?</h5>

                <p>In India’s fast-moving digital ecosystem, a new messaging platform, Arattai, is beginning to draw
                  attention. Positioned as a privacy-first alternative, it enters a market dominated by an established
                  giant.
                </p>

                <div class="post-div">

                  <p>
                    <i class="fa-solid fa-user"></i>
                    <span>Raising Web Solutions</span>
                  </p>

                  <p>
                    <i class="fa-solid fa-clock"></i>
                    <span>13/12/2025</span>
                  </p>
                </div>

              </div>
            </div>
            <div class="card card-1 swiper-slide">
              <div class="imge-div">
                <img src="./images/6051735_61531.jpg" alt="">
                <h5>Breaking the Network Barrier: Can Arattai Challenge WhatsApp’s Dominance?</h5>

                <p>In India’s fast-moving digital ecosystem, a new messaging platform, Arattai, is beginning to draw
                  attention. Positioned as a privacy-first alternative, it enters a market dominated by an established
                  giant.
                </p>

                <div class="post-div">

                  <p>
                    <i class="fa-solid fa-user"></i>
                    <span>Raising Web Solutions</span>
                  </p>

                  <p>
                    <i class="fa-solid fa-clock"></i>
                    <span>13/12/2025</span>
                  </p>
                </div>

              </div>
            </div>
            <div class="card card-1 swiper-slide">
              <div class="imge-div">
                <img src="./images/20348.jpg" alt="">
                <h5>Breaking the Network Barrier: Can Arattai Challenge WhatsApp’s Dominance?</h5>

                <p>In India’s fast-moving digital ecosystem, a new messaging platform, Arattai, is beginning to draw
                  attention. Positioned as a privacy-first alternative, it enters a market dominated by an established
                  giant.
                </p>

                <div class="post-div">

                  <p>
                    <i class="fa-solid fa-user"></i>
                    <span>Raising Web Solutions</span>
                  </p>

                  <p>
                    <i class="fa-solid fa-clock"></i>
                    <span>13/12/2025</span>
                  </p>
                </div>

              </div>
            </div>
            <div class="card card-1 swiper-slide">
              <div class="imge-div">
                <img src="./images/20348.jpg" alt="">
                <h5>Breaking the Network Barrier: Can Arattai Challenge WhatsApp’s Dominance?</h5>

                <p>In India’s fast-moving digital ecosystem, a new messaging platform, Arattai, is beginning to draw
                  attention. Positioned as a privacy-first alternative, it enters a market dominated by an established
                  giant.
                </p>

                <div class="post-div">

                  <p>
                    <i class="fa-solid fa-user"></i>
                    <span>Raising Web Solutions</span>
                  </p>

                  <p>
                    <i class="fa-solid fa-clock"></i>
                    <span>13/12/2025</span>
                  </p>
                </div>

              </div>
            </div>
          </div>



          <div class="swiper-pagination"></div>

          <!-- If we need navigation buttons -->
          <div class="swiper-button-prev">
            <i class="fa-solid fa-angle-left"></i>
          </div>

          <div class="swiper-button-next">
            <i class="fa-solid fa-angle-right"></i>
          </div>

        </div>
      </div>
    </div>

  </section>


  <!-- =============== WHY CHOOSE US ====================== -->
  <section class="why-choose-us">
    <div class="leftside">
      <div class="title-div center">
        <h6>why choose us</h6>
        <div class="underline">
          <div class="flow-track"></div>
        </div>
      </div>
      <h2>Why We’re the Right Partner for <span>Your Business <br> Success</span> and Growth</h2>
      <p>
        We believe real success comes from strong partnerships. Our approach combines strategy, creativity, and
        technology to deliver solutions that help your business grow, compete, and succeed in today’s digital landscape.
        Every project we take on is focused on performance, reliability, and measurable results.
      </p>
      <div class="list">
        <div class="content-div">
          <div class="icon-div">
            <img src="./images/effectiveness_18624359.svg" alt="">
          </div>
          <div class="content">
            <h4>Result-Driven Strategy</h4>
            <p>We don’t just build websites or run campaigns — we focus on measurable results. Every design, feature,
              and marketing strategy is aligned with your business goals, growth, and ROI.p>
          </div>
        </div>


        <div class="content-div">
          <div class="icon-div">
            <img src="./images/global_1528720.svg" alt="">
          </div>
          <div class="content">
            <h4>Expertise Across Web & Digital Marketing</h4>
            <p>From high-performance websites to SEO, paid ads, and social media marketing — our team delivers
              end-to-end digital solutions under one roof.</p>
          </div>
        </div>

        <div class="content-div">
          <div class="icon-div">
            <img src="./images/problem-solving_17920984.svg" alt="">
          </div>
          <div class="content">
            <h4>Custom Solutions, Not Templates</h4>
            <p>Every business is unique. We create tailor-made websites and marketing strategies that reflect your brand
              identity and connect with your target audience.</p>
          </div>
        </div>

        <div class="content-div">
          <div class="icon-div">
            <img src="./images/relationship_15369039.svg" alt="">
          </div>
          <div class="content">
            <h4>Long-Term Growth Partnership</h4>
            <p>We believe in building long-term relationships, not one-time projects. Continuous optimization,
              transparent communication, and ongoing support ensure your business keeps growing.</p>
          </div>
        </div>
      </div>


      <div class="btn-div">
        <button onclick="Call_to_action()">Let’s Build Your Website</button>

        <button onclick="whatshap_message()"> <i class="fa-brands fa-whatsapp"></i> Connect on WhatsApp</button>
      </div>
    </div>
  </section>

  <!-- =============== FAQ SECTION ====================== -->

  <section class="Faq-section">
    <h2>Frequently Asked Questions</h2>

    <div class="faq-container">
      <!-- LEFT SIDE -->
      <div class="Faq-leftside">

        <div class="box-div">
          <div class="que-header">
            <h5>What digital marketing services do you provide?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              We offer result-driven digital marketing services including SEO, Google Ads, social media marketing,
              content marketing, and online brand promotion to help businesses grow online.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you provide website design and development services?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we design and develop responsive, fast, and user-friendly websites tailored to your business
              goals using modern technologies.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Is SEO included in your website development process?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Absolutely. Every website we build is SEO-friendly and optimized from day one to improve search
              engine visibility.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Can you improve or redesign an existing website?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we provide website redesign, performance optimization, UI/UX improvements, and speed
              enhancements for existing websites.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you offer complete digital solutions for businesses?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we deliver end-to-end digital solutions including branding, website development, digital
              marketing, and ongoing technical support.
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
              The development timeline depends on project requirements, but most websites are completed within
              2–4 weeks.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Do you manage Google Ads and paid marketing campaigns?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, we create and manage high-performing Google Ads and paid campaigns focused on maximizing ROI
              and generating quality leads.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>Will my website be mobile-friendly?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Yes, all our websites are fully responsive and optimized for mobile, tablet, and desktop devices.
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
              Yes, we offer ongoing maintenance, security updates, backups, and performance monitoring to keep
              your website running smoothly.
            </p>
          </div>
        </div>

        <div class="box-div">
          <div class="que-header">
            <h5>How can I get started with your services?</h5>
            <i class="fa-solid fa-caret-down"></i>
          </div>
          <div class="ans">
            <p>
              Simply contact our team via phone or WhatsApp, and we’ll guide you with the best digital marketing
              and development strategy for your business.
            </p>
          </div>
        </div>

      </div>
    </div>

    <!-- CTA -->
    <div class="faq-cta-section">
      <h4>
        Have more questions? <br>
        Connect with our team for clear answers and expert guidance.
      </h4>

      <div class="btn-div">
        <button onclick="Call_to_action()"><i class="fa-solid fa-phone"></i> Speak With Our Team</button>
        <button onclick="whatshap_message()"><i class="fa-brands fa-whatsapp"></i> Get Instant Support</button>
      </div>
    </div>
  </section>



  <!-- =================== FOOTER ========================= -->

  <?php include 'includes/footer.php'; ?>



  <script src="./calls-to-action.js"></script>
  <!-- JS LINK -->
  <?php include 'includes/common-JS-link.php'; ?>


  <!-- SLIDER JS FUNCTION -->
  <script>
    const track = document.querySelector(".slide-track");
    const items = track.innerHTML; // original items

    // Duplicate once
    track.innerHTML += items;

    const flow = document.querySelector(".flow-track");
    const flowItems = flow.innerHTML;
    // Duplicate once
    flow.innerHTML += flowItems;


    // LOGO SLIDER
    const wrap = document.querySelector(".logo-wrapper");
    wrap.innerHTML += wrap.innerHTML

    const track2 = document.querySelector(".logo-wrapper-2");
    track2.innerHTML += track2.innerHTML;
  </script>

  <!-- ================= SERVICE BLOCK UP AND DOWN ANIMATION JS FUNCTION ============== -->

  <!-- ================= FAQ JS FUNCTION ============== -->
  <script>
    const faqItems = document.querySelectorAll(".faq-box");
    faqItems.forEach((item) => {
      const header = item.querySelector(".faq-header");

      header.addEventListener("click", () => {

        // Pehle sab close karo
        faqItems.forEach((i) => {
          if (i !== item) {
            i.classList.remove("active");
          }
        });

        // Ab jis par click kiya usko toggle karo
        item.classList.toggle("active");
      });
    });


    // ================= GROW BUSINESS JS FUNCTION ==============

    const listBoxes = document.querySelectorAll(".list-box");

    listBoxes.forEach((box) => {
      const que = box.querySelector(".que");
      const ans = box.querySelector(".ans");
      const icon = box.querySelector(".fa-solid")


      que.addEventListener("click", () => {

        // sab close karo except current
        listBoxes.forEach((item) => {
          if (item !== box) {
            item.querySelector(".ans").classList.remove("active");
            item.querySelector(".fa-solid").classList.remove("active");
          }
        });

        // current toggle
        ans.classList.toggle("active");
        icon.classList.toggle("active")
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