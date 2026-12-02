<?php
/**
 * Vortexsoft Innovations — Services Directory Page (service.php)
 */

$page_title   = 'IT, BPO, Manpower Supply, Payroll & Staff Augmentation Services | Vortexsoft Innovations';
$page_desc    = 'Explore 75+ services by Vortexsoft Innovations Private Limited: Manpower Supply, Payroll Processing, Staff Augmentation across all domains, Healthcare BPO, Publishing, Real Estate, AI Solutions, Data Annotation, and Accounting.';
$page_keywords = 'IT outsourcing services India, manpower supply company India, contract staffing Pune Bengaluru, managed payroll services India, PF ESIC TDS payroll outsourcing, staff augmentation all domains, dedicated offshore team India, BPO services Pune Bengaluru, Healthcare BPO India, medical coding outsourcing, revenue cycle management RCM, AI data annotation India, custom software development Pune, publishing prepress services, lease abstraction services, offshore accounting bookkeeping';
$canonical_url = 'https://www.vortexsoftinnovations.com/service.php';

$prefix       = './';

require_once __DIR__ . '/config/constants.php';

// Services Directory ItemList Schema.org for Google & AEO Answer Engines
$services_schema = [
    '@context' => 'https://schema.org',
    '@type' => 'ItemList',
    'name' => 'Vortexsoft Innovations Global IT & BPO Services',
    'itemListElement' => [
        [
            '@type' => 'ListItem',
            'position' => 1,
            'item' => [
                '@type' => 'Service',
                'name' => 'Enterprise HRMS & Autonomous Payroll Software (vortexsofthrms)',
                'description' => 'Autonomous cloud HRMS and payroll software featuring automated statutory deductions, biometric attendance sync, and workforce analytics.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#hrms'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 2,
            'item' => [
                '@type' => 'Service',
                'name' => 'Healthcare BPO & Revenue Cycle Management (RCM)',
                'description' => 'HIPAA-compliant medical coding (ICD-10, CPT), claims submission, denial management, and accounts receivable recovery for US healthcare providers.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#healthcare'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 3,
            'item' => [
                '@type' => 'Service',
                'name' => 'AI Data Annotation & Machine Learning Training Data',
                'description' => 'High-precision computer vision bounding boxes, polygon segmentation, 3D LiDAR point clouds, and RLHF text annotation.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#annotation'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 4,
            'item' => [
                '@type' => 'Service',
                'name' => 'Custom Web & Software Development (Offshore Development Center)',
                'description' => 'Full-stack enterprise application engineering, cloud migration, microservices, and dedicated offshore developer pods.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#software'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 5,
            'item' => [
                '@type' => 'Service',
                'name' => 'STM Publishing, Prepress & Digital Accessibility',
                'description' => 'Academic book typesetting, XML conversion (JATS, S1000D), ePUB3 generation, and WCAG 2.1 AA / Section 508 accessibility remediation.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#publishing'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 6,
            'item' => [
                '@type' => 'Service',
                'name' => 'Commercial Real Estate Lease Abstraction & Title Search',
                'description' => 'Comprehensive lease abstraction, CAM reconciliation, municipal title search, and settlement typing for title insurance firms.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#realestate'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 7,
            'item' => [
                '@type' => 'Service',
                'name' => 'Manpower Supply & Contract Staffing',
                'description' => 'Pan-India and global manpower supply across technical, operational, skilled, and corporate roles with verified background screening and statutory compliance.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#manpower-supply'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 8,
            'item' => [
                '@type' => 'Service',
                'name' => 'Managed Payroll Services & Statutory Compliance',
                'description' => 'End-to-end monthly payroll processing, direct bank disbursements, payslip generation, Form 16, and PF, ESIC, PT, TDS compliance filings.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#payroll-services'
            ]
        ],
        [
            '@type' => 'ListItem',
            'position' => 9,
            'item' => [
                '@type' => 'Service',
                'name' => 'Staff Augmentation Across All Domains',
                'description' => 'Rapidly deployable pre-vetted dedicated FTEs and offshore pods across IT engineering, AI & Data, Healthcare RCM, Real Estate Title, Finance, Publishing, and BPO Operations.',
                'provider' => ['@type' => 'Organization', 'name' => 'Vortexsoft Innovations Private Limited'],
                'url' => 'https://www.vortexsoftinnovations.com/service.php#staff-augmentation'
            ]
        ]
    ]
];
$extra_head = '<script type="application/ld+json">' .
    json_encode($services_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
    '</script>' . "\n";

require_once __DIR__ . '/includes/header.php';
?>

<style>
.page-hero{background:linear-gradient(135deg,#080B1A 0%,#1C2280 55%,#0D1035 100%);padding:80px 0 70px;position:relative;overflow:hidden}
.page-hero::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.03) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.03) 1px,transparent 1px);background-size:50px 50px}
.page-hero h1{font-size:clamp(2rem,4vw,3rem);font-weight:800;color:#fff}
.breadcrumb-item,.breadcrumb-item a{color:rgba(255,255,255,.6);font-size:14px}
.breadcrumb-item.active{color:rgba(255,255,255,.9)}
.breadcrumb-item+.breadcrumb-item::before{color:rgba(255,255,255,.4)}

/* Category Filter */
.svc-filter-bar{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:32px;justify-content:center}
.svc-filter-btn{background:#fff;border:1.5px solid #dde2f5;color:#475569;font-family:'Poppins',sans-serif;font-size:13px;font-weight:600;padding:8px 20px;border-radius:100px;cursor:pointer;transition:.3s;white-space:nowrap;outline:none}
.svc-filter-btn:hover{border-color:#1C2280;color:#1C2280;background:#f0f2ff}
.svc-filter-btn.active{background:linear-gradient(135deg,#1C2280,#2d35c4);color:#fff;border-color:transparent;box-shadow:0 4px 14px rgba(28,34,128,.3)}
.svc-item.hidden{display:none!important}

.service-card-lg{background:#fff;border-radius:20px;padding:28px;border:1px solid #e8ecff;box-shadow:0 4px 20px rgba(28,34,128,.06);transition:all .3s;height:100%;display:flex;flex-direction:column}
.service-card-lg:hover{transform:translateY(-6px);box-shadow:0 15px 40px rgba(28,34,128,.14);border-color:transparent}
.service-card-lg .icon-box{width:56px;height:56px;border-radius:15px;display:flex;align-items:center;justify-content:center;font-size:22px;margin-bottom:18px}
.service-card-lg h4{font-size:17.5px;font-weight:700;color:#1e293b;margin-bottom:8px}
.service-card-lg p{font-size:13.8px;color:#475569;line-height:1.68;margin-bottom:14px}
.service-sublist{list-style:none;padding:0;margin:0 0 16px;font-size:12.8px;color:#334155;flex-grow:1}
.service-sublist li{padding:4px 0;display:flex;align-items:flex-start;gap:8px;line-height:1.45}
.service-sublist li i{color:#CC2228;font-size:11px;margin-top:4px;flex-shrink:0}
.svc-spec-box{background:#f8faff;border:1px solid #e2e8f0;border-radius:11px;padding:10px 12px;margin-bottom:16px;font-size:12px;color:#334155;display:flex;flex-direction:column;gap:4px}
.svc-spec-box strong{color:#1C2280;font-weight:700}
.process-phase-card{background:#fff;border:1px solid #e2e8f0;border-radius:18px;padding:26px;height:100%;position:relative;box-shadow:0 4px 18px rgba(15,23,42,.04);transition:transform .25s ease,box-shadow .25s ease}
.process-phase-card:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(28,34,128,.1);border-color:#c7d2fe}
.process-phase-num{display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,#1C2280,#2d35c4);color:#fff;font-family:'Poppins',sans-serif;font-weight:700;font-size:12px;padding:5px 12px;border-radius:100px;margin-bottom:14px}
.impl-track-card{background:#f8fafc;border:1px solid #e2e8f0;border-radius:18px;padding:26px;height:100%}
.impl-step-list{list-style:none;padding:0;margin:14px 0 0;display:flex;flex-direction:column;gap:10px}
.impl-step-list li{display:flex;align-items:flex-start;gap:10px;font-size:13.2px;color:#334155;line-height:1.5}
.impl-step-badge{width:22px;height:22px;border-radius:50%;background:#1C2280;color:#fff;font-size:11px;font-weight:700;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:2px}
</style>


<!-- Hero -->
<div class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php">Home</a></li><li class="breadcrumb-item active">Services &amp; Implementation</li></ol></nav>
    <div class="row align-items-center gy-4">
      <div class="col-lg-8">
        <span class="badge mb-2" style="background:rgba(91,168,212,.18);color:#7dd3fc;border:1px solid rgba(91,168,212,.35);padding:6px 14px;border-radius:100px;font-size:11.5px;font-weight:700;letter-spacing:.5px;">CMMI LEVEL 3 &bull; ISO 27001 &bull; HIPAA COMPLIANT</span>
        <h1>Enterprise <span style="color:#5BA8D4;">Services, Manpower &amp; Delivery</span> Process</h1>
        <p style="color:rgba(255,255,255,.82);font-size:16px;margin-top:12px;max-width:680px;line-height:1.7;">75+ specialized IT, AI, Healthcare BPO, US Title, Publishing, Manpower Supply, Managed Payroll, and All-Domain Staff Augmentation services — engineered with clear SLAs and turnkey implementation.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a href="#svcFilterBar" class="btn fw-bold px-4 py-2" style="background:#CC2228;color:#fff;border-radius:10px;font-size:14px;"><i class="fas fa-th-large me-1"></i> Explore Services</a>
          <a href="#how-we-implement" class="btn btn-outline-light fw-semibold px-4 py-2" style="border-radius:10px;font-size:14px;"><i class="fas fa-cogs me-1"></i> How We Implement</a>
          <a href="#all-domains-workforce" class="btn btn-outline-light fw-semibold px-4 py-2" style="border-radius:10px;font-size:14px;"><i class="fas fa-users me-1"></i> Manpower &amp; Staffing</a>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="row g-2">
          <div class="col-6"><div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:16px;text-align:center;"><div style="font-size:24px;font-weight:800;color:#fff;">75+</div><div style="font-size:11.5px;color:rgba(255,255,255,.75);">Enterprise Services</div></div></div>
          <div class="col-6"><div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:16px;text-align:center;"><div style="font-size:24px;font-weight:800;color:#7dd3fc;">99.8%</div><div style="font-size:11.5px;color:rgba(255,255,255,.75);">QA &amp; SLA Accuracy</div></div></div>
          <div class="col-6"><div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:16px;text-align:center;"><div style="font-size:24px;font-weight:800;color:#4ade80;">48–72h</div><div style="font-size:11.5px;color:rgba(255,255,255,.75);">Staff Mobilization</div></div></div>
          <div class="col-6"><div style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:16px;text-align:center;"><div style="font-size:24px;font-weight:800;color:#fbbf24;">24/7</div><div style="font-size:11.5px;color:rgba(255,255,255,.75);">Multi-Shift Ops</div></div></div>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="py-5" style="background:#f0f2ff;">
  <div class="container">
    <!-- GEO Citable Fact Block -->
    <?= render_geo_fact_block() ?>

    <div class="text-center mb-4 scroll-reveal">
      <div class="section-tag">65+ Offerings</div>
      <h2 class="section-title">Specialized <span class="highlight">Service Domains</span></h2>
      <div class="section-divider"></div>
    </div>

    <!-- Strategic Positioning Framework -->
    <div class="row g-3 mb-5 scroll-reveal">
      <div class="col-md-6 col-lg-3">
        <div style="background:#fff;border:1px solid var(--border-light);border-radius:16px;padding:20px;height:100%;">
          <div style="font-size:20px;color:var(--primary);margin-bottom:8px;"><i class="fas fa-brain"></i></div>
          <h6 style="font-weight:700;margin-bottom:4px;color:var(--text-dark);">AI + Automation + Human Expertise</h6>
          <p style="font-size:12px;color:var(--text-muted);margin:0;">Synergizing autonomous AI agents with domain-certified expert human validation.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div style="background:#fff;border:1px solid var(--border-light);border-radius:16px;padding:20px;height:100%;">
          <div style="font-size:20px;color:#10b981;margin-bottom:8px;"><i class="fas fa-cubes"></i></div>
          <h6 style="font-weight:700;margin-bottom:4px;color:var(--text-dark);">Tech + Operations + Workforce</h6>
          <p style="font-size:12px;color:var(--text-muted);margin:0;">Full-stack software engineering, 24/7 BPO operations & staffing under one roof.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div style="background:#fff;border:1px solid var(--border-light);border-radius:16px;padding:20px;height:100%;">
          <div style="font-size:20px;color:#f59e0b;margin-bottom:8px;"><i class="fas fa-cogs"></i></div>
          <h6 style="font-weight:700;margin-bottom:4px;color:var(--text-dark);">Business Process Automation</h6>
          <p style="font-size:12px;color:var(--text-muted);margin:0;">RPA, Intelligent Document Processing (IDP) & friction-free workflow orchestration.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div style="background:#fff;border:1px solid var(--border-light);border-radius:16px;padding:20px;height:100%;">
          <div style="font-size:20px;color:#ec4899;margin-bottom:8px;"><i class="fas fa-rocket"></i></div>
          <h6 style="font-weight:700;margin-bottom:4px;color:var(--text-dark);">Digital Transformation</h6>
          <p style="font-size:12px;color:var(--text-muted);margin:0;">Cloud modernization, SAP/ERP integrations & predictive analytics solutions.</p>
        </div>
      </div>
    </div>

    <!-- Category Filter Bar -->
    <div class="svc-filter-bar scroll-reveal" id="svcFilterBar">
      <button class="svc-filter-btn active" data-filter="All" onclick="filterSvc(this)">All Services</button>
      <button class="svc-filter-btn" data-filter="Workforce & Payroll" onclick="filterSvc(this)" style="color:#0f766e;font-weight:700;"><i class="fas fa-user-plus me-1"></i> Manpower, Payroll &amp; Staffing</button>
      <button class="svc-filter-btn" data-filter="HRMS & Software" onclick="filterSvc(this)" style="color:#e11d48;font-weight:700;"><i class="fas fa-users-cog me-1"></i> HRMS &amp; Payroll Software</button>
      <button class="svc-filter-btn" data-filter="Healthcare BPO" onclick="filterSvc(this)">Healthcare BPO</button>
      <button class="svc-filter-btn" data-filter="Real Estate" onclick="filterSvc(this)">Real Estate &amp; Title</button>
      <button class="svc-filter-btn" data-filter="Publishing" onclick="filterSvc(this)">STM Publishing</button>
      <button class="svc-filter-btn" data-filter="AI & Data" onclick="filterSvc(this)">AI &amp; Automation</button>
      <button class="svc-filter-btn" data-filter="IT & Software" onclick="filterSvc(this)">Custom Software &amp; ERP</button>
      <button class="svc-filter-btn" data-filter="Digital Marketing" onclick="filterSvc(this)">Marketing Automation</button>
      <button class="svc-filter-btn" data-filter="Accounting" onclick="filterSvc(this)">Accounting BPO</button>
      <button class="svc-filter-btn" data-filter="Logistics" onclick="filterSvc(this)">Logistics BPO</button>
      <button class="svc-filter-btn" data-filter="Technical Publications" onclick="filterSvc(this)">Tech Publications</button>
    </div>

    <div class="row g-4">
      <?php
      $domains = [
        [
          'id'=>'hrms',
          'title'=>'Enterprise HRMS &amp; Payroll Software (vortexsofthrms)',
          'cat'=>'HRMS & Software',
          'badge'=>'PROPRIETARY AI PLATFORM',
          'badge_color'=>'#E11D48',
          'icon'=>'fa-users-cog',
          'color'=>'rgba(225,29,72,.08)',
          'text_color'=>'#E11D48',
          'featured'=>true,
          'desc'=>'Autonomous cloud HRMS & payroll software designed for modern enterprises: automated one-click payroll calculation, statutory compliance (PF, ESIC, PT, TDS), biometric RFID attendance sync, and AI workforce analytics.',
          'items'=>[
            'Autonomous Multi-Tier Salary & Overtime Calculation Engine',
            'Biometric, Geo-Fence & RFID Attendance Real-Time Sync',
            'Automated Employee Onboarding & Digital Records Vault',
            'Statutory Tax & Compliance Deductions (PF, ESIC, TDS, PT)',
            'Employee Mobile Self-Service Portal & Predictive Attrition AI'
          ],
          'sla'=>'Go-Live in 5–7 Days &bull; 99.9% Uptime SLA',
          'stack'=>'Cloud Web/Mobile, Biometric API, PF/ESIC/TDS Engine',
          'link'=>'index.php#ai-products',
          'quote_svc'=>'Managed Payroll Services',
          'btn_text'=>'Explore HRMS Platform →'
        ],
        [
          'id'=>'healthcare',
          'title'=>'Healthcare BPO & Revenue Cycle Management',
          'cat'=>'Healthcare BPO',
          'badge'=>'FLAGSHIP HEALTHCARE BPO',
          'badge_color'=>'#CC2228',
          'icon'=>'fa-heartbeat',
          'color'=>'rgba(204,34,40,.08)',
          'text_color'=>'#CC2228',
          'featured'=>true,
          'desc'=>'Full-lifecycle HIPAA-compliant revenue cycle management (RCM), medical coding (ICD-10, CPT, HCPCS), billing, denial management, and prior authorization services.',
          'items'=>['Medical Coding (ICD-10-CM, CPT-4, HCPCS Level II)','Revenue Cycle Management & AR Recovery','Claims Denial Management & Appeals','Provider Credentialing & Prior Authorization','Payment Posting & Charge Entry Verification'],
          'sla'=>'24h Turnaround &bull; 98%+ Clean Claim Pass Rate',
          'stack'=>'HIPAA VDI, Kareo, eClinicalWorks, Athena, Epic',
          'link'=>'health-care-services/index.php',
          'quote_svc'=>'Healthcare BPO',
          'btn_text'=>'Explore Healthcare Services →'
        ],
        [
          'id'=>'realestate',
          'title'=>'Real Estate, Title & Settlement Services',
          'cat'=>'Real Estate',
          'badge'=>'FLAGSHIP REAL ESTATE & TITLE',
          'badge_color'=>'#10b981',
          'icon'=>'fa-building',
          'color'=>'rgba(16,185,129,.08)',
          'text_color'=>'#10b981',
          'featured'=>true,
          'desc'=>'Commercial lease administration, CAM audits, property accounting, 40-year US title search, commitment typing, policy preparation, and mortgage settlement support across all 50 US states.',
          'items'=>['Commercial Lease Abstraction & Administration','CAM Expense Reconciliation & Audit','40-Year & 2-Owner US Title Search & Policy Typing','Property Accounting & Rent Roll Verification','Mortgage Closing & Settlement Support'],
          'sla'=>'24–48h Standard (12h Express) &bull; 99.8% Accuracy',
          'stack'=>'SoftPro, Qualia, ResWare, Yardi, MRI Software',
          'link'=>'title-settlement/index.php',
          'quote_svc'=>'Real Estate Services',
          'btn_text'=>'Explore Title & Real Estate →'
        ],
        [
          'id'=>'publishing',
          'title'=>'STM Publishing & Media Prepress',
          'cat'=>'Publishing',
          'badge'=>'FLAGSHIP PUBLISHING BPO',
          'badge_color'=>'#1C2280',
          'icon'=>'fa-book',
          'color'=>'rgba(28,34,128,.08)',
          'text_color'=>'#1C2280',
          'featured'=>true,
          'desc'=>'Digital prepress, automated journal typesetting, eBook conversion (ePUB3, JATS/BITS XML), WCAG 2.1 AA / Section 508 accessibility tagging, and academic copyediting production.',
          'items'=>['Academic Journal & STM Book Typesetting','ePUB3, Fixed Layout & JATS/BITS XML Conversion','Alt-Text Writing & Mathematical Image Description','WCAG 2.1 AA PDF/eBook Accessibility Tagging','Copyediting & Proofreading Production'],
          'sla'=>'5x Faster Turnaround &bull; 99.9% Schema Validation',
          'stack'=>'Adobe InDesign, XML/MathML, ePUB3, PDF/UA Pac4',
          'link'=>'publishing-services/index.php',
          'quote_svc'=>'Publishing Services',
          'btn_text'=>'Explore Publishing Services →'
        ],
        [
          'id'=>'ai-automation',
          'title'=>'AI, Data Annotation &amp; Workflow Automation',
          'cat'=>'AI & Data',
          'badge'=>'CORE ENTERPRISE DOMAIN',
          'badge_color'=>'#CC2228',
          'icon'=>'fa-robot',
          'color'=>'rgba(204,34,40,.08)',
          'text_color'=>'#CC2228',
          'featured'=>true,
          'desc'=>'Autonomous AI solutions, business process automation (BPA), Intelligent Document Processing (IDP), and high-precision AI data annotation datasets with human-in-the-loop verification.',
          'items'=>['Custom AI Agents, RAG &amp; LLM Workflow Pipelines','Intelligent Document Processing (IDP) with OCR & NLP','Image, Video, Text & 3D LiDAR AI Data Annotation','RPA & Business Process Automation (BPA)','RLHF Evaluation &amp; Multi-Tier QA Benchmarking'],
          'sla'=>'Pilot in 5 Days &bull; Multi-Tier Human QA',
          'stack'=>'Python, PyTorch, LangChain, CVAT, LiDAR Tools',
          'link'=>'data-annotation-services/index.php',
          'quote_svc'=>'Data Annotation & AI',
          'btn_text'=>'Explore AI & Annotation →'
        ],
        [
          'id'=>'software',
          'title'=>'Custom Software, Cloud &amp; Web Portals',
          'cat'=>'IT & Software',
          'badge'=>'CORE ENTERPRISE DOMAIN',
          'badge_color'=>'#5BA8D4',
          'icon'=>'fa-laptop-code',
          'color'=>'rgba(91,168,212,.08)',
          'text_color'=>'#5BA8D4',
          'featured'=>true,
          'desc'=>'Full-stack custom software engineering, enterprise CRM, ERP, SaaS platforms, customer portals, internal management dashboards, and AWS/Linux/Windows cloud infrastructure.',
          'items'=>['Custom Software & Scalable Web Application Development','Enterprise CRM, ERP & HRMS System Engineering','Executive Dashboards & Real-Time Business Management','AWS Infrastructure, Linux/Windows &amp; VA Patching','Custom RESTful & GraphQL API Integrations'],
          'sla'=>'2-Week Agile Sprints &bull; Zero-Downtime CI/CD',
          'stack'=>'Java, Python, React, PHP/Laravel, AWS, Docker',
          'link'=>'software-solutions/index.php',
          'quote_svc'=>'IT & Software Solutions',
          'btn_text'=>'Explore Software Portals →'
        ],
        [
          'id'=>'erp',
          'title'=>'ERP & SAP Enterprise Solutions',
          'cat'=>'IT & Software',
          'badge'=>'CORE ENTERPRISE DOMAIN',
          'badge_color'=>'#1C2280',
          'icon'=>'fa-network-wired',
          'color'=>'rgba(28,34,128,.08)',
          'text_color'=>'#1C2280',
          'featured'=>true,
          'desc'=>'ERP implementation, customization, SAP S/4HANA &amp; Basis administration, legacy system integration, enterprise workflow automation, and managed application support.',
          'items'=>['ERP Solutions & End-to-End Implementation','ERP Customization & Legacy System Integration','SAP Basis, HANA DB &amp; Cloud Migration Services','Business Workflow & Enterprise Automation Systems','Custom Enterprise Applications'],
          'sla'=>'24/7 Basis Monitoring &bull; Structured UAT Cutover',
          'stack'=>'SAP S/4HANA, SAP NetWeaver, TMS, SQL, Cloud ERP',
          'link'=>'development-services/index.php',
          'quote_svc'=>'IT & Software Solutions',
          'btn_text'=>'Explore Cloud & ERP →'
        ],
        [
          'id'=>'marketing',
          'title'=>'Marketing Automation &amp; Technical SEO',
          'cat'=>'Digital Marketing',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#f59e0b',
          'icon'=>'fa-bullhorn',
          'color'=>'rgba(245,158,11,.08)',
          'text_color'=>'#f59e0b',
          'desc'=>'Automated lead generation, technical SEO/AEO/GEO growth engineering, CRM &amp; email campaign workflows, omnichannel marketing automation, and conversion analytics dashboards.',
          'items'=>['Technical SEO, AEO &amp; AI Search Optimization','Marketing & Automated Lead Generation Systems','CRM Automation & Email Campaign Sequences','Customer Workflow & Funnel Tracking','Real-Time Executive Reporting Dashboards'],
          'sla'=>'Monthly Growth Sprints &bull; Live Attribution KPIs',
          'stack'=>'GA4, GTM, Schema.org, HubSpot, Meta/LinkedIn Ads',
          'link'=>'digital-marketing-service/index.php',
          'quote_svc'=>'Digital Marketing',
          'btn_text'=>'Explore Marketing Services →'
        ],
        [
          'id'=>'accounting',
          'title'=>'Accounting & Financial BPO',
          'cat'=>'Accounting',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#8b5cf6',
          'icon'=>'fa-calculator',
          'color'=>'rgba(139,92,246,.08)',
          'text_color'=>'#8b5cf6',
          'desc'=>'Full-cycle bookkeeping, accounts payable/receivable management, GST/TDS reconciliations, bank reconciliation, and audit-ready financial statement preparation.',
          'items'=>['Bookkeeping & Chart of Accounts Setup','Accounts Payable / Receivable Management','GST, TDS &amp; Monthly Ledger Reconciliation','Financial Audit & Tax Filing Support','Management MIS &amp; Cash-Flow Reporting'],
          'sla'=>'Monthly Close by Day 5 &bull; Dual-CA/Senior Review',
          'stack'=>'QuickBooks, Tally Prime, Xero, NetSuite, Zoho Books',
          'link'=>'accounting-services/index.php',
          'quote_svc'=>'Accounting & Finance',
          'btn_text'=>'Explore Accounting Services →'
        ],
        [
          'id'=>'logistics',
          'title'=>'Logistics & Supply Chain Operations',
          'cat'=>'Logistics',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#ec4899',
          'icon'=>'fa-truck',
          'color'=>'rgba(236,72,153,.08)',
          'text_color'=>'#ec4899',
          'desc'=>'Freight document processing, bill of lading (BOL) entry, freight invoice auditing, dispatch coordination, inventory tracking, and supply chain analytics.',
          'items'=>['Bill of Lading (BOL) Processing & Verification','Freight Audit, Carrier Billing & Data Entry','Inventory Tagging & Warehouse Tracking','24/7 Dispatch &amp; Shipment Status Coordination','Shipping Logistics Analytics &amp; Exception Alerts'],
          'sla'=>'24/7 Dispatch Coverage &bull; 99.5% Data Accuracy',
          'stack'=>'TMS, WMS, EDI, CargoWise, Custom API Feeds',
          'link'=>'logistics-services/index.php',
          'quote_svc'=>'Logistics Services',
          'btn_text'=>'Explore Logistics Operations →'
        ],
        [
          'id'=>'technical-publications',
          'title'=>'Technical Publications &amp; S1000D',
          'cat'=>'Technical Publications',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#CC2228',
          'icon'=>'fa-file-alt',
          'color'=>'rgba(204,34,40,.08)',
          'text_color'=>'#CC2228',
          'desc'=>'Engineering technical writing, S1000D / DITA XML modular authoring, equipment maintenance manuals (IETP/IETM), and illustrated parts catalogs (IPC) for aerospace, defense, and manufacturing.',
          'items'=>['Technical Manual Writing &amp; Authoring','S1000D (Issue 4.x/5.0) &amp; DITA XML Conversion','Illustrated Parts Catalogs (IPC) Creation','Multi-lingual Technical Documentation'],
          'sla'=>'Strict CSDB Schema QA &bull; Milestone Delivery',
          'stack'=>'S1000D, DITA XML, Arbortext, FrameMaker, IsoDraw',
          'link'=>'technical-publication-service/index.php',
          'quote_svc'=>'Technical Publications',
          'btn_text'=>'Explore Tech Publications →'
        ],
        [
          'id'=>'manpower-supply',
          'title'=>'Manpower Supply &amp; Contract Staffing',
          'cat'=>'Workforce & Payroll',
          'badge'=>'ALL-DOMAIN MANPOWER',
          'badge_color'=>'#0f766e',
          'icon'=>'fa-users',
          'color'=>'rgba(15,118,110,.08)',
          'text_color'=>'#0f766e',
          'featured'=>true,
          'desc'=>'Scalable skilled, semi-skilled, technical, and corporate manpower supply across Pan-India and global delivery hubs — backed by verified background screening and complete statutory compliance.',
          'items'=>[
            'Skilled, Technical &amp; Corporate Manpower Supply',
            'Contract, Third-Party &amp; Permanent Staffing Models',
            'Pan-India Workforce Mobilization &amp; Shift Management',
            'End-to-End Background Verification &amp; Onboarding',
            'Labour Law, CLRA, PF &amp; ESIC Statutory Compliance'
          ],
          'sla'=>'3–7 Days Mobilization &bull; 100% BGV Verified',
          'stack'=>'Pan-India Sourcing Network, BGV, CLRA/PF/ESIC',
          'link'=>'manpower-payroll-services/index.php',
          'quote_svc'=>'Manpower Supply & Contract Staffing',
          'btn_text'=>'Explore Manpower Supply →'
        ],
        [
          'id'=>'payroll-services',
          'title'=>'Managed Payroll Services &amp; Compliance',
          'cat'=>'Workforce & Payroll',
          'badge'=>'100% ON-TIME PAYROLL',
          'badge_color'=>'#1d4ed8',
          'icon'=>'fa-money-check-alt',
          'color'=>'rgba(29,78,216,.08)',
          'text_color'=>'#1d4ed8',
          'featured'=>true,
          'desc'=>'Error-free end-to-end payroll outsourcing for permanent, contractual, and distributed teams (1 to 5,000+ staff) — handling salary runs, tax deductions, bank transfers, and compliance filings.',
          'items'=>[
            'Monthly Salary, Arrears, Bonus &amp; Overtime Computation',
            'PF, ESIC, Professional Tax (PT), TDS &amp; LWF Filings',
            'Encrypted Digital Payslips &amp; Form 16 / 16A Issuance',
            'Direct Bank Payout Files &amp; Leave/Attendance Sync',
            'Full &amp; Final Settlement, Exit Clearance &amp; MIS Audits'
          ],
          'sla'=>'Zero-Delay Cutoff Cycle &bull; 100% Statutory Accuracy',
          'stack'=>'Multi-State India Payroll, PF/ESIC Portals, TRACES',
          'link'=>'payroll-processing-services/index.php',
          'quote_svc'=>'Managed Payroll Services',
          'btn_text'=>'Explore Payroll Services →'
        ],
        [
          'id'=>'staff-augmentation',
          'title'=>'Staff Augmentation (All Domains)',
          'cat'=>'Workforce & Payroll',
          'badge'=>'ALL DOMAINS • 48H DEPLOY',
          'badge_color'=>'#7c3aed',
          'icon'=>'fa-user-tie',
          'color'=>'rgba(124,58,237,.08)',
          'text_color'=>'#7c3aed',
          'featured'=>true,
          'desc'=>'Embed pre-vetted dedicated specialists and agile offshore pods across every industry domain directly into your team — eliminating hiring delays, bench risk, and infrastructure overhead.',
          'items'=>[
            'IT, Cloud (AWS/Azure), DevOps, QA &amp; AI/ML Engineers',
            'Healthcare RCM, CPC Medical Coders, Billers &amp; AR Callers',
            'US Title Abstractors, Mortgage &amp; Lease Analysts',
            'Finance, Accounting, HR, Admin &amp; BPO Support Staff',
            'Flexible FTE, Dedicated Pod &amp; Build-Operate-Transfer'
          ],
          'sla'=>'48–72h Candidate Shortlist &bull; Replacement Guarantee',
          'stack'=>'On-Site, Hybrid &amp; ISO 27001 Secure Offshore Hubs',
          'link'=>'contact.php?service=Staff+Augmentation+%28All+Domains%29',
          'quote_svc'=>'Staff Augmentation (All Domains)',
          'btn_text'=>'Hire Across Any Domain →'
        ]
      ];

      foreach($domains as $i=>$d): 
        $is_featured = !empty($d['featured']);
      ?>
      <div class="col-lg-4 col-md-6 scroll-reveal svc-item"<?= !empty($d['id']) ? ' id="' . htmlspecialchars($d['id']) . '"' : '' ?> style="transition-delay:<?= ($i%3)*0.06 ?>s" data-category="<?= htmlspecialchars($d['cat'] ?? $d['title']) ?>">
        <div class="service-card-lg" style="<?= $is_featured ? 'border:1.5px solid rgba(28,34,128,0.22);box-shadow:0 8px 25px rgba(28,34,128,0.08);background:linear-gradient(180deg,#ffffff 0%,#fcfdfe 100%);' : '' ?>">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="icon-box mb-0" style="background:<?= $d['color'] ?>;color:<?= $d['text_color'] ?>;"><i class="fas <?= $d['icon'] ?>"></i></div>
            <?php if (!empty($d['badge'])): ?>
              <span class="badge" style="background:<?= $d['badge_color'] ?>;color:#fff;font-size:10px;padding:5px 10px;font-weight:700;letter-spacing:0.5px;"><?= $d['badge'] ?></span>
            <?php endif; ?>
          </div>
          <h4 style="font-weight:800;"><?= $d['title'] ?></h4>
          <p><?= $d['desc'] ?></p>
          <ul class="service-sublist">
            <?php foreach($d['items'] as $item): ?>
            <li><i class="fas fa-check-circle" style="color:<?= $d['badge_color'] ?>;"></i> <span><?= $item ?></span></li>
            <?php endforeach; ?>
          </ul>
          <?php if (!empty($d['sla']) || !empty($d['stack'])): ?>
          <div class="svc-spec-box">
            <?php if (!empty($d['sla'])): ?><div><strong><i class="fas fa-tachometer-alt me-1"></i>SLA:</strong> <?= $d['sla'] ?></div><?php endif; ?>
            <?php if (!empty($d['stack'])): ?><div><strong><i class="fas fa-tools me-1"></i>Stack / Compliance:</strong> <?= $d['stack'] ?></div><?php endif; ?>
          </div>
          <?php endif; ?>
          <div class="d-flex gap-2 mt-auto">
            <a href="<?= $d['link'] ?>" class="btn flex-grow-1" style="background:linear-gradient(135deg,#1C2280,#2d35c4);color:#fff;border-radius:10px;font-size:13px;font-weight:700;padding:11px 14px;text-align:center;"><?= !empty($d['btn_text']) ? htmlspecialchars($d['btn_text']) : 'Explore Service →' ?></a>
            <?php if (!str_starts_with($d['link'], 'contact.php')): ?>
            <a href="contact.php?service=<?= urlencode($d['quote_svc'] ?? strip_tags($d['title'])) ?>" class="btn btn-outline-secondary" style="border-radius:10px;font-size:12.5px;font-weight:600;padding:11px 12px;white-space:nowrap;" title="Request Quote"><i class="fas fa-paper-plane"></i> Quote</a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ═══════ HOW WE DO IT & HOW WE IMPLEMENT (6-PHASE LIFECYCLE) ═══════ -->
<section class="py-5" id="how-we-implement" style="background:#ffffff;">
  <div class="container">
    <div class="text-center mb-5 scroll-reveal">
      <div class="section-tag">End-to-End Execution Methodology</div>
      <h2 class="section-title mt-2">How We Do It &amp; <span class="highlight">How We Implement</span></h2>
      <div class="section-divider"></div>
      <p style="color:#475569;font-size:15.5px;max-width:740px;margin:10px auto 0;">
        Every software project, BPO operation, manpower deployment, and payroll mandate follows our audited CMMI Level 3 &amp; ISO 27001 implementation framework — ensuring zero disruption, full legal compliance, and measurable ROI from week one.
      </p>
    </div>

    <div class="row g-4 mb-5">
      <?php
      $phases = [
        [
          'step'=>'Phase 01 &bull; Days 1–3',
          'icon'=>'fa-search',
          'title'=>'Discovery, Scope Audit &amp; Blueprint',
          'desc'=>'We analyze your existing workflows, volume forecasts, tech stack, and regulatory scope (HIPAA, ISO 27001, PF/ESIC/CLRA) to define clear KPIs, SLAs, and deliverable milestones.',
          'points'=>['Stakeholder workshops &amp; SOP documentation','Volume, skill matrix &amp; turnaround SLA mapping','Final architecture / staffing &amp; implementation plan']
        ],
        [
          'step'=>'Phase 02 &bull; Days 3–7',
          'icon'=>'fa-shield-alt',
          'title'=>'Security Setup, VDI &amp; Talent Mapping',
          'desc'=>'Strict NDA/DPA execution, encrypted VPN/VDI environment setup, access-role hardening, and technical screening or domain certification matching for every assigned resource.',
          'points'=>['ISO 27001 &amp; HIPAA sandbox / VDI provisioning','Multi-round technical &amp; background screening (BGV)','Dedicated Delivery Manager &amp; SPOC assignment']
        ],
        [
          'step'=>'Phase 03 &bull; Weeks 1–2',
          'icon'=>'fa-vial',
          'title'=>'Pilot Execution &amp; Calibration Sprint',
          'desc'=>'Before full cutover, we run a controlled pilot — Sprint 1 build, sample title/RCM batch, test payroll run, or candidate shortlist — calibrated side-by-side against your internal benchmarks.',
          'points'=>['100% dual-layer QC on pilot deliverables','Latency, format &amp; edge-case playbook tuning','Formal client sign-off on quality thresholds']
        ],
        [
          'step'=>'Phase 04 &bull; Week 2 Onward',
          'icon'=>'fa-rocket',
          'title'=>'Full-Scale Rollout &amp; Integration',
          'desc'=>'Transition into multi-shift production, CI/CD release pipelines, EHR/SoftPro/ERP connectivity, or on-site/hybrid workforce onboarding with real-time attendance &amp; task tracking.',
          'points'=>['Seamless transition with zero downtime','Biometric / HRMS &amp; statutory portal integration','Daily standups, queue tracking &amp; shift handovers']
        ],
        [
          'step'=>'Phase 05 &bull; Continuous',
          'icon'=>'fa-check-double',
          'title'=>'Dual-Tier QA, Audits &amp; Compliance',
          'desc'=>'Every output undergoes maker-checker validation plus independent QA audits. For payroll &amp; manpower, statutory returns (PF, ESIC, PT, TDS, Form 16) are cross-verified every cycle.',
          'points'=>['99.8% target SLA &amp; defect-prevention controls','Automated vulnerability &amp; compliance checks','Zero-delay payroll cutoff &amp; bank payout verification']
        ],
        [
          'step'=>'Phase 06 &bull; Monthly / QBR',
          'icon'=>'fa-chart-line',
          'title'=>'Optimization, MIS Reporting &amp; Scaling',
          'desc'=>'Transparent weekly MIS dashboards, Quarterly Business Reviews (QBRs), AI/RPA workflow automation to lower costs over time, and rapid ramp-up or ramp-down of pods on demand.',
          'points'=>['Live KPI, productivity &amp; cost-savings reporting','Automation upgrades (IDP, bots, scripts)','Instant elastic scaling across any domain']
        ]
      ];
      foreach ($phases as $ph): ?>
      <div class="col-md-6 col-lg-4 scroll-reveal">
        <div class="process-phase-card">
          <div class="process-phase-num"><i class="fas <?= $ph['icon'] ?>"></i> <?= $ph['step'] ?></div>
          <h4 style="font-size:17px;font-weight:700;color:#0f172a;margin-bottom:8px;"><?= $ph['title'] ?></h4>
          <p style="font-size:13.5px;color:#475569;line-height:1.65;margin-bottom:12px;"><?= $ph['desc'] ?></p>
          <ul class="service-sublist mb-0">
            <?php foreach ($ph['points'] as $pt): ?>
            <li><i class="fas fa-check-circle" style="color:#10b981;"></i> <span><?= $pt ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Track-Specific Implementation Breakdown -->
    <div id="implementation-tracks" class="pt-3">
      <div class="text-center mb-4 scroll-reveal">
        <h3 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:1.65rem;color:#1C2280;">How Implementation Works <span class="highlight">By Service Track</span></h3>
        <p style="font-size:14.5px;color:#64748b;max-width:650px;margin:6px auto 0;">Tailored execution workflows built specifically for Software/AI, Managed BPO, and Manpower &amp; Payroll engagements.</p>
      </div>
      <div class="row g-4 mb-4">
        <div class="col-lg-4 scroll-reveal">
          <div class="impl-track-card">
            <span class="badge bg-primary mb-2" style="font-size:10.5px;">TRACK 01 &bull; IT, CLOUD &amp; AI</span>
            <h5 style="font-weight:800;color:#0f172a;">Software, Cloud &amp; AI Delivery</h5>
            <ul class="impl-step-list">
              <li><span class="impl-step-badge">1</span><span><strong>Architecture &amp; Backlog:</strong> System design, AWS/cloud topology, security posture &amp; sprint roadmap.</span></li>
              <li><span class="impl-step-badge">2</span><span><strong>Agile 2-Week Sprints:</strong> Feature development in Java, Python, React, or LLM/RAG pipelines with Git code reviews.</span></li>
              <li><span class="impl-step-badge">3</span><span><strong>Automated QA &amp; VA Hardening:</strong> Playwright/Selenium regression, API testing &amp; OS/cloud security patching.</span></li>
              <li><span class="impl-step-badge">4</span><span><strong>CI/CD &amp; 24/7 SRE Support:</strong> Zero-downtime production deployment, CloudWatch telemetry &amp; ongoing maintenance.</span></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4 scroll-reveal">
          <div class="impl-track-card">
            <span class="badge bg-danger mb-2" style="font-size:10.5px;">TRACK 02 &bull; MANAGED BPO</span>
            <h5 style="font-weight:800;color:#0f172a;">Healthcare, Title, Finance &amp; Publishing</h5>
            <ul class="impl-step-list">
              <li><span class="impl-step-badge" style="background:#CC2228;">1</span><span><strong>SOP &amp; System Connect:</strong> Secure VDI setup into SoftPro, Qualia, EHR/RCM tools, Yardi, or InDesign/XML workflows.</span></li>
              <li><span class="impl-step-badge" style="background:#CC2228;">2</span><span><strong>Pilot Calibration Batch:</strong> Process initial sample orders and lock formatting, coding, and SLA rules.</span></li>
              <li><span class="impl-step-badge" style="background:#CC2228;">3</span><span><strong>Maker-Checker Production:</strong> Dual-pass senior review guaranteeing 99.8% title/coding accuracy.</span></li>
              <li><span class="impl-step-badge" style="background:#CC2228;">4</span><span><strong>Daily SLA &amp; Turnaround Reports:</strong> Express 12–24h queues with automated status &amp; exception MIS.</span></li>
            </ul>
          </div>
        </div>
        <div class="col-lg-4 scroll-reveal">
          <div class="impl-track-card">
            <span class="badge bg-success mb-2" style="font-size:10.5px;">TRACK 03 &bull; WORKFORCE &amp; PAYROLL</span>
            <h5 style="font-weight:800;color:#0f766e;">Manpower Supply, Payroll &amp; Staffing</h5>
            <ul class="impl-step-list">
              <li><span class="impl-step-badge" style="background:#0f766e;">1</span><span><strong>JD &amp; Compliance Scoping:</strong> Define roles, shift patterns, skill matrix, budget &amp; state labour rules across India.</span></li>
              <li><span class="impl-step-badge" style="background:#0f766e;">2</span><span><strong>48–72h Vetting &amp; BGV:</strong> Technical assessment, ID/address/employment verification &amp; rapid shortlists.</span></li>
              <li><span class="impl-step-badge" style="background:#0f766e;">3</span><span><strong>Onboarding &amp; Payroll Integration:</strong> Offer letters, UAN/PF/ESIC/PT registration &amp; biometric attendance sync.</span></li>
              <li><span class="impl-step-badge" style="background:#0f766e;">4</span><span><strong>Monthly Runs &amp; Account Care:</strong> On-time salary disbursement, Form 16, statutory challans &amp; instant replacement support.</span></li>
            </ul>
          </div>
        </div>
      </div>

      <!-- Flexible Engagement Models Row -->
      <div class="row g-3 scroll-reveal">
        <div class="col-md-4">
          <div class="p-3 rounded-3 h-100" style="background:#f0f4ff;border:1px solid #c7d7fe;">
            <div style="font-size:12px;font-weight:700;color:#1C2280;text-transform:uppercase;">Model 01 &bull; Staff Augmentation</div>
            <div style="font-weight:700;font-size:15px;color:#0f172a;margin:4px 0;">Dedicated FTEs &amp; Agile Pods</div>
            <p style="font-size:12.8px;color:#475569;margin:0;">Pre-vetted specialists working exclusively in your time zone under your direct technical or operational lead, while we manage HR, IT infra, and payroll.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 rounded-3 h-100" style="background:#fff1f2;border:1px solid #fecdd3;">
            <div style="font-size:12px;font-weight:700;color:#be123c;text-transform:uppercase;">Model 02 &bull; Turnkey Outsourcing</div>
            <div style="font-weight:700;font-size:15px;color:#0f172a;margin:4px 0;">Managed SLA &amp; Fixed-Scope Delivery</div>
            <p style="font-size:12.8px;color:#475569;margin:0;">End-to-end outcome ownership managed by Vortexsoft Delivery Leads — ideal for software builds, 24/7 BPO queues, title searches, medical billing, and XML production.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="p-3 rounded-3 h-100" style="background:#ecfdf5;border:1px solid #a7f3d0;">
            <div style="font-size:12px;font-weight:700;color:#047857;text-transform:uppercase;">Model 03 &bull; Manpower &amp; Payroll</div>
            <div style="font-weight:700;font-size:15px;color:#0f172a;margin:4px 0;">Third-Party Staffing &amp; Build-Operate-Transfer</div>
            <p style="font-size:12.8px;color:#475569;margin:0;">Contract manpower mobilization on Vortexsoft's compliance payroll (PF, ESIC, PT, TDS, CLRA) or turnkey Build-Operate-Transfer (BOT) centers across India.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════ ALL-DOMAIN STAFF AUGMENTATION, MANPOWER & PAYROLL MATRIX ═══════ -->
<section class="py-5" id="all-domains-workforce" style="background:linear-gradient(135deg,#080B1A 0%,#131A4A 60%,#0D1035 100%);color:#fff;">
  <div class="container">
    <div class="text-center mb-5 scroll-reveal">
      <div class="section-tag" style="background:rgba(91,168,212,.15);color:#7dd3fc;border:1px solid rgba(91,168,212,.3);">Cross-Industry Workforce Solutions</div>
      <h2 class="section-title text-white mt-2">Staff Augmentation, Manpower Supply &amp; Payroll <span style="color:#5BA8D4;">For All Domains</span></h2>
      <p style="color:rgba(255,255,255,.78);font-size:15.5px;max-width:740px;margin:10px auto 0;">
        Whether you need a single domain specialist, an agile offshore engineering pod, third-party contract manpower, or fully managed multi-state payroll, Vortexsoft supplies vetted talent across every business vertical.
      </p>
    </div>

    <div class="row g-3 mb-4">
      <?php
      $workforce_domains = [
        ['icon'=>'fa-laptop-code', 'color'=>'#60a5fa', 'domain'=>'IT, Software &amp; Cloud', 'roles'=>'Java, Python, React, Cloud SysAdmins (Linux/AWS), DevOps, QA Automation &amp; SAP Basis'],
        ['icon'=>'fa-robot', 'color'=>'#f472b6', 'domain'=>'AI, ML &amp; Data Engineering', 'roles'=>'LLM Engineers, Data Engineers, Power BI/SQL Analysts, LiDAR &amp; Computer Vision Annotators'],
        ['icon'=>'fa-heartbeat', 'color'=>'#f87171', 'domain'=>'Healthcare &amp; RCM', 'roles'=>'AAPC/AHIMA Medical Coders, Medical Billers, AR Callers, Denial &amp; Prior Auth Specialists'],
        ['icon'=>'fa-landmark', 'color'=>'#34d399', 'domain'=>'US Title &amp; Real Estate', 'roles'=>'40-Year Title Abstractors, Mortgage Loan Processors, Escrow &amp; Commercial Lease Analysts'],
        ['icon'=>'fa-calculator', 'color'=>'#fbbf24', 'domain'=>'Finance, Accounts &amp; Tax', 'roles'=>'Bookkeepers, AP/AR Accountants, GST/TDS Executives, Payroll Officers &amp; Audit Analysts'],
        ['icon'=>'fa-book-open', 'color'=>'#a78bfa', 'domain'=>'Publishing &amp; Tech Docs', 'roles'=>'JATS/BITS/S1000D XML Engineers, InDesign Typesetters, WCAG Accessibility &amp; Copyeditors'],
        ['icon'=>'fa-headset', 'color'=>'#38bdf8', 'domain'=>'Customer Care &amp; BPO', 'roles'=>'Voice/Non-Voice Executives, Technical Support Agents, Team Leaders &amp; QA Auditors'],
        ['icon'=>'fa-industry', 'color'=>'#fb923c', 'domain'=>'Enterprise, Logistics &amp; Admin', 'roles'=>'HR Recruiters, MIS Coordinators, Freight Ops, Back-Office Executives &amp; Facility Manpower']
      ];
      foreach ($workforce_domains as $wd): ?>
      <div class="col-md-6 col-lg-3 scroll-reveal">
        <div style="background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:16px;padding:22px;height:100%;">
          <div style="width:42px;height:42px;border-radius:11px;background:rgba(255,255,255,.09);color:<?= $wd['color'] ?>;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:12px;">
            <i class="fas <?= $wd['icon'] ?>"></i>
          </div>
          <h5 style="font-size:15.5px;font-weight:700;color:#fff;margin-bottom:8px;"><?= $wd['domain'] ?></h5>
          <p style="font-size:13px;color:rgba(255,255,255,.74);line-height:1.6;margin:0;"><?= $wd['roles'] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="p-4 rounded-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.16);">
      <div class="d-flex flex-wrap gap-4" style="font-size:13.5px;color:rgba(255,255,255,.9);">
        <span><i class="fas fa-bolt text-warning me-2"></i><strong>48–72 Hr</strong> Candidate Shortlist</span>
        <span><i class="fas fa-shield-alt text-success me-2"></i><strong>100% PF, ESIC, TDS &amp; CLRA</strong> Compliance</span>
        <span><i class="fas fa-layer-group text-info me-2"></i><strong>On-Site, Hybrid &amp; Remote</strong> Models</span>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="contact.php?service=Manpower+Supply+%26+Contract+Staffing" class="btn fw-bold px-4 py-2" style="background:#CC2228;color:#fff;border-radius:10px;font-size:13.5px;">Request Manpower / Staff <i class="fas fa-arrow-right ms-1"></i></a>
        <a href="manpower-payroll-services/index.php" class="btn btn-outline-light fw-semibold px-4 py-2" style="border-radius:10px;font-size:13.5px;">Manpower &amp; Payroll Details</a>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5" style="background:#fff;">
  <div class="container text-center">
    <h3 style="font-family:'Poppins',sans-serif;font-weight:800;color:#1C2280;margin-bottom:12px;">Need a Customized Solution?</h3>
    <p style="color:#64748b;font-size:16px;max-width:550px;margin:0 auto 24px;">Our engineering and operations team can tailor any workflow to match your exact enterprise requirements.</p>
    <a href="contact.php" class="btn" style="background:linear-gradient(135deg,#CC2228,#9e1a1f);color:#fff;border-radius:10px;padding:14px 32px;font-weight:700;font-size:15px;"><i class="fas fa-paper-plane me-2"></i> Schedule Executive Consultation</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
<script>
function filterSvc(btn) {
  var filter = btn.getAttribute('data-filter');
  document.querySelectorAll('.svc-filter-btn').forEach(function(b){ b.classList.remove('active'); });
  btn.classList.add('active');
  document.querySelectorAll('.svc-item').forEach(function(item){
    if (filter === 'All' || item.getAttribute('data-category') === filter) {
      item.classList.remove('hidden');
    } else {
      item.classList.add('hidden');
    }
  });
}
</script>
