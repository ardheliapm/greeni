<?php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greeni Agro Konsultan</title> 
    <link rel="icon" href="assets/logos/logo_sm.jpg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9fa;
        }

        h2 {
            font-weight: 700;
            color: #155724;
        }

        section {
            padding-top: 60px;
            padding-bottom: 60px;
        }

        .card-title {
            color: #198754;
        }

        .card {
            transition: transform 0.3s ease-in-out;
        }
        .card:hover {
            transform: translateY(-5px);
        }

        
        /* Floating Buttons */
        .floating-icons {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 9999;
        }

        .floating-icons a {
            width: 50px;
            height: 50px;
            background-color: #25D366; /* WhatsApp green */
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.3);
            transition: transform 0.2s ease, opacity 0.2s ease;
            text-decoration: none;
        }

        .floating-icons a.instagram {
            background-color: #E1306C; /* Instagram pink */
        }

        .floating-icons a:hover {
            transform: scale(1.1);
            opacity: 0.9;
        }
    </style>
</head>
<body>

<header class="bg-white border-bottom sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="assets/logos/logo_sm.jpg" alt="Agro Konsultan Logo" style="width: 50px;" class="me-2">
                <h3 class="h4 mb-0 fw-bold montserrat">Greeni Agro Konsultan</h3>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/">Home</a></li>
                    <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#products">Our Products</a></li>
                    <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#services">Our Services</a></li>
                    <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#projects">Projects</a></li>
                    <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#partnership">Partnership</a></li>
                    <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#contacts">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container my-5">

    <section id="about" class="mb-2" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-md-9">
                <h2 class="mb-3 text-center">About Us</h2>
                <p class="custom-justify">PT Greeni Agro Konsultan is an agro-consulting and trading company committed to 
                    bridging smallholder producers and sustainable markets. We work across Indonesia 
                    with a focus on sustainability, community empowerment, and agro-marine innovation.
                    <br><br>
                    We offer end-to-end sourcing, trade facilitation, and development services for 
                    natural products—from the land and the sea.
                </p>
            </div>
            <div class="col-md-3">
                <img src="assets/logos/logo_sm.jpg" alt="About Agro Konsultan" class="img-fluid rounded shadow" style="width: 200px; height: auto;">
            </div>
        </div>
    </section>

    <section id="products" class="mb-2" data-aos="fade-right">
        <h2 class="mb-1 text-center">Our Products</h2>
        <p>Main Commodities:</p>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
            <div class="col text-center">
                <img src="assets/exp/coffee.jpg" class="img-fluid rounded mb-2" alt="Kopi">
                <h5 class="fw-bold mb-0">Specialty Coffee </h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">Highland-grown in North Kalimantan</p>
                </div>
            </div>
            <div class="col text-center">
                <img src="assets/exp/cocoa.jpg" class="img-fluid rounded mb-2" alt="Rempah">
                <h5 class="fw-bold mb-0">Cocoa Beans</h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">Cultivated through forest-friendly systems</p>
                </div>
            </div>
            <div class="col text-center">
                <img src="assets/exp/clove.jpg" class="img-fluid rounded mb-2" alt="Sayuran">
                <h5 class="fw-bold mb-0">Clove</h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">From traditional plantations in Kalimantan</p>
                </div>
            </div>
            <div class="col text-center">
                <img src="assets/exp/seaweed.jpg" class="img-fluid rounded mb-2" alt="Buah">
                <h5 class="fw-bold mb-0">Seaweed</h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">Farmed by coastal communities</p>
                </div>
            </div>
            <div class="col text-center">
                <img src="assets/exp/shrimp.jpg" class="img-fluid rounded mb-2" alt="Bandeng">
                <h5 class="fw-bold mb-0">Mangrove Crab & Shrimp</h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">Sourced from traditional aquaculture</p>
                </div>
            </div>
            <div class="col text-center">
                <img src="assets/exp/milkfish.jpg" class="img-fluid rounded mb-2" alt="Kelapa">
                <h5 class="fw-bold mb-0">Milkfish</h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">Village-raised and fresh</p>
                </div>
            </div>
            <div class="col text-center">
                <img src="assets/exp/prod.jpg" class="img-fluid rounded mb-2" alt="Herbal">
                <h5 class="fw-bold mb-0">Other natural products</h5>
                <div class="px-2 py-1 bg-light bg-opacity-75 d-inline-block rounded">
                    <p class="text-dark">Custom sourcing available</p>
                </div>
            </div>
        </div>
    </section>



    <section id="services" class="mb-2" data-aos="fade-left">
        <h2 class="mb-3 text-center">Our Services</h2>
        <ul class="list-group list-group-flush shadow-sm">
            <li class="list-group-item">✅ Direct Sourcing & Aggregation</li>
            <li class="list-group-item">✅ Supply Chain Analysis & Consolidation</li>
            <li class="list-group-item">✅ Export Logistics & Trade Compliance</li>
            <li class="list-group-item">✅ Product Certification Support</li>
            <li class="list-group-item">✅ Branding, Packaging, & Private Labeling</li>
            <li class="list-group-item">✅ Market Entry & B2B Distribution</li>
        </ul>
    </section>

    <section id="projects" class="mb-2" data-aos="zoom-in">
        <h2 class="mb-3 text-center">THE KALTARU PROJECT</h2>
        <p><strong>A Collaborative Initiative with Yayasan Merah Putih Hijau Lestari (YMPHL)</strong></p>
        <p>The KALTARU Project is a sustainability-focused program in North Kalimantan, 
            developing traceable agro-marine supply chains while improving community livelihoods.</p>
        <div class="row">
            <p><strong>Key Focus Areas:</strong></p>
            <div class="col-md-6">
                <ul>
                    <li>Agroforestry coffee and cocoa</li>
                    <li>Seaweed and marine aquaculture</li>
                    <li>Sustainable clove farming</li>
                    <li>Ecosystem-based production models</li>
                    <li>Capacity building and market access</li>
                </ul>
            </div>
            <!-- <div class="col-md-6">
                <img src="assets/exp/marine.jpg" class="img-fluid rounded shadow" alt="Project Image" style="width: 200px; height: auto;">
            </div> -->
        </div>
    </section>

   <section id="projects" class="mb-2" data-aos="zoom-in">
    <h2 class="mb-3 text-center">MJS FERMENTED COCOA PROJECT</h2>
    <p><strong>A Strategic Collaboration with Greeni Agro Konsultan</strong></p>
    <p>
        The MJS Fermented Cocoa Project, in collaboration with Greeni Agro Konsultan, is an initiative based in Pasuruan, East Java, 
        aiming to improve the quality and consistency of fermented cocoa through advanced post-harvest and fermentation practices.
    </p>
    <p>
        It focuses on producing premium-grade cocoa with strong flavor profiles and full traceability, while empowering local farmers 
        through training and scalable, sustainable models tailored for chocolate manufacturing.
    </p>

    <div class="row">
        <p><strong>Key Focus Areas:</strong></p>
        <div class="col-md-6">
            <ul>
                <li>Precision-controlled cocoa fermentation process</li>
                <li>Standardized post-harvest handling for consistent quality</li>
                <li>Supply chain readiness for chocolate manufacturing</li>
                <li>Traceability and quality assurance mechanisms</li>
                <li>Farmer training on fermentation and quality practices</li>
                <li>Agro-technology adoption for climate-resilient cocoa farming</li>
            </ul>
        </div>
    </div>

        <!-- Gallery Section -->
    <div class="row mt-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/fermentedcocoaproject/1.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 1">
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/fermentedcocoaproject/2.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 2">
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/fermentedcocoaproject/3.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 3">
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/fermentedcocoaproject/4.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 4">
        </div>
    </div>
</section>


    <section id="projects" class="mb-5" data-aos="zoom-in">
  <h2 class="mb-3 text-center">PT EBISU ISLAND AGRICULTURE INITIATIVE</h2>
  <p><strong>A Collaboration with Greeni Agro Konsultan on Combol Island</strong></p>
  <p>
    This project, initiated by PT Ebisu in partnership with Greeni Agro Konsultan, focuses on the agricultural development of Combol Island. 
    Greeni Agro Konsultan is leading a comprehensive feasibility study across 12 hectares of land, involving soil and water sampling 
    to determine land quality and guide the selection of suitable commodities.
  </p>
  <p>
    As part of its agribusiness consultancy services, Greeni Agro provides strategic projections, commodity recommendations, and ensures 
    future market linkage by identifying potential offtakers for harvested products.
  </p>

  <div class="row">
    <p><strong>Key Project Components:</strong></p>
    <div class="col-md-6">
      <ul>
        <li>Comprehensive land assessment through scientific sampling and field observation</li>
        <li>Feasibility study to evaluate land suitability for agricultural plantation</li>
        <li>Commodity selection based on environmental and market data</li>
        <li>Projections and recommendations for long-term agribusiness strategy</li>
        <li>Ensuring buyer/offtaker availability for future agricultural output</li>
        <li>Supporting sustainable and scalable agricultural models in island settings</li>
      </ul>
    </div>
  </div>
</section>

    <!-- Gallery Section -->
    <div class="row mt-4">
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/ebisu/1.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 1">
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/ebisu/2.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 2">
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/ebisu/3.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 3">
        </div>
        <div class="col-md-3 col-sm-6 mb-3">
            <img src="assets/ebisu/4.jpg" class="img-fluid rounded shadow-sm" alt="Fermented Cocoa Image 4">
        </div>
    </div>
</section>





    <section id="partnership" class="mb-5" data-aos="fade-up">
        <h2 class="mb-3 text-center">Let's Work Together</h2>
        <p class="text-center text-muted mb-4">We're open to partnerships with:</p>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-4 p-4 h-100 text-center bg-white shadow-sm">
                    <p class="mb-0 fw-semibold">Importers, wholesalers, and e-commerce platforms</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-4 p-4 h-100 text-center bg-white shadow-sm">
                    <p class="mb-0 fw-semibold">Sustainability-driven buyers and investors</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-4 p-4 h-100 text-center bg-white shadow-sm">
                    <p class="mb-0 fw-semibold">Farmer cooperatives and community enterprises</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="border rounded-4 p-4 h-100 text-center bg-white shadow-sm">
                    <p class="mb-0 fw-semibold">Foundations, NGOs, and value chain supporters</p>
                </div>
            </div>
        </div>
    </section>


</main>
    <footer class="bg-success bg-opacity-75 border-top py-2 text-white">
        <div class="container mb-2">
            <section id="contacts">
                <div class="row">
                      <div class="col-md-6 mb-3">
                        <h5 class="fw-bold">Contact Us</h5>
                        <p class="mb-1 text-white"><i class="bi bi-telephone-fill text-white"></i> +62 812-3344-4135</p>
                        <p class="mb-1"><i class="bi bi-whatsapp text-white"></i> 
                            <a href="https://wa.me/6281233444135" class="text-white text-decoration-none"> +62 812-3344-4135</a>
                        </p>
                        <p class="mb-1"><i class="bi bi-envelope-fill text-white"></i>
                            <a href="mailto:admin@greeni.web.id" class="text-white text-decoration-none">admin@greeni.web.id</a> | 
                            <a href="mailto:commercial@greeni.web.id" class="text-white text-decoration-none">commercial@greeni.web.id</a>
                        </p>

                        <p class="mb-0"><i class="bi bi-globe text-white"></i> 
                            <a href="https://www.greeni.web.id" class="text-white text-decoration-none"> www.greeni.web.id</a>
                        </p>
                        <p class="mb-1"><i class="bi bi-linkedin text-white"></i> 
                            <a href="https://www.linkedin.com/company/pt-greeni-agro-konsultan" class="text-white text-decoration-none" target="_blank"> PT Greeni Agro Konsultan</a>
                        </p>
                        <p class="mb-1"><i class="bi bi-instagram text-white"></i> 
                            <a href="https://www.instagram.com/greeni.agro" class="text-white text-decoration-none" target="_blank"> @greeni.agro</a>
                        </p>
                        
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Offices</h5>
                        <p class="mb-0 text-white"><i class="bi bi-geo-alt-fill text-white"></i> Royal 55 Building, Sumur Welut, Kec. Lakarsantri, Surabaya, Jawa Timur 60215</p>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <p class="mb-0 text-white">Copyright &copy; 2025 Greeni Agro Konsultan. All rights reserved.</p>
                </div>
            </section>
        </div>
    </footer>

    <!-- Floating Social Icons -->
<div class="floating-icons">
  <a href="https://wa.me/6281233444135" target="_blank" class="whatsapp">
    <i class="bi bi-whatsapp"></i>
  </a>
  <a href="https://www.instagram.com/greeni.agro" target="_blank" class="instagram">
    <i class="bi bi-instagram"></i>
  </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</body>
</html>
