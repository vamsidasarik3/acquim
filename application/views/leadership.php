<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acquimerge</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
      rel="stylesheet" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <link rel="stylesheet" href="<?php echo base_url();?>home/assets/css/style.css" />
 <style>
        :root {
            --primary-color: #1a3a6c;
            --secondary-color: #2c5282;
            --accent-color: #fbb800;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --border-color: #dee2e6;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            background-color: #fafbfc;
            line-height: 1.6;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0 60px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="%23ffffff" fill-opacity="0.1" d="M0,160L48,170.7C96,181,192,203,288,197.3C384,192,480,160,576,165.3C672,171,768,213,864,229.3C960,245,1056,235,1152,213.3C1248,192,1344,160,1392,144L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: center;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 40px;
            font-weight: 700;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent-color);
            border-radius: 2px;
        }
        
        .leadership-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            border: none;
        }
        
        .leadership-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 20px 15px;
            border-bottom: none;
        }
        
        .position {
            font-size: 0.9rem;
            opacity: 0.9;
            letter-spacing: 0.5px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .profile-icon {
            width: 80px;
            height: 80px;
            background: #e9ecef;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: -18px auto 15px;
            border: 4px solid white;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            font-size: 32px;
            color: #fbb800;
           
            
        }
     
        
        .expertise {
            background: #f1f7ff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 0.9rem;
        }
        
        .expertise-title {
            font-weight: 600;
            color: #000;
            margin-bottom: 5px;
            font-size: 0.95rem;
        }
        
        .responsibilities {
            font-size: 0.9rem;
            color: #555;
            margin-top: 15px;
            line-height: 1.7;
        }
        
       
        @media (max-width: 767.98px) {
            .hero-section {
                padding: 80px 0 60px;
            }
            
            .section-title {
                font-size: 1.8rem;
            }
            
            .card-header h3 {
                font-size: 1.3rem;
            }
        }
    </style>
  
</head>

<body>
 <!-- nav start -->
<?php
include('navbar.php');
?>
<!-- nav end -->
 
<!-- Hero Section -->
    <section class="hero-section text-center">
        <div class="container position-relative">
            <h1 class="display-4 fw-bold mb-3" style="color:var(--accent-color); font-size:40px;">Our Leadership Team</h1>
            <p class="lead mx-auto" style="max-width: 700px;">Meet the experienced professionals driving AcquiMerge LLP's mission to transform global M&A transactions through intelligence, security, and efficiency.</p>
        </div>
    </section>

    <!-- Leadership Team Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Executive Leadership</h2>
            <p class="text-muted">Guiding our vision and strategic direction</p>
        </div>
        
        <div class="row g-4">
            <!-- CEO -->
            <div class="col-lg-6">
                <div class="leadership-card">
                    <div class="card-header text-center">
                        <h3 class="mb-1">Seshu Babu Kanuri</h3>
                        <div class="position">Chief Executive Officer (CEO)</div>
                    </div>
                    <div class="profile-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="card-body">
                        <div class="expertise">
                            <div class="expertise-title">Expertise:</div>
                            Strategic & operational leadership in technology, infrastructure, and business consulting
                        </div>
                        <div class="responsibilities">
                            <strong>Mission:</strong> Enabling intelligent, secure, and efficient M&A transactions across global mid- and lower-market segments. Identifying opportunities, connecting stakeholders, optimizing outcomes, and establishing long-term business value.
                        </div>
                    </div>
                </div>
            </div>

            <!-- COO -->
            <div class="col-lg-6">
                <div class="leadership-card">
                    <div class="card-header text-center">
                        <h3 class="mb-1">Prasad Pula</h3>
                        <div class="position">Chief Operating Officer (COO)</div>
                    </div>
                    <div class="profile-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <div class="card-body">
                        <div class="expertise">
                            <div class="expertise-title">Expertise:</div>
                            Operations management, client strategy, project execution, and investment analysis
                        </div>
                        <div class="responsibilities">
                            Oversees day-to-day operations, including client engagements, project vetting, and investment analysis, ensuring efficient execution and high-impact delivery.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Board of Directors Section (unchanged) -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Board of Directors</h2>
            <p class="text-muted">Driving governance and strategic initiatives</p>
        </div>
        
        <div class="row g-4">
            <!-- Director 1 -->
            <div class="col-md-6 col-lg-4">
                <div class="leadership-card">
                    <div class="card-header text-center">
                        <h3 class="mb-1">Naveen Pothineni</h3>
                        <div class="position">Director</div>
                    </div>
                    <div class="profile-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="card-body">
                        <div class="expertise">
                            <div class="expertise-title">Expertise:</div>
                            Corporate governance, risk mitigation, and growth strategy
                        </div>
                        <div class="responsibilities">
                            Plays a pivotal role in client engagement, market expansion, and operational oversight to ensure strategic alignment with investor interests.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Director 2 -->
            <div class="col-md-6 col-lg-4">
                <div class="leadership-card">
                    <div class="card-header text-center">
                        <h3 class="mb-1">Prasad Kavuru</h3>
                        <div class="position">Director</div>
                    </div>
                    <div class="profile-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <div class="card-body">
                        <div class="expertise">
                            <div class="expertise-title">Expertise:</div>
                            Structuring complex business transactions, regulatory compliance, and financial diligence
                        </div>
                        <div class="responsibilities">
                            Leads initiatives to streamline deal flow processes and uphold trust and transparency across all engagements.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Legal Advisor -->
            <div class="col-md-6 col-lg-4">
                <div class="leadership-card">
                    <div class="card-header text-center">
                        <h3 class="mb-1">Sree Krishna Seelam</h3>
                        <div class="position">Legal Advisor</div>
                    </div>
                    <div class="profile-icon">
                        <i class="fas fa-balance-scale"></i>
                    </div>
                    <div class="card-body">
                        <div class="expertise">
                            <div class="expertise-title">Expertise:</div>
                            Corporate law, financial regulations, and international transaction frameworks
                        </div>
                        <div class="responsibilities">
                            Ensures that every deal, partnership, and platform process is compliant, risk-mitigated, and aligned with Indian, US, and EU regulatory standards.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Strategic Advisors Section (unchanged) -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="section-title">Strategic Advisors</h2>
      <p class="text-muted">Providing specialized expertise and guidance</p>
    </div>

    <div class="row">
      <!-- M&A Advisor -->
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="leadership-card h-100">
          <div class="card-header text-center">
            <h3 class="mb-1">Sudhir Koneru</h3>
            <div class="position">Advisor – Mergers & Acquisitions</div>
          </div>
          <div class="profile-icon">
            <i class="fas fa-chess-king"></i>
          </div>
          <div class="card-body">
            <div class="expertise">
              <div class="expertise-title">Expertise:</div>
              M&A, deal advisory, capital markets, and business restructuring with international experience
            </div>
            <div class="responsibilities">
              Advises on transaction strategy, due diligence frameworks, and strategic partnerships, helping clients unlock value at every stage of the deal lifecycle till the last mile.
            </div>
          </div>
        </div>
      </div>

      <!-- CFO -->
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="leadership-card h-100">
          <div class="card-header text-center">
            <h3 class="mb-1">Durga Prasad Kommineni</h3>
            <div class="position">Chief Financial Officer (CFO)</div>
          </div>
          <div class="profile-icon">
            <i class="fas fa-chart-line"></i>
          </div>
          <div class="card-body">
            <div class="expertise">
              <div class="expertise-title">Expertise:</div>
              Financial strategy, compliance, fiscal responsibility, and risk management
            </div>
            <div class="responsibilities">
              Leads the financial strategy and compliance vertical. With a keen eye on fiscal responsibility and risk management, he ensures that all transactions are financially sound and that client interests are protected throughout the deal cycle.
            </div>
          </div>
        </div>
      </div>

      <!-- Site Coordinator -->
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="leadership-card h-100">
          <div class="card-header text-center">
            <h3 class="mb-1">Akhil Sai</h3>
            <div class="position">Site Coordinator</div>
          </div>
          <div class="profile-icon">
            <i class="fas fa-users-cog"></i>
          </div>
          <div class="card-body">
            <div class="expertise">
              <div class="expertise-title">Expertise:</div>
              On-ground coordination, team liaison, and operational alignment for platform activities
            </div>
            <div class="responsibilities">
              Supports day-to-day execution across departments by coordinating between stakeholders, managing communication flow, and ensuring timely updates and smooth functioning of platform initiatives.
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

 <?php include('footer.php'); ?>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
 