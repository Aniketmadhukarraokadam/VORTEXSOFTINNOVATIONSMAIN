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

.service-card-lg{background:#fff;border-radius:20px;padding:32px;border:1px solid #e8ecff;box-shadow:0 4px 20px rgba(28,34,128,.06);transition:all .3s;height:100%;display:flex;flex-direction:column}
.service-card-lg:hover{transform:translateY(-6px);box-shadow:0 15px 40px rgba(28,34,128,.14);border-color:transparent}
.service-card-lg .icon-box{width:60px;height:60px;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:24px;margin-bottom:20px}
.service-card-lg h4{font-size:18px;font-weight:700;color:#1e293b;margin-bottom:10px}
.service-card-lg p{font-size:14px;color:#64748b;line-height:1.7;margin-bottom:20px;flex-grow:1}
.service-sublist{list-style:none;padding:0;margin:0 0 20px;font-size:13px;color:#475569}
.service-sublist li{padding:4px 0;display:flex;align-items:center;gap:8px}
.service-sublist li i{color:#CC2228;font-size:11px}
</style>


<!-- Hero -->
<div class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-3"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="index.php">Home</a></li><li class="breadcrumb-item active">Services</li></ol></nav>
    <h1>Our <span style="color:#5BA8D4;">Services</span> Directory</h1>
    <p style="color:rgba(255,255,255,.75);font-size:16px;margin-top:12px;max-width:600px;">Comprehensive IT, BPO, Healthcare, Publishing, and AI Data solutions delivered by 200+ professionals worldwide.</p>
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
          'link'=>'index.php#ai-products',
          'btn_text'=>'Explore HRMS Platform →'
        ],
        [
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
          'link'=>'health-care-services/index.php',
          'btn_text'=>'Explore Healthcare Services →'
        ],
        [
          'title'=>'Real Estate, Title & Settlement Services',
          'cat'=>'Real Estate',
          'badge'=>'FLAGSHIP REAL ESTATE & TITLE',
          'badge_color'=>'#10b981',
          'icon'=>'fa-building',
          'color'=>'rgba(16,185,129,.08)',
          'text_color'=>'#10b981',
          'featured'=>true,
          'desc'=>'Commercial lease administration, CAM audits, property accounting, title search, commitment typing, policy preparation, and mortgage settlement support.',
          'items'=>['Commercial Lease Abstraction & Administration','CAM Expense Reconciliation & Audit','Title Search, Examination & Policy Typing','Property Accounting & Rent Roll Verification','Mortgage Closing & Settlement Support'],
          'link'=>'real-estate-services/index.php',
          'btn_text'=>'Explore Real Estate & Title →'
        ],
        [
          'title'=>'STM Publishing & Media Prepress',
          'cat'=>'Publishing',
          'badge'=>'FLAGSHIP PUBLISHING BPO',
          'badge_color'=>'#1C2280',
          'icon'=>'fa-book',
          'color'=>'rgba(28,34,128,.08)',
          'text_color'=>'#1C2280',
          'featured'=>true,
          'desc'=>'Digital prepress, automated journal typesetting, eBook conversion (ePUB3, NIMAS, XML), WCAG accessibility tagging, and copyediting production.',
          'items'=>['Academic Journal & STM Book Typesetting','ePUB3, Fixed Layout & XML Conversion','Alt-Text Writing & Mathematical Image Description','WCAG 2.1 AA PDF/eBook Accessibility Tagging','Copyediting & Proofreading Production'],
          'link'=>'publishing-services/index.php',
          'btn_text'=>'Explore Publishing Services →'
        ],
        [
          'title'=>'AI & Intelligent Automation Services',
          'cat'=>'AI & Data',
          'badge'=>'CORE ENTERPRISE DOMAIN',
          'badge_color'=>'#CC2228',
          'icon'=>'fa-robot',
          'color'=>'rgba(204,34,40,.08)',
          'text_color'=>'#CC2228',
          'featured'=>true,
          'desc'=>'Autonomous AI solutions, business process automation (BPA), Intelligent Document Processing (IDP), and high-precision AI data annotation datasets.',
          'items'=>['Custom AI Solutions & Autonomous AI Agents','Intelligent Document Processing (IDP) with OCR & NLP','Image, Video, Text & 3D LiDAR AI Data Annotation','RPA & Business Process Automation (BPA)','AI-Assisted Operations & Human-in-the-Loop Validation'],
          'link'=>'data-annotation-services/index.php',
          'btn_text'=>'Explore AI & Automation →'
        ],
        [
          'title'=>'Custom Software & Business Portals',
          'cat'=>'IT & Software',
          'badge'=>'CORE ENTERPRISE DOMAIN',
          'badge_color'=>'#5BA8D4',
          'icon'=>'fa-laptop-code',
          'color'=>'rgba(91,168,212,.08)',
          'text_color'=>'#5BA8D4',
          'featured'=>true,
          'desc'=>'Bespoke custom software engineering, enterprise CRM, ERP, HRMS platforms, customer portals, internal management dashboards, and microservices.',
          'items'=>['Custom Software & Scalable Web Application Development','Enterprise CRM, ERP & HRMS System Engineering','Executive Dashboards & Real-Time Business Management','Customer Portals & Internal Employee Portals','Custom RESTful & GraphQL API Integrations'],
          'link'=>'software-solutions/index.php',
          'btn_text'=>'Explore Software Portals →'
        ],
        [
          'title'=>'ERP & SAP Enterprise Solutions',
          'cat'=>'IT & Software',
          'badge'=>'CORE ENTERPRISE DOMAIN',
          'badge_color'=>'#1C2280',
          'icon'=>'fa-network-wired',
          'color'=>'rgba(28,34,128,.08)',
          'text_color'=>'#1C2280',
          'featured'=>true,
          'desc'=>'ERP implementation, customization, SAP consulting, enterprise workflow automation systems, and enterprise cloud application management.',
          'items'=>['ERP Solutions & End-to-End Implementation','ERP Customization & Legacy System Integration','SAP Consulting & Cloud Migration Services','Business Workflow & Enterprise Automation Systems','Custom Enterprise Applications'],
          'link'=>'software-solutions/index.php',
          'btn_text'=>'Explore ERP Solutions →'
        ],
        [
          'title'=>'Marketing Automation & MarTech',
          'cat'=>'Digital Marketing',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#f59e0b',
          'icon'=>'fa-bullhorn',
          'color'=>'rgba(245,158,11,.08)',
          'text_color'=>'#f59e0b',
          'desc'=>'Automated lead generation, CRM & email campaign workflows, omnichannel marketing automation, customer funnel tracking, and analytics dashboards.',
          'items'=>['Marketing & Automated Lead Generation Systems','CRM Automation & Email Campaign Sequences','Multi-Channel Campaign Automation','Customer Workflow & Funnel Tracking','Real-Time Executive Reporting Dashboards'],
          'link'=>'digital-marketing-service/index.php',
          'btn_text'=>'Explore Marketing Services →'
        ],
        [
          'title'=>'Accounting & Financial BPO',
          'cat'=>'Accounting',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#8b5cf6',
          'icon'=>'fa-calculator',
          'color'=>'rgba(139,92,246,.08)',
          'text_color'=>'#8b5cf6',
          'desc'=>'Full-cycle bookkeeping, payroll processing, accounts payable/receivable management, and financial audit & tax preparation support.',
          'items'=>['Bookkeeping & Ledger Setup','Payroll Processing & Compliance','Accounts Payable / Receivable Management','Financial Audit & Tax Filing Support'],
          'link'=>'accounting-services/index.php',
          'btn_text'=>'Explore Accounting Services →'
        ],
        [
          'title'=>'Logistics & Supply Chain Operations',
          'cat'=>'Logistics',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#ec4899',
          'icon'=>'fa-truck',
          'color'=>'rgba(236,72,153,.08)',
          'text_color'=>'#ec4899',
          'desc'=>'Freight document processing, bill of lading entry, dispatch coordination, inventory tracking, and supply chain logistics analytics.',
          'items'=>['Bill of Lading Processing & Verification','Freight Audit & Data Entry','Inventory Tagging & Warehouse Tracking','Shipping Logistics Analytics'],
          'link'=>'logistics-services/index.php',
          'btn_text'=>'Explore Logistics Operations →'
        ],
        [
          'title'=>'Technical Publications & S1000D',
          'cat'=>'Technical Publications',
          'badge'=>'ENTERPRISE SERVICE',
          'badge_color'=>'#CC2228',
          'icon'=>'fa-file-alt',
          'color'=>'rgba(204,34,40,.08)',
          'text_color'=>'#CC2228',
          'desc'=>'Technical writing, S1000D / DITA XML conversion, equipment maintenance manuals, and illustrated parts catalogs (IPC) for defense & aerospace.',
          'items'=>['Technical Manual Writing & Authoring','S1000D / DITA XML Modular Conversion','Illustrated Parts Catalogs (IPC) Creation','Multi-lingual Technical Documentation'],
          'link'=>'technical-publication-service/index.php',
          'btn_text'=>'Explore Technical Publications →'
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
          'link'=>'manpower-payroll-services/index.php',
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
          'link'=>'payroll-processing-services/index.php',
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
          'link'=>'contact.php?service=Staff+Augmentation+%28All+Domains%29',
          'btn_text'=>'Hire Across Any Domain →'
        ]
      ];

      foreach($domains as $i=>$d): 
        $is_featured = !empty($d['featured']);
      ?>
      <div class="col-lg-4 col-md-6 scroll-reveal svc-item"<?= !empty($d['id']) ? ' id="' . htmlspecialchars($d['id']) . '"' : '' ?> style="transition-delay:<?= ($i%3)*0.1 ?>s" data-category="<?= htmlspecialchars($d['cat'] ?? $d['title']) ?>">
        <div class="service-card-lg" style="<?= $is_featured ? 'border:1.5px solid rgba(28,34,128,0.25);box-shadow:0 8px 25px rgba(28,34,128,0.08);background:linear-gradient(180deg,#ffffff 0%,#fcfdfe 100%);' : '' ?>">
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
            <li><i class="fas fa-check-circle" style="color:<?= $d['badge_color'] ?>;"></i> <?= $item ?></li>
            <?php endforeach; ?>
          </ul>
          <a href="<?= $d['link'] ?>" class="btn mt-auto" style="background:linear-gradient(135deg,#1C2280,#2d35c4);color:#fff;border-radius:10px;font-size:13px;font-weight:700;padding:12px;text-align:center;"><?= !empty($d['btn_text']) ? htmlspecialchars($d['btn_text']) : 'Explore Service →' ?></a>
        </div>
      </div>
      <?php endforeach; ?>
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
