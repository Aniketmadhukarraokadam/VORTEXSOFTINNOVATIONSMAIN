<?php
/**
 * Vortexsoft Innovations — Careers & Job Openings (careers.php)
 * Clean, Professional, Multi-Column Careers Portal
 * Active Openings: Java Developer, Python Developer, Data Engineer, HR Executive, 
 * Associate Process Analyst, Title Search Executive, BPO Executive, KPO Analyst, Medical Coder
 */

if (isset($_GET['purge']) && !headers_sent()) {
    @header('X-LiteSpeed-Purge: *');
}

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

$page_title    = 'Careers & Job Openings | Vortexsoft Innovations Private Limited';
$page_desc     = 'Explore career opportunities and internships at Vortexsoft Innovations. Join our QA testing (automation & manual), engineering, US mortgage, SAP Basis, digital marketing, healthcare, and analytics teams in Pune, Hyderabad, Mumbai, Bengaluru & Remote.';
$canonical_url = SITE_URL . '/careers.php';
$prefix        = './';

// Fetch jobs with fast file-based cache for maximum page speed (0ms DB delay)
$jobs       = [];
$cache_file = __DIR__ . '/config/jobs_cache.json';
$cache_ttl  = 1800; // 30 minutes

if (file_exists($cache_file) && (time() - filemtime($cache_file) < $cache_ttl) && filemtime($cache_file) >= filemtime(__FILE__)) {
    $cached = @json_decode(@file_get_contents($cache_file), true);
    if (is_array($cached) && count($cached) >= 30) {
        $jobs = $cached;
    } else {
        @unlink($cache_file);
    }
}

if (empty($jobs)) {
    try {
        $db = getDB();
        if ($db) {
            if (function_exists('ensure_job_31_seeded')) {
                ensure_job_31_seeded($db);
            }
            // Ensure database is populated with the complete 30 job openings and internships
            $existing_count = (int)$db->query("SELECT COUNT(*) FROM jobs WHERE is_active=1")->fetchColumn();
            if ($existing_count < 30) {
                $seed_stmt = $db->prepare("REPLACE INTO jobs (id, title, department, type, location, experience_range, skills_json, description, is_urgent, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1, ?)");
                $seed_rows = [
                    [1, 'Java Developer', 'IT & Software', 'Full Time', 'Bengaluru / Pune / Remote', '2–5 years', 'Java, Spring Boot, Microservices, Hibernate, REST APIs, SQL, Docker', 'Design, build, and maintain robust enterprise backend microservices and RESTful APIs using modern Java and Spring Boot. Optimize high-volume database queries and collaborate on cloud-native deployments.', 1, 1],
                    [2, 'Python Developer', 'IT & Software', 'Full Time', 'Bengaluru / Remote', '2–5 years', 'Python, Django, FastAPI, PostgreSQL, REST APIs, Celery, Docker', 'Develop scalable backend applications, automated data pipelines, and high-performance REST APIs. Collaborate with product teams to build clean architectures with Python, FastAPI, and PostgreSQL.', 1, 2],
                    [3, 'Data Engineer', 'IT & Software', 'Full Time', 'Bengaluru / Remote', '2–5 years', 'Python, SQL, Apache Spark, Airflow, ETL Pipelines, Snowflake, AWS', 'Design, construct, and operationalize resilient batch and real-time ETL pipelines. Manage data ingestion, transformation workflows, and cloud data warehouses ensuring high data reliability.', 1, 3],
                    [4, 'React Developer', 'IT & Software', 'Full Time', 'Bengaluru / Pune / Remote', '2–4 years', 'React.js, TypeScript, Redux Toolkit, Tailwind CSS, Next.js, REST APIs', 'Build responsive, accessible, high-performance web applications and enterprise dashboards using React.js and modern front-end state architectures.', 1, 4],
                    [5, 'DevOps Engineer', 'IT & Software', 'Full Time', 'Bengaluru / Remote', '2–5 years', 'AWS, Docker, Kubernetes, CI/CD, Terraform, GitHub Actions, Linux', 'Architect resilient CI/CD release pipelines, manage container orchestration with Kubernetes, and maintain cloud infrastructure on AWS with automated telemetry.', 1, 5],
                    [6, 'AI Engineer', 'IT & Software', 'Full Time', 'Bengaluru / Remote', '2–5 years', 'PyTorch, LLMs, LangChain, Hugging Face, Computer Vision, FastAPI', 'Design and implement production-grade generative AI pipelines, computer vision models, and fine-tune large language models for enterprise clients.', 1, 6],
                    [7, 'QA Engineer', 'IT & Software', 'Full Time', 'Pune / Bengaluru', '1–4 years', 'Selenium, Cypress, Manual Testing, API Testing, Postman, JIRA, SQL', 'Execute rigorous end-to-end regression, automated browser testing, and API verification to guarantee zero-defect software releases.', 0, 7],
                    [8, 'HR Executive', 'Human Resources', 'Full Time', 'Pune / Bengaluru', '1–4 years', 'Talent Acquisition, IT Recruitment, Onboarding, Employee Engagement, HR Operations', 'Manage end-to-end talent acquisition for engineering, AI, and BPO divisions. Coordinate interviews, campus drives, new hire onboarding, HR policies, and employee engagement programs.', 0, 8],
                    [9, 'IT Recruiter', 'Human Resources', 'Full Time', 'Bengaluru / Pune', '1–4 years', 'Technical Sourcing, LinkedIn Recruiter, Candidate Screening, Offer Negotiation', 'Source, engage, and recruit top technical talent across software engineering, cloud, data science, and AI disciplines for high-growth client engagements.', 0, 9],
                    [10, 'Accounts Executive', 'Finance & Accounting', 'Full Time', 'Pune HQ', '1–4 years', 'Tally Prime, QuickBooks, GST Filing, TDS, Invoicing, Bank Reconciliation', 'Manage day-to-day corporate financial transactions, accounts payable, receivables, statutory tax filings, payroll disbursements, and vendor reconciliations.', 0, 10],
                    [11, 'Associate Process Analyst', 'Business Operations', 'Full Time', 'Pune / Bengaluru', '1–3 years', 'Process Mapping, Data Analysis, MIS Reporting, Workflow Optimization, Advanced Excel', 'Analyze business operations workflows, map process lifecycles, and identify operational bottlenecks. Create comprehensive MIS reporting dashboards and optimize client turnaround times.', 0, 11],
                    [12, 'Operations Coordinator', 'Business Operations', 'Full Time', 'Pune HQ', '1–3 years', 'SLA Tracking, Client Reporting, Shift Management, Workflow Coordination', 'Monitor real-time operational delivery queues, track adherence to stringent client SLAs, and coordinate daily shift handovers across multidisciplinary BPO teams.', 0, 12],
                    [13, 'Title Search Executive', 'Real Estate BPO', 'Full Time', 'Pune HQ', '1–4 years', '40-Year Title Searches, Deed Chains, Mortgage Liens, Tax Searches, SoftPro, Qualia', 'Conduct detailed title searches and examinations on US county property records. Verify ownership deed chains, identify open liens and taxes, and prepare commitment packages for US title settlement clients.', 1, 13],
                    [14, 'Lease Analyst', 'Real Estate BPO', 'Full Time', 'Pune / Bengaluru', '1–4 years', 'Commercial Lease Abstraction, Rent Roll Audit, CAM Reconciliation, MRI, Yardi', 'Abstract complex commercial lease agreements, extract critical financial terms, dates, and CAM escalation clauses into industry ERP platforms like Yardi and MRI.', 1, 14],
                    [15, 'Tax Search Analyst', 'Real Estate BPO', 'Full Time', 'Pune HQ', '1–3 years', 'Property Tax Research, Municipal Liens, Tax Certificates, County Portal Audits', 'Audit municipal property tax records, delinquent assessment rolls, and municipal utility liens across 3,000+ US county assessor portals.', 0, 15],
                    [16, 'BPO Executive', 'Customer Operations', 'Full Time', 'Pune / Bengaluru', '0–3 years', 'Voice & Non-Voice Support, Customer Engagement, CRM Systems, Email Support, Active Listening', 'Provide first-line client communication and transactional support across inbound, outbound, and digital channels. Resolve customer inquiries with precision while maintaining stellar SLA metrics.', 0, 16],
                    [17, 'Team Leader', 'Customer Operations', 'Full Time', 'Pune / Bengaluru', '3–6 years', 'Team Management, Quality Auditing, SLA Adherence, Escalation Handling, Coaching', 'Lead, mentor, and coach frontline operational teams. Drive productivity, monitor KPI scorecards, handle critical client escalations, and champion quality improvement.', 1, 17],
                    [18, 'KPO Analyst', 'Research & Analytics', 'Full Time', 'Bengaluru / Pune', '1–4 years', 'Market Research, Financial Analysis, Business Intelligence, Data Synthesis, Advanced Excel', 'Deliver high-value secondary research, industry benchmarking, and financial analysis for global clients. Synthesize complex data sets into actionable presentation decks and strategic intelligence reports.', 0, 18],
                    [19, 'Data Analyst', 'Research & Analytics', 'Full Time', 'Bengaluru / Pune', '1–4 years', 'SQL, Power BI, Tableau, Python, Data Cleansing, Dashboard Reporting', 'Extract, transform, and analyze enterprise data to build intuitive interactive dashboards and deliver strategic insights for executive decision-makers.', 1, 19],
                    [20, 'Medical Coder', 'Healthcare BPO', 'Full Time', 'Bengaluru / Remote', '1–4 years', 'CPC / COC Certified, ICD-10-CM, CPT-4, HCPCS, E&M Coding, HIPAA Compliance', 'Review clinical documentation and provider charts to assign accurate diagnostic and procedural codes according to US healthcare standards. Maintain >96% accuracy and ensure strict HIPAA adherence.', 1, 20],
                    [21, 'Medical Biller', 'Healthcare BPO', 'Full Time', 'Bengaluru / Remote', '1–4 years', 'Charge Entry, Payment Posting, Claim Scrubbing, CMS-1500, UB-04, Kareo', 'Handle claims scrubbing, electronic submission via clearinghouses, charge entry, payment posting, and insurance verification for US hospital networks.', 1, 21],
                    [22, 'AR Caller', 'Healthcare BPO', 'Full Time', 'Bengaluru / Pune', '1–4 years', 'Denial Management, Payer Follow-up, Claim Appeals, Insurance Verification, EOB Review', 'Proactively follow up with commercial and government payers on aged accounts receivable, investigate claim denial reasons, and file appeals to recover revenue.', 1, 22],
                    [23, 'XML Typesetter', 'Publishing & Prepress', 'Full Time', 'Pune / Remote', '1–4 years', 'JATS XML, BITS XML, InDesign Prepress, MathML, ePUB3, WCAG 2.1 AA', 'Format and convert complex STM academic manuscripts into validated JATS/BITS XML, accessible ePUB3 files, and camera-ready InDesign print layouts.', 0, 23],
                    [24, 'US Mortgage Specialist', 'Real Estate BPO', 'Full Time', 'Pune HQ / Remote', '1–4 years', 'US Mortgage, Loan Processing, Fannie Mae 1003, Encompass, Underwriting, Title Review, Closing Disclosures, Escrow', 'Execute end-to-end US residential and commercial mortgage loan processing and pre-underwriting support. Verify borrower documentation (1003, W-2s, credit reports, bank statements), audit title commitments, track escrow requirements, and prepare TRID-compliant closing disclosure packages for top US lenders.', 1, 24],
                    [25, 'Software Development Intern', 'IT & Software', 'Internship', 'Pune / Bengaluru / Remote', 'Fresher / 0–1 year', 'Java, Python, JavaScript, React.js, Spring Boot, REST APIs, SQL, Git, Problem Solving', 'Fast-track software engineering internship for aspiring developers and fresh graduates. Work directly alongside senior architects to build scalable enterprise web applications, develop RESTful microservices with Java/Python, and master modern Git workflows and cloud deployments.', 1, 25],
                    [26, 'HR Intern', 'Human Resources', 'Internship', 'Pune HQ', 'Fresher / 0–1 year', 'Talent Acquisition, IT Sourcing, Interview Scheduling, LinkedIn Recruiter, Candidate Screening, Onboarding, HR Operations', 'Dynamic human resources internship at our Pune Corporate Headquarters. Gain hands-on exposure across end-to-end IT & BPO recruitment, campus hiring drives, resume screening on LinkedIn, interview pipeline coordination, and corporate employee engagement operations.', 0, 26],
                    [27, 'Digital Marketing Intern', 'Marketing & Growth', 'Internship', 'Pune HQ / Remote', 'Fresher / 0–1 year', 'SEO, AEO, Content Marketing, Google Analytics, Social Media Marketing, Keyword Research, Copywriting, Lead Generation', 'Hands-on digital marketing and search engine optimization internship. Master cutting-edge B2B digital growth strategies including Generative Engine Optimization (GEO), technical SEO audits, high-intent keyword research, LinkedIn B2B campaigns, and organic web traffic analytics.', 0, 27],
                    [28, 'SAP Basis Consultant', 'IT & Software', 'Full Time', 'Bengaluru / Pune / Remote', '2–6 years', 'SAP Basis, SAP S/4HANA, SAP NetWeaver, SAP HANA DB Administration, System Copies, OS/DB Migrations, TMS, Performance Tuning', 'Lead enterprise SAP Basis administration, system monitoring, and S/4HANA infrastructure maintenance. Execute SAP kernel upgrades, database administration on SAP HANA, Transport Management System (TMS) imports, client copies, disaster recovery drills, and security authorizations for global enterprise environments.', 1, 28],
                    [29, 'QA Automation Engineer', 'IT & Software', 'Full Time', 'Pune / Hyderabad / Mumbai / Remote', '2–5 years', 'Selenium WebDriver, Cypress, Playwright, Java, Python, API Testing, RestAssured, Postman, TestNG, CI/CD, Jenkins, Docker, Git, Jira', 'Architect and execute scalable test automation frameworks for enterprise SaaS and cloud platforms across our Pune, Hyderabad, and Mumbai engineering centers. Develop automated UI test suites using Selenium WebDriver, Playwright, and Cypress, design RESTful API automation frameworks using RestAssured, integrate automated tests into CI/CD release pipelines (GitHub Actions/Jenkins), and execute performance & security regression validation to ensure flawless zero-defect releases.', 1, 29],
                    [30, 'QA Manual & Functional Test Specialist', 'IT & Software', 'Full Time', 'Pune / Hyderabad / Mumbai', '1–4 years', 'Manual Testing, Test Case Design, Functional Testing, Regression Testing, Smoke Testing, API Testing, Postman, SQL Queries, JIRA, Bugzilla, STLC, Agile/Scrum, Mobile Testing', 'Execute comprehensive end-to-end manual and functional testing across web and mobile business applications across our Pune, Hyderabad, and Mumbai delivery locations. Author exhaustive test scenarios and test cases, execute test cycles, perform SQL backend data validation, verify REST API responses using Postman, log and track defect lifecycles in Jira, and collaborate closely with cross-functional software engineering teams.', 1, 30]
                ];
                foreach ($seed_rows as $sr) {
                    $seed_stmt->execute($sr);
                }
            }

            $rows = $db->query("SELECT id, title, department, type, location, experience_range, skills_json, description, is_urgent FROM jobs WHERE is_active=1 ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
            foreach ($rows as $r) {
                $dept_lower  = strtolower($r['department'] ?? '');
                $title_lower = strtolower($r['title'] ?? '');

                if (str_contains($dept_lower, 'it') || str_contains($dept_lower, 'software') || str_contains($title_lower, 'developer') || str_contains($title_lower, 'engineer') || str_contains($title_lower, 'qa') || str_contains($title_lower, 'sap') || str_contains($title_lower, 'software development intern')) {
                    $cat = 'IT & Software';
                } elseif (str_contains($dept_lower, 'real estate') || str_contains($title_lower, 'title') || str_contains($title_lower, 'lease') || str_contains($title_lower, 'tax') || str_contains($title_lower, 'mortgage')) {
                    $cat = 'Real Estate BPO';
                } elseif (str_contains($dept_lower, 'health') || str_contains($title_lower, 'medical') || str_contains($title_lower, 'coder') || str_contains($title_lower, 'biller') || str_contains($title_lower, 'ar caller')) {
                    $cat = 'Healthcare BPO';
                } elseif (str_contains($dept_lower, 'customer') || str_contains($title_lower, 'bpo') || str_contains($title_lower, 'team leader')) {
                    $cat = 'Customer & BPO';
                } elseif (str_contains($dept_lower, 'research') || str_contains($title_lower, 'kpo') || str_contains($title_lower, 'data analyst')) {
                    $cat = 'Research & KPO';
                } elseif (str_contains($dept_lower, 'business') || str_contains($dept_lower, 'operation') || str_contains($title_lower, 'process') || str_contains($title_lower, 'coordinator')) {
                    $cat = 'Business Operations';
                } elseif (str_contains($dept_lower, 'marketing') || str_contains($title_lower, 'marketing')) {
                    $cat = 'Corporate & HR';
                } elseif (str_contains($dept_lower, 'human') || str_contains($dept_lower, 'hr') || str_contains($title_lower, 'hr') || str_contains($title_lower, 'recruiter') || str_contains($dept_lower, 'finance') || str_contains($title_lower, 'accounts')) {
                    $cat = 'Corporate & HR';
                } elseif (str_contains($dept_lower, 'publishing') || str_contains($title_lower, 'xml') || str_contains($title_lower, 'epub')) {
                    $cat = 'Publishing & Media';
                } else {
                    $cat = $r['department'] ?: 'General';
                }

                $jobs[] = [
                    'id'         => (int)$r['id'],
                    'title'      => $r['title'],
                    'department' => $r['department'],
                    'category'   => $cat,
                    'type'       => $r['type'],
                    'location'   => $r['location'],
                    'exp'        => $r['experience_range'] ?? '',
                    'skills'     => array_values(array_filter(array_map('trim', explode(',', $r['skills_json'] ?? '')))),
                    'desc'       => $r['description'],
                    'urgent'     => (bool)$r['is_urgent'],
                ];
            }
            if (!empty($jobs)) {
                @file_put_contents($cache_file, json_encode($jobs, JSON_UNESCAPED_UNICODE));
            }
        }
    } catch (Throwable $e) { 
        $jobs = []; 
    }
}

// Clean fallback — 23 curated corporate positions with small, precise titles
if (empty($jobs)) {
    $jobs = [
      [
        'id'         => 31,
        'title'      => 'Cloud Systems Administrator (Linux, Windows & AWS)',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru / Chennai',
        'exp'        => '2–4 Years',
        'skills'     => ['Linux (RHEL, Ubuntu, CentOS)', 'Windows Server (2019/2022/2025)', 'AWS (EC2, EBS, S3, IAM, SSM)', 'VA Remediation', 'OS Patching', 'Qualys / Nessus / AWS Inspector', 'Bash / PowerShell', 'Ansible', 'Active Directory', 'CIS Benchmarks'],
        'desc'       => "Positions Open: 3 Resources | Experience Level: 2–4 Years | Employment Type: Full-Time\n\nRole Summary:\nWe are seeking a hands-on Cloud Systems Administrator to manage, secure, and maintain our hybrid and cloud server infrastructure. You will be responsible for day-to-day Linux and Windows Server administration, Vulnerability Assessment (VA) remediation, OS patching, and managing underlying AWS infrastructure.\n\nKey Responsibilities:\n• OS Administration: Provision, configure, and maintain Linux (RHEL, Ubuntu, CentOS) and Windows Server (2019/2022/2025) environments across on-premises and AWS cloud instances.\n• Vulnerability Assessment (VA) Remediation: Analyze security scan reports (e.g., Qualys, Nessus, AWS Inspector) and execute timely remediation through OS patching, registry/kernel hardening, and configuration updates.\n• Package & Configuration Management: Handle end-to-end software package installations, dependency management, service configurations, and system upgrades using tools like Yum/DNF, APT, PowerShell, and Ansible.\n• AWS Infrastructure Support: Manage and monitor AWS compute and storage resources (EC2, EBS, S3, AMI lifecycle management) and utilize AWS Systems Manager (SSM) for fleet patching and remote administration.\n• System Health & Performance: Monitor server uptime, CPU/memory utilization, disk I/O, and system logs; troubleshoot OS-level bottlenecks, boot failures, and permission issues.\n• Access & Security Compliance: Administer local and domain user access (Active Directory, Group Policy, SSH keys, sudoers) and enforce CIS benchmarks and internal security policies.\n\nRequired Skills & Qualifications:\n• 2–4 years of proven experience in Linux and Windows Server system administration.\n• Strong hands-on experience executing VA remediation, OS hardening, and monthly patch cycles in production environments.\n• Proficiency in package management, service configuration, file systems (LVM, NTFS), and troubleshooting network/OS issues (DNS, DHCP, TCP/IP, SSL/TLS certificates).\n• Working knowledge of AWS (EC2, S3, IAM, VPC basics, CloudWatch, and AWS Systems Manager).\n• Scripting proficiency in Bash and/or PowerShell to automate routine administrative and patching tasks.\n\nGood to Have:\n• Experience with configuration management tools (Ansible, Puppet, or Chef) and relevant certifications (RHCSA, MCSA, or AWS Certified SysOps Administrator).",
        'urgent'     => true,
      ],
      [
        'id'         => 1,
        'title'      => 'Java Developer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune / Remote',
        'exp'        => '2–5 years',
        'skills'     => ['Java', 'Spring Boot', 'Microservices', 'Hibernate', 'REST APIs', 'SQL', 'Docker'],
        'desc'       => 'Design, build, and maintain robust enterprise backend microservices and RESTful APIs using modern Java and Spring Boot. Optimize high-volume database queries and collaborate on cloud-native deployments.',
        'urgent'     => true,
      ],
      [
        'id'         => 2,
        'title'      => 'Python Developer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Remote',
        'exp'        => '2–5 years',
        'skills'     => ['Python', 'Django', 'FastAPI', 'PostgreSQL', 'REST APIs', 'Celery', 'Docker'],
        'desc'       => 'Develop scalable backend applications, automated data pipelines, and high-performance REST APIs. Collaborate with product teams to build clean architectures with Python, FastAPI, and PostgreSQL.',
        'urgent'     => true,
      ],
      [
        'id'         => 3,
        'title'      => 'Data Engineer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Remote',
        'exp'        => '2–5 years',
        'skills'     => ['Python', 'SQL', 'Apache Spark', 'Airflow', 'ETL Pipelines', 'Snowflake', 'AWS'],
        'desc'       => 'Design, construct, and operationalize resilient batch and real-time ETL pipelines. Manage data ingestion, transformation workflows, and cloud data warehouses ensuring high data reliability.',
        'urgent'     => true,
      ],
      [
        'id'         => 4,
        'title'      => 'React Developer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune / Remote',
        'exp'        => '2–4 years',
        'skills'     => ['React.js', 'TypeScript', 'Redux Toolkit', 'Tailwind CSS', 'Next.js', 'REST APIs'],
        'desc'       => 'Build responsive, accessible, high-performance web applications and enterprise dashboards using React.js and modern front-end state architectures.',
        'urgent'     => true,
      ],
      [
        'id'         => 5,
        'title'      => 'DevOps Engineer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Remote',
        'exp'        => '2–5 years',
        'skills'     => ['AWS', 'Docker', 'Kubernetes', 'CI/CD', 'Terraform', 'GitHub Actions', 'Linux'],
        'desc'       => 'Architect resilient CI/CD release pipelines, manage container orchestration with Kubernetes, and maintain cloud infrastructure on AWS with automated telemetry.',
        'urgent'     => true,
      ],
      [
        'id'         => 6,
        'title'      => 'AI Engineer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Remote',
        'exp'        => '2–5 years',
        'skills'     => ['PyTorch', 'LLMs', 'LangChain', 'Hugging Face', 'Computer Vision', 'FastAPI'],
        'desc'       => 'Design and implement production-grade generative AI pipelines, computer vision models, and fine-tune large language models for enterprise clients.',
        'urgent'     => true,
      ],
      [
        'id'         => 7,
        'title'      => 'QA Engineer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru',
        'exp'        => '1–4 years',
        'skills'     => ['Selenium', 'Cypress', 'Manual Testing', 'API Testing', 'Postman', 'JIRA', 'SQL'],
        'desc'       => 'Execute rigorous end-to-end regression, automated browser testing, and API verification to guarantee zero-defect software releases.',
        'urgent'     => false,
      ],
      [
        'id'         => 8,
        'title'      => 'HR Executive',
        'department' => 'Human Resources',
        'category'   => 'Corporate & HR',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru',
        'exp'        => '1–4 years',
        'skills'     => ['Talent Acquisition', 'IT Recruitment', 'Onboarding', 'Employee Engagement', 'HR Operations'],
        'desc'       => 'Manage end-to-end talent acquisition for engineering, AI, and BPO divisions. Coordinate interviews, campus drives, new hire onboarding, HR policies, and employee engagement programs.',
        'urgent'     => false,
      ],
      [
        'id'         => 9,
        'title'      => 'IT Recruiter',
        'department' => 'Human Resources',
        'category'   => 'Corporate & HR',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune',
        'exp'        => '1–4 years',
        'skills'     => ['Technical Sourcing', 'LinkedIn Recruiter', 'Candidate Screening', 'Offer Negotiation'],
        'desc'       => 'Source, engage, and recruit top technical talent across software engineering, cloud, data science, and AI disciplines for high-growth client engagements.',
        'urgent'     => false,
      ],
      [
        'id'         => 10,
        'title'      => 'Accounts Executive',
        'department' => 'Finance & Accounting',
        'category'   => 'Corporate & HR',
        'type'       => 'Full Time',
        'location'   => 'Pune HQ',
        'exp'        => '1–4 years',
        'skills'     => ['Tally Prime', 'QuickBooks', 'GST Filing', 'TDS', 'Invoicing', 'Bank Reconciliation'],
        'desc'       => 'Manage day-to-day corporate financial transactions, accounts payable, receivables, statutory tax filings, payroll disbursements, and vendor reconciliations.',
        'urgent'     => false,
      ],
      [
        'id'         => 11,
        'title'      => 'Associate Process Analyst',
        'department' => 'Business Operations',
        'category'   => 'Business Operations',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru',
        'exp'        => '1–3 years',
        'skills'     => ['Process Mapping', 'Data Analysis', 'MIS Reporting', 'Workflow Optimization', 'Advanced Excel'],
        'desc'       => 'Analyze business operations workflows, map process lifecycles, and identify operational bottlenecks. Create comprehensive MIS reporting dashboards and optimize client turnaround times.',
        'urgent'     => false,
      ],
      [
        'id'         => 12,
        'title'      => 'Operations Coordinator',
        'department' => 'Business Operations',
        'category'   => 'Business Operations',
        'type'       => 'Full Time',
        'location'   => 'Pune HQ',
        'exp'        => '1–3 years',
        'skills'     => ['SLA Tracking', 'Client Reporting', 'Shift Management', 'Workflow Coordination'],
        'desc'       => 'Monitor real-time operational delivery queues, track adherence to stringent client SLAs, and coordinate daily shift handovers across multidisciplinary BPO teams.',
        'urgent'     => false,
      ],
      [
        'id'         => 13,
        'title'      => 'Title Search Executive',
        'department' => 'Real Estate BPO',
        'category'   => 'Real Estate BPO',
        'type'       => 'Full Time',
        'location'   => 'Pune HQ',
        'exp'        => '1–4 years',
        'skills'     => ['40-Year Title Searches', 'Deed Chains', 'Mortgage Liens', 'Tax Searches', 'SoftPro', 'Qualia'],
        'desc'       => 'Conduct detailed title searches and examinations on US county property records. Verify ownership deed chains, identify open liens and taxes, and prepare commitment packages for US title settlement clients.',
        'urgent'     => true,
      ],
      [
        'id'         => 14,
        'title'      => 'Lease Analyst',
        'department' => 'Real Estate BPO',
        'category'   => 'Real Estate BPO',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru',
        'exp'        => '1–4 years',
        'skills'     => ['Commercial Lease Abstraction', 'Rent Roll Audit', 'CAM Reconciliation', 'MRI', 'Yardi'],
        'desc'       => 'Abstract complex commercial lease agreements, extract critical financial terms, dates, and CAM escalation clauses into industry ERP platforms like Yardi and MRI.',
        'urgent'     => true,
      ],
      [
        'id'         => 15,
        'title'      => 'Tax Search Analyst',
        'department' => 'Real Estate BPO',
        'category'   => 'Real Estate BPO',
        'type'       => 'Full Time',
        'location'   => 'Pune HQ',
        'exp'        => '1–3 years',
        'skills'     => ['Property Tax Research', 'Municipal Liens', 'Tax Certificates', 'County Portal Audits'],
        'desc'       => 'Audit municipal property tax records, delinquent assessment rolls, and municipal utility liens across 3,000+ US county assessor portals.',
        'urgent'     => false,
      ],
      [
        'id'         => 16,
        'title'      => 'BPO Executive',
        'department' => 'Customer Operations',
        'category'   => 'Customer & BPO',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru',
        'exp'        => '0–3 years',
        'skills'     => ['Voice & Non-Voice Support', 'Customer Engagement', 'CRM Systems', 'Email Support', 'Active Listening'],
        'desc'       => 'Provide first-line client communication and transactional support across inbound, outbound, and digital channels. Resolve customer inquiries with precision while maintaining stellar SLA metrics.',
        'urgent'     => false,
      ],
      [
        'id'         => 17,
        'title'      => 'Team Leader',
        'department' => 'Customer Operations',
        'category'   => 'Customer & BPO',
        'type'       => 'Full Time',
        'location'   => 'Pune / Bengaluru',
        'exp'        => '3–6 years',
        'skills'     => ['Team Management', 'Quality Auditing', 'SLA Adherence', 'Escalation Handling', 'Coaching'],
        'desc'       => 'Lead, mentor, and coach frontline operational teams. Drive productivity, monitor KPI scorecards, handle critical client escalations, and champion quality improvement.',
        'urgent'     => true,
      ],
      [
        'id'         => 18,
        'title'      => 'KPO Analyst',
        'department' => 'Research & Analytics',
        'category'   => 'Research & KPO',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune',
        'exp'        => '1–4 years',
        'skills'     => ['Market Research', 'Financial Analysis', 'Business Intelligence', 'Data Synthesis', 'Advanced Excel'],
        'desc'       => 'Deliver high-value secondary research, industry benchmarking, and financial analysis for global clients. Synthesize complex data sets into actionable presentation decks and strategic intelligence reports.',
        'urgent'     => false,
      ],
      [
        'id'         => 19,
        'title'      => 'Data Analyst',
        'department' => 'Research & Analytics',
        'category'   => 'Research & KPO',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune',
        'exp'        => '1–4 years',
        'skills'     => ['SQL', 'Power BI', 'Tableau', 'Python', 'Data Cleansing', 'Dashboard Reporting'],
        'desc'       => 'Extract, transform, and analyze enterprise data to build intuitive interactive dashboards and deliver strategic insights for executive decision-makers.',
        'urgent'     => true,
      ],
      [
        'id'         => 20,
        'title'      => 'Medical Coder',
        'department' => 'Healthcare BPO',
        'category'   => 'Healthcare BPO',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Remote',
        'exp'        => '1–4 years',
        'skills'     => ['CPC / COC Certified', 'ICD-10-CM', 'CPT-4', 'HCPCS', 'E&M Coding', 'HIPAA Compliance'],
        'desc'       => 'Review clinical documentation and provider charts to assign accurate diagnostic and procedural codes according to US healthcare standards. Maintain >96% accuracy and ensure strict HIPAA adherence.',
        'urgent'     => true,
      ],
      [
        'id'         => 21,
        'title'      => 'Medical Biller',
        'department' => 'Healthcare BPO',
        'category'   => 'Healthcare BPO',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Remote',
        'exp'        => '1–4 years',
        'skills'     => ['Charge Entry', 'Payment Posting', 'Claim Scrubbing', 'CMS-1500', 'UB-04', 'Kareo'],
        'desc'       => 'Handle claims scrubbing, electronic submission via clearinghouses, charge entry, payment posting, and insurance verification for US hospital networks.',
        'urgent'     => true,
      ],
      [
        'id'         => 22,
        'title'      => 'AR Caller',
        'department' => 'Healthcare BPO',
        'category'   => 'Healthcare BPO',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune',
        'exp'        => '1–4 years',
        'skills'     => ['Denial Management', 'Payer Follow-up', 'Claim Appeals', 'Insurance Verification', 'EOB Review'],
        'desc'       => 'Proactively follow up with commercial and government payers on aged accounts receivable, investigate claim denial reasons, and file appeals to recover revenue.',
        'urgent'     => true,
      ],
      [
        'id'         => 23,
        'title'      => 'XML Typesetter',
        'department' => 'Publishing & Prepress',
        'category'   => 'Publishing & Media',
        'type'       => 'Full Time',
        'location'   => 'Pune / Remote',
        'exp'        => '1–4 years',
        'skills'     => ['JATS XML', 'BITS XML', 'InDesign Prepress', 'MathML', 'ePUB3', 'WCAG 2.1 AA'],
        'desc'       => 'Format and convert complex STM academic manuscripts into validated JATS/BITS XML, accessible ePUB3 files, and camera-ready InDesign print layouts.',
        'urgent'     => false,
      ],
      [
        'id'         => 24,
        'title'      => 'US Mortgage Specialist',
        'department' => 'Real Estate BPO',
        'category'   => 'Real Estate BPO',
        'type'       => 'Full Time',
        'location'   => 'Pune HQ / Remote',
        'exp'        => '1–4 years',
        'skills'     => ['US Mortgage', 'Loan Processing', 'Fannie Mae 1003', 'Encompass', 'Underwriting', 'Title Review', 'Closing Disclosures', 'Escrow'],
        'desc'       => 'Execute end-to-end US residential and commercial mortgage loan processing and pre-underwriting support. Verify borrower documentation (1003, W-2s, credit reports, bank statements), audit title commitments, track escrow requirements, and prepare TRID-compliant closing disclosure packages for top US lenders.',
        'urgent'     => true,
      ],
      [
        'id'         => 25,
        'title'      => 'Software Development Intern',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Internship',
        'location'   => 'Pune / Bengaluru / Remote',
        'exp'        => 'Fresher / 0–1 year',
        'skills'     => ['Java', 'Python', 'JavaScript', 'React.js', 'Spring Boot', 'REST APIs', 'SQL', 'Git', 'Problem Solving'],
        'desc'       => 'Fast-track software engineering internship for aspiring developers and fresh graduates. Work directly alongside senior architects to build scalable enterprise web applications, develop RESTful microservices with Java/Python, and master modern Git workflows and cloud deployments.',
        'urgent'     => true,
      ],
      [
        'id'         => 26,
        'title'      => 'HR Intern',
        'department' => 'Human Resources',
        'category'   => 'Corporate & HR',
        'type'       => 'Internship',
        'location'   => 'Pune HQ',
        'exp'        => 'Fresher / 0–1 year',
        'skills'     => ['Talent Acquisition', 'IT Sourcing', 'Interview Scheduling', 'LinkedIn Recruiter', 'Candidate Screening', 'Onboarding', 'HR Operations'],
        'desc'       => 'Dynamic human resources internship at our Pune Corporate Headquarters. Gain hands-on exposure across end-to-end IT & BPO recruitment, campus hiring drives, resume screening on LinkedIn, interview pipeline coordination, and corporate employee engagement operations.',
        'urgent'     => false,
      ],
      [
        'id'         => 27,
        'title'      => 'Digital Marketing Intern',
        'department' => 'Marketing & Growth',
        'category'   => 'Corporate & HR',
        'type'       => 'Internship',
        'location'   => 'Pune HQ / Remote',
        'exp'        => 'Fresher / 0–1 year',
        'skills'     => ['SEO', 'AEO', 'Content Marketing', 'Google Analytics', 'Social Media Marketing', 'Keyword Research', 'Copywriting', 'Lead Generation'],
        'desc'       => 'Hands-on digital marketing and search engine optimization internship. Master cutting-edge B2B digital growth strategies including Generative Engine Optimization (GEO), technical SEO audits, high-intent keyword research, LinkedIn B2B campaigns, and organic web traffic analytics.',
        'urgent'     => false,
      ],
      [
        'id'         => 28,
        'title'      => 'SAP Basis Consultant',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Bengaluru / Pune / Remote',
        'exp'        => '2–6 years',
        'skills'     => ['SAP Basis', 'SAP S/4HANA', 'SAP NetWeaver', 'SAP HANA DB Administration', 'System Copies', 'OS/DB Migrations', 'TMS', 'Performance Tuning'],
        'desc'       => 'Lead enterprise SAP Basis administration, system monitoring, and S/4HANA infrastructure maintenance. Execute SAP kernel upgrades, database administration on SAP HANA, Transport Management System (TMS) imports, client copies, disaster recovery drills, and security authorizations for global enterprise environments.',
        'urgent'     => true,
      ],
      [
        'id'         => 29,
        'title'      => 'QA Automation Engineer',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Pune / Hyderabad / Mumbai / Remote',
        'exp'        => '2–5 years',
        'skills'     => ['Selenium WebDriver', 'Cypress', 'Playwright', 'Java', 'Python', 'API Testing', 'RestAssured', 'Postman', 'TestNG', 'CI/CD', 'Jenkins', 'Docker', 'Git', 'Jira'],
        'desc'       => 'Architect and execute scalable test automation frameworks for enterprise SaaS and cloud platforms across our Pune, Hyderabad, and Mumbai engineering centers. Develop automated UI test suites using Selenium WebDriver, Playwright, and Cypress, design RESTful API automation frameworks using RestAssured, integrate automated tests into CI/CD release pipelines (GitHub Actions/Jenkins), and execute performance & security regression validation to ensure flawless zero-defect releases.',
        'urgent'     => true,
      ],
      [
        'id'         => 30,
        'title'      => 'QA Manual & Functional Test Specialist',
        'department' => 'IT & Software',
        'category'   => 'IT & Software',
        'type'       => 'Full Time',
        'location'   => 'Pune / Hyderabad / Mumbai',
        'exp'        => '1–4 years',
        'skills'     => ['Manual Testing', 'Test Case Design', 'Functional Testing', 'Regression Testing', 'Smoke Testing', 'API Testing', 'Postman', 'SQL Queries', 'JIRA', 'Bugzilla', 'STLC', 'Agile/Scrum', 'Mobile Testing'],
        'desc'       => 'Execute comprehensive end-to-end manual and functional testing across web and mobile business applications across our Pune, Hyderabad, and Mumbai delivery locations. Author exhaustive test scenarios and test cases, execute test cycles, perform SQL backend data validation, verify REST API responses using Postman, log and track defect lifecycles in Jira, and collaborate closely with cross-functional software engineering teams.',
        'urgent'     => true,
      ],
    ];
}

// Build unique categories for filter tabs
$ordered_categories = ['All', 'IT & Software', 'Real Estate BPO', 'Healthcare BPO', 'Customer & BPO', 'Research & KPO', 'Business Operations', 'Corporate & HR', 'Publishing & Media'];
$available_categories = array_unique(array_column($jobs, 'category'));
$categories = [];
foreach ($ordered_categories as $c) {
    if ($c === 'All' || in_array($c, $available_categories, true)) {
        $categories[] = $c;
    }
}
foreach ($available_categories as $c) {
    if (!in_array($c, $categories, true)) {
        $categories[] = $c;
    }
}

// Check if a specific job was requested for deep-linking/sharing
$shared_job_id = isset($_GET['job']) ? (int)$_GET['job'] : 0;
$shared_job = null;
if ($shared_job_id > 0) {
    foreach ($jobs as $jb) {
        if ((int)$jb['id'] === $shared_job_id) {
            $shared_job = $jb;
            break;
        }
    }
}

if ($shared_job) {
    $page_title    = $shared_job['title'] . ' (' . $shared_job['location'] . ') | Vortexsoft Innovations Careers';
    $page_desc     = 'Apply for ' . $shared_job['title'] . ' at Vortexsoft Innovations Private Limited. Location: ' . $shared_job['location'] . '. Experience: ' . ($shared_job['exp'] ?: 'Freshers / Experienced') . '. Key Skills: ' . implode(', ', array_slice($shared_job['skills'], 0, 5)) . '. ISO 27001 Certified Global IT & BPO Leader.';
    $canonical_url = SITE_URL . '/careers.php?job=' . $shared_job['id'];
    $og_image      = SITE_URL . '/assets/images/vortexsoft-careers-share.png';
} else {
    $page_title    = 'Careers & Job Openings | Vortexsoft Innovations Private Limited';
    $page_desc     = 'Explore 30+ active career opportunities and paid internships at Vortexsoft Innovations: QA Automation & Manual Testing, Java, Python, React, Data Engineering, SAP Basis, US Mortgage, Healthcare Medical Coding, and HR across Pune, Bengaluru, Hyderabad, Mumbai & Remote.';
    $canonical_url = SITE_URL . '/careers.php';
    $og_image      = SITE_URL . '/assets/images/vortexsoft-careers-share.png';
}

// Build Google for Jobs JobPosting Schema.org objects
$job_postings_schema = [];
foreach ($jobs as $jb) {
    $loc_lower = strtolower($jb['location']);
    
    // Multi-location GEO Place mapping (Pune Corporate HQ, Hyderabad Hub, Mumbai Center, Bengaluru Center)
    $places = [];
    if (str_contains($loc_lower, 'pune')) {
        $places[] = [
            '@type' => 'Place',
            'name' => 'Vortexsoft Innovations - Pune Corporate HQ',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => '502, 4th Floor, Dangat Patil Empire, Kudale Baug, Vadgaon Budruk',
                'addressLocality' => 'Pune',
                'addressRegion' => 'Maharashtra',
                'postalCode' => '411041',
                'addressCountry' => 'IN'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 18.4682,
                'longitude' => 73.8184
            ]
        ];
    }
    if (str_contains($loc_lower, 'hyderabad')) {
        $places[] = [
            '@type' => 'Place',
            'name' => 'Vortexsoft Innovations - Hyderabad Technology Hub',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'HITEC City, Madhapur',
                'addressLocality' => 'Hyderabad',
                'addressRegion' => 'Telangana',
                'postalCode' => '500081',
                'addressCountry' => 'IN'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 17.4483,
                'longitude' => 78.3915
            ]
        ];
    }
    if (str_contains($loc_lower, 'mumbai')) {
        $places[] = [
            '@type' => 'Place',
            'name' => 'Vortexsoft Innovations - Mumbai Technology Center',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Bandra Kurla Complex (BKC)',
                'addressLocality' => 'Mumbai',
                'addressRegion' => 'Maharashtra',
                'postalCode' => '400051',
                'addressCountry' => 'IN'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 19.0657,
                'longitude' => 72.8687
            ]
        ];
    }
    if (str_contains($loc_lower, 'chennai')) {
        $places[] = [
            '@type' => 'Place',
            'name' => 'Vortexsoft Innovations - Chennai Delivery Hub',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Tidel Park / OMR IT Corridor',
                'addressLocality' => 'Chennai',
                'addressRegion' => 'Tamil Nadu',
                'postalCode' => '600113',
                'addressCountry' => 'IN'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 12.9896,
                'longitude' => 80.2485
            ]
        ];
    }
    if (str_contains($loc_lower, 'bengaluru') || empty($places)) {
        $places[] = [
            '@type' => 'Place',
            'name' => 'Vortexsoft Innovations - Bengaluru Tech Delivery Center',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'No.125, Ranganath Complex, Madiwala, HSR Layout 5th Sector',
                'addressLocality' => 'Bengaluru',
                'addressRegion' => 'Karnataka',
                'postalCode' => '560068',
                'addressCountry' => 'IN'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => 12.9165,
                'longitude' => 77.6322
            ]
        ];
    }
    
    $job_url = 'https://www.vortexsoftinnovations.com/careers.php?job=' . $jb['id'];

    // Experience requirements parsed to months
    $exp_months = 24;
    $emp_type = 'FULL_TIME';
    if (stripos($jb['type'], 'intern') !== false) {
        $emp_type = 'INTERN';
        $exp_months = 0;
    } elseif (stripos($jb['type'], 'part') !== false) {
        $emp_type = 'PART_TIME';
    } elseif (stripos($jb['type'], 'contract') !== false) {
        $emp_type = 'CONTRACTOR';
    } elseif (preg_match('/(\d+)\s*[–-]\s*(\d+)/u', $jb['exp'], $exp_match)) {
        $exp_months = (int)$exp_match[1] * 12;
    } elseif (preg_match('/(\d+)/', $jb['exp'], $exp_match)) {
        $exp_months = (int)$exp_match[1] * 12;
    }
    
    // Structured HTML description for Google for Jobs Rich Snippet compliance
    $skills_bullets = '';
    foreach (array_slice($jb['skills'], 0, 8) as $sk) {
        $skills_bullets .= '<li>' . htmlspecialchars($sk) . '</li>';
    }
    
    $clean_desc = '<p><strong>' . htmlspecialchars($jb['title']) . '</strong> at <strong>Vortexsoft Innovations Private Limited</strong>.</p>' .
        '<p>' . htmlspecialchars($jb['desc']) . '</p>' .
        '<p><strong>Department:</strong> ' . htmlspecialchars($jb['department']) . ' | <strong>Type:</strong> ' . htmlspecialchars($jb['type']) . ' | <strong>Experience:</strong> ' . htmlspecialchars($jb['exp'] ?: 'Freshers / Experienced') . ' | <strong>Location:</strong> ' . htmlspecialchars($jb['location']) . '</p>' .
        '<h3>Key Skills &amp; Qualifications:</h3>' .
        '<ul>' . $skills_bullets . '</ul>' .
        '<h3>Why Join Vortexsoft Innovations:</h3>' .
        '<ul>' .
        '<li>Enterprise-grade global engagements across US, UK, and APAC regions.</li>' .
        '<li>Competitive compensation package with health coverage and performance incentives.</li>' .
        '<li>Flexible work options (Hybrid / Remote across India with delivery centers in Pune, Hyderabad, Mumbai, and Bengaluru).</li>' .
        '<li>Fast-track leadership development in an ISO 27001 &amp; HIPAA-compliant global leader.</li>' .
        '</ul>' .
        '<p>Apply directly online via <a href="' . $job_url . '">Vortexsoft Innovations Careers</a>.</p>';

    // Dynamic competitive salary range for Google for Jobs salary filter badge
    $sal_min = 400000;
    $sal_max = 800000;
    $t_chk   = strtolower($jb['title']);
    if (str_contains($t_chk, 'intern')) {
        $sal_min = 240000; $sal_max = 360000;
    } elseif (str_contains($t_chk, 'java') || str_contains($t_chk, 'python') || str_contains($t_chk, 'data engineer') || str_contains($t_chk, 'devops') || str_contains($t_chk, 'ai engineer')) {
        $sal_min = 650000; $sal_max = 1400000;
    } elseif (str_contains($t_chk, 'react') || str_contains($t_chk, 'qa automation')) {
        $sal_min = 600000; $sal_max = 1250000;
    } elseif (str_contains($t_chk, 'sap basis')) {
        $sal_min = 850000; $sal_max = 1700000;
    } elseif (str_contains($t_chk, 'cloud') || str_contains($t_chk, 'administrator')) {
        $sal_min = 600000; $sal_max = 1150000;
    } elseif (str_contains($t_chk, 'qa') || str_contains($t_chk, 'test')) {
        $sal_min = 420000; $sal_max = 780000;
    } elseif (str_contains($t_chk, 'medical') || str_contains($t_chk, 'coder') || str_contains($t_chk, 'biller') || str_contains($t_chk, 'mortgage') || str_contains($t_chk, 'kpo') || str_contains($t_chk, 'analyst')) {
        $sal_min = 380000; $sal_max = 750000;
    } elseif (str_contains($t_chk, 'bpo') || str_contains($t_chk, 'executive') || str_contains($t_chk, 'typesetter') || str_contains($t_chk, 'process')) {
        $sal_min = 320000; $sal_max = 580000;
    }

    // Dynamic rolling datePosted to guarantee active status on Google Jobs
    $post_time = time() - (5 * 86400) + (($jb['id'] % 6) * 86400);
    $date_posted = date('Y-m-d\TH:i:s+05:30', $post_time);
    $valid_through = date('Y-m-d\TH:i:s+05:30', $post_time + (180 * 86400));

    $posting = [
        '@type' => 'JobPosting',
        '@id' => $job_url . '#jobposting',
        'title' => $jb['title'],
        'description' => $clean_desc,
        'identifier' => [
            '@type' => 'PropertyValue',
            'name' => 'Vortexsoft Innovations Private Limited',
            'value' => 'VSI-JOB-' . str_pad((string)$jb['id'], 3, '0', STR_PAD_LEFT)
        ],
        'datePosted' => $date_posted,
        'validThrough' => $valid_through,
        'employmentType' => $emp_type,
        'industry' => $jb['department'],
        'skills' => implode(', ', $jb['skills']),
        'baseSalary' => [
            '@type' => 'MonetaryAmount',
            'currency' => 'INR',
            'value' => [
                '@type' => 'QuantitativeValue',
                'minValue' => $sal_min,
                'maxValue' => $sal_max,
                'unitText' => 'YEAR'
            ]
        ],
        'hiringOrganization' => [
            '@type' => 'Organization',
            'name' => 'Vortexsoft Innovations Private Limited',
            'sameAs' => 'https://www.vortexsoftinnovations.com',
            'logo' => 'https://www.vortexsoftinnovations.com/logo-header.png'
        ],
        'jobLocation' => (count($places) === 1) ? $places[0] : $places,
        'experienceRequirements' => [
            '@type' => 'OccupationalExperienceRequirements',
            'monthsOfExperience' => $exp_months
        ],
        'educationRequirements' => [
            '@type' => 'EducationalOccupationalCredential',
            'credentialCategory' => ($emp_type === 'INTERN') ? 'enrolled in degree or bachelor degree' : 'bachelor degree'
        ],
        'directApply' => true,
        'url' => $job_url
    ];

    if (str_contains($loc_lower, 'remote')) {
        $posting['jobLocationType'] = 'TELECOMMUTE';
        $posting['applicantLocationRequirements'] = [
            '@type' => 'Country',
            'name' => 'India'
        ];
    }

    $job_postings_schema[] = $posting;
}

// Candidate & Recruitment FAQPage Schema (Optimized for AEO & Voice Search)
$careers_faq_schema = [
    '@type' => 'FAQPage',
    '@id' => 'https://www.vortexsoftinnovations.com/careers.php#faq',
    'mainEntity' => [
        [
            '@type' => 'Question',
            'name' => 'What career openings, internships, and technical positions are available at Vortexsoft Innovations?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Vortexsoft Innovations is actively hiring across corporate roles and internship tracks including: QA Automation Engineers, QA Manual & Functional Test Specialists, Java Developers, Python Developers, Data Engineers, US Mortgage Specialists, SAP Basis Consultants, Software Development Interns, HR Interns, Digital Marketing Interns, US Title Search Executives, and Healthcare Medical Coders across Pune, Hyderabad, Mumbai, Bengaluru, and Remote.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'What QA Testing (Automation & Manual) openings are available in Pune, Hyderabad, and Mumbai?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Vortexsoft Innovations has immediate openings for QA Automation Engineers (Selenium WebDriver, Playwright, Cypress, RestAssured, CI/CD) and QA Manual & Functional Test Specialists across our Pune, Hyderabad, and Mumbai engineering locations. Responsibilities encompass test case design, automated UI & API regression, database verification in SQL, and agile sprint defect management in Jira.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'What US Mortgage and Loan Processing openings are available at Vortexsoft Innovations?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Vortexsoft Innovations is actively hiring US Mortgage Specialists and Title Processing Associates at our Pune Corporate Delivery Center. Responsibilities cover Fannie Mae/Freddie Mac 1003 loan reviews, borrower documentation verification, title commitment reviews, escrow reconciliation, and TRID-compliant closing disclosure preparation for nationwide US mortgage lenders.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Does Vortexsoft Innovations hire college freshers for Software, HR, and Digital Marketing internships?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes! Vortexsoft offers structured internships with real project experience in Pune, Bengaluru, and Remote. Opportunities include: 1) Software Development Internships (Java, Python, React, Spring Boot, REST APIs); 2) Human Resources Internships (technical sourcing, campus recruitment, HR operations); 3) Digital Marketing & SEO Internships (technical SEO, AEO, GEO, content marketing, and Google Analytics).'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'What SAP Basis Consultant and Enterprise ERP openings are open at Vortexsoft?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'We are hiring experienced SAP Basis Consultants across Bengaluru and Pune. The role entails SAP S/4HANA migration, SAP NetWeaver administration, SAP HANA database tuning, system copies, kernel upgrades, and Transport Management System (TMS) imports for global enterprise clients.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'How do I apply for job openings and internships at Vortexsoft Innovations?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'You can apply directly online through our Careers portal at https://www.vortexsoftinnovations.com/careers.php by clicking "Apply Now" on any vacancy. Alternatively, email your resume to careers@vortexsoftinnovations.com, call our HR Desk at +91-8208875944 / +91-8308906690 or Office Landline 020 79689659, or message us on WhatsApp.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'What is the recruitment and interview process at Vortexsoft Innovations?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Our transparent hiring process follows 4 clear steps: 1) Application screening within 48 business hours; 2) Practical skill assessment or coding evaluation; 3) Technical discussion and managerial interview; 4) Formal offer letter rollout and smooth digital onboarding.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Does Vortexsoft Innovations offer Work-From-Home (WFH) or hybrid jobs?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Yes! Most software engineering, data engineering, digital marketing, and analytics roles support hybrid and 100% remote work arrangements across India. Core title abstracting, mortgage processing, and specialized operations operate from our high-security facilities in Pune and Bengaluru.'
            ]
        ],
        [
            '@type' => 'Question',
            'name' => 'Where are the corporate offices and tech centers of Vortexsoft Innovations located?',
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => 'Vortexsoft Innovations is headquartered in Pune (502, 4th Floor, Dangat Patil Empire, Vadgaon Budruk, Pune 411041), maintains delivery centers in Bengaluru (No.125, Ranganath Complex, Madiwala, HSR Layout, Bengaluru 560068) and Quezon City, Metro Manila, Philippines (Neopolitan Business Park, Lot 11 Block 2, Novaliches), and holds a corporate entity in Sheridan, Wyoming, USA.'
            ]
        ]
    ]
];

// Combine Google for Jobs and FAQPage into $extra_head JSON-LD script tag
if ($shared_job) {
    $page_breadcrumbs = [
        ['name' => 'Careers & Job Openings', 'url' => SITE_URL . '/careers.php'],
        ['name' => $shared_job['title'], 'url' => $canonical_url],
    ];
    $matched_posting = null;
    foreach ($job_postings_schema as $p) {
        if ($p['url'] === $canonical_url) {
            $matched_posting = $p;
            break;
        }
    }
    $schema_graph = $matched_posting
        ? [$matched_posting, $careers_faq_schema]
        : array_merge($job_postings_schema, [$careers_faq_schema]);
} else {
    $schema_graph = array_merge($job_postings_schema, [$careers_faq_schema]);
}

$extra_head = '<script type="application/ld+json">' .
    json_encode(['@context' => 'https://schema.org', '@graph' => $schema_graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) .
    '</script>' . "\n";

$og_image = 'https://www.vortexsoftinnovations.com/assets/images/vortexsoft-careers-share.png?v=20261027';
$page_keywords = 'QA testing jobs Pune, QA automation engineer Hyderabad, manual testing jobs Mumbai, Selenium test engineer, Playwright automation, QA functional tester, Vortexsoft careers, US mortgage specialist jobs Pune, software development intern Pune, HR intern Bangalore, digital marketing intern India, SAP Basis consultant openings, Java developer jobs Bangalore, Python developer Pune, Data Engineer jobs India, US title search executive Pune, medical coding CPC jobs India, BPO executive jobs, KPO analyst, remote IT internships';

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ── Modern Careers Design System ────────────────────────────── */
:root {
  --vsi-navy-dark: #080b1c;
  --vsi-navy-primary: #1C2280;
  --vsi-navy-light: #2a33ad;
  --vsi-red: #CC2228;
  --vsi-emerald: #059669;
  --vsi-amber: #d97706;
  --vsi-purple: #7c3aed;
  --vsi-slate-900: #0f172a;
  --vsi-slate-700: #334155;
  --vsi-slate-500: #64748b;
  --vsi-slate-200: #e2e8f0;
  --vsi-slate-100: #f1f5f9;
  --vsi-slate-50: #f8fafc;
}

/* Hero Section */
.careers-hero {
  background: linear-gradient(135deg, #070919 0%, #111738 50%, #1b2152 100%);
  padding: 85px 0 75px;
  position: relative;
  overflow: hidden;
  color: #fff;
}
.careers-hero::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image: 
    radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.15) 0%, transparent 45%),
    radial-gradient(circle at 80% 70%, rgba(204, 34, 40, 0.12) 0%, transparent 40%),
    linear-gradient(rgba(255,255,255,.02) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,.02) 1px, transparent 1px);
  background-size: 100% 100%, 100% 100%, 40px 40px, 40px 40px;
  pointer-events: none;
}
.hero-tag-badge {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.18);
  backdrop-filter: blur(8px);
  color: #e2e8f0;
  padding: 6px 16px;
  border-radius: 100px;
  font-size: 13px;
  font-weight: 600;
  margin-bottom: 20px;
}
.hero-headline {
  font-family: 'Poppins', sans-serif;
  font-weight: 800;
  font-size: clamp(2.2rem, 4.5vw, 3.4rem);
  line-height: 1.15;
  color: #ffffff;
  margin-bottom: 18px;
  letter-spacing: -0.5px;
}
.hero-headline .text-gradient {
  background: linear-gradient(135deg, #818cf8 0%, #c084fc 50%, #f472b6 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
.hero-subtext {
  font-size: 16px;
  line-height: 1.7;
  color: #cbd5e1;
  max-width: 680px;
  margin-bottom: 30px;
}

/* Hero Stats Bar */
.hero-stats-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
  gap: 16px;
  margin-top: 36px;
  max-width: 860px;
}
.hero-stat-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 12px;
  padding: 16px 20px;
  backdrop-filter: blur(10px);
}
.hero-stat-card .stat-num {
  font-family: 'Poppins', sans-serif;
  font-weight: 800;
  font-size: 24px;
  color: #ffffff;
  line-height: 1.2;
}
.hero-stat-card .stat-label {
  font-size: 12.5px;
  color: #94a3b8;
  font-weight: 500;
  margin-top: 4px;
}

/* Control Hub: Search & Filters */
.careers-control-hub {
  background: #ffffff;
  border-radius: 20px;
  padding: 24px 28px;
  margin-top: -35px;
  position: relative;
  z-index: 10;
  box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
  border: 1px solid #e2e8f0;
}
.search-input-wrap {
  position: relative;
  flex: 1 1 320px;
}
.search-input-wrap i {
  position: absolute;
  left: 18px;
  top: 50%;
  transform: translateY(-50%);
  color: #94a3b8;
  font-size: 16px;
}
.search-input-wrap input {
  width: 100%;
  padding: 13px 18px 13px 48px;
  border-radius: 12px;
  border: 1.5px solid #cbd5e1;
  font-size: 14.5px;
  background: #f8fafc;
  color: #0f172a;
  transition: all 0.2s ease;
  outline: none;
}
.search-input-wrap input:focus {
  border-color: #4f46e5;
  background: #ffffff;
  box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
}

/* Category Filter Tabs */
.filter-tabs-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 18px;
  padding-top: 16px;
  border-top: 1px solid #f1f5f9;
}
.cat-pill-btn {
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  color: #475569;
  font-family: 'Poppins', sans-serif;
  font-size: 13px;
  font-weight: 600;
  padding: 8px 18px;
  border-radius: 100px;
  cursor: pointer;
  transition: all 0.2s ease;
  outline: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.cat-pill-btn:hover {
  background: #f1f5f9;
  color: #1C2280;
  border-color: #cbd5e1;
}
.cat-pill-btn.active {
  background: #1C2280;
  color: #ffffff;
  border-color: #1C2280;
  box-shadow: 0 4px 12px rgba(28, 34, 128, 0.25);
}
.cat-count {
  font-size: 11px;
  padding: 1px 7px;
  border-radius: 100px;
  background: rgba(0, 0, 0, 0.06);
}
.cat-pill-btn.active .cat-count {
  background: rgba(255, 255, 255, 0.22);
  color: #fff;
}

/* ── Job Openings Multi-Column Layout ───────────────────────── */
.jobs-stack-section {
  padding: 50px 0 75px;
  background: #f8fafc;
}
.job-cards-container {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
@media (max-width: 1199px) {
  .job-cards-container {
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
  }
}
@media (max-width: 767px) {
  .job-cards-container {
    grid-template-columns: 1fr;
    gap: 16px;
  }
}

.job-card-wrapper {
  height: 100%;
  display: flex;
  flex-direction: column;
  transition: opacity 0.2s ease, transform 0.2s ease;
}
.job-card-wrapper.d-none {
  display: none !important;
}

.job-modern-card {
  background: #ffffff;
  border-radius: 16px;
  border: 1.5px solid #e2e8f0;
  padding: 24px;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
  box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
  display: flex;
  flex-direction: column;
  height: 100%;
}
.job-modern-card:hover {
  border-color: #c7d2fe;
  transform: translateY(-4px);
  box-shadow: 0 16px 32px rgba(28, 34, 128, 0.09);
}
.job-modern-card.card-regular {
  border-top: 4px solid #1C2280;
}
.job-modern-card.card-urgent {
  border-top: 4px solid #CC2228;
}
.job-modern-card.job-card-highlighted {
  border-color: #4f46e5 !important;
  box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.45), 0 20px 40px rgba(79, 70, 229, 0.2) !important;
  transform: translateY(-6px);
  animation: pulseHighlight 2s ease-in-out 2;
}
@keyframes pulseHighlight {
  0% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7); }
  50% { box-shadow: 0 0 0 10px rgba(79, 70, 229, 0.25); }
  100% { box-shadow: 0 0 0 0 rgba(79, 70, 229, 0); }
}

/* Card Header Badges */
.card-top-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin-bottom: 12px;
}
.job-role-title {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: 19px;
  color: #0f172a;
  margin: 0 0 10px;
  line-height: 1.3;
}
.job-role-title a {
  color: inherit;
  text-decoration: none;
  transition: color 0.15s;
}
.job-role-title a:hover {
  color: #1C2280;
}

/* Tags & Badges */
.card-badges-wrap {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 6px;
}
.job-chip {
  font-size: 11.5px;
  font-weight: 600;
  padding: 3px 8px;
  border-radius: 6px;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
.chip-fulltime {
  background: #e0e7ff;
  color: #3730a3;
  border: 1px solid #c7d2fe;
}
.chip-dept {
  background: #f1f5f9;
  color: #475569;
  border: 1px solid #e2e8f0;
}
.chip-urgent {
  background: #fee2e2;
  color: #991b1b;
  border: 1px solid #fca5a5;
  animation: pulse-urgent 2s infinite;
}
@keyframes pulse-urgent {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.75; }
}

/* Location & Experience Meta */
.card-meta-row {
  display: flex;
  flex-direction: column;
  gap: 6px;
  font-size: 13px;
  color: #64748b;
  margin-bottom: 12px;
  padding-bottom: 12px;
  border-bottom: 1px solid #f1f5f9;
}
.card-meta-row span {
  display: inline-flex;
  align-items: center;
  gap: 7px;
}
.card-meta-row i {
  font-size: 13px;
}

/* Description & Skills */
.card-desc-text {
  font-size: 13.5px;
  color: #475569;
  line-height: 1.6;
  margin-bottom: 14px;
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
.card-skills-row {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 5px;
  margin-bottom: 18px;
}
.skill-pill {
  background: #f8fafc;
  color: #334155;
  border: 1px solid #e2e8f0;
  font-size: 11.5px;
  font-weight: 500;
  padding: 3px 8px;
  border-radius: 6px;
}

/* Bottom Action Row (Pinned to bottom of card) */
.card-actions-row {
  margin-top: auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding-top: 14px;
  border-top: 1px solid #f1f5f9;
}
.btn-vsi-apply {
  background: linear-gradient(135deg, #1C2280 0%, #2932aa 100%);
  color: #ffffff;
  border: none;
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  font-size: 13px;
  padding: 8px 18px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
}
.btn-vsi-apply:hover {
  background: linear-gradient(135deg, #13175c 0%, #1C2280 100%);
  color: #ffffff;
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(28, 34, 128, 0.25);
}
.btn-vsi-share {
  background: #ffffff;
  color: #475569;
  border: 1.5px solid #cbd5e1;
  font-family: 'Poppins', sans-serif;
  font-weight: 600;
  font-size: 12.5px;
  padding: 7px 14px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}
.btn-vsi-share:hover {
  border-color: #1C2280;
  color: #1C2280;
  background: #f8fafc;
}

/* Empty State */
.empty-jobs-box {
  background: #ffffff;
  border-radius: 16px;
  border: 1.5px dashed #cbd5e1;
  padding: 48px 24px;
  text-align: center;
  margin-top: 20px;
}

/* Why Join Us Grid */
.why-join-section {
  padding: 70px 0;
  background: #ffffff;
  border-top: 1px solid #e2e8f0;
}
.section-badge-center {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  color: #1e40af;
  font-size: 12.5px;
  font-weight: 700;
  padding: 4px 14px;
  border-radius: 100px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  margin-bottom: 12px;
}
.section-main-heading {
  font-family: 'Poppins', sans-serif;
  font-weight: 800;
  font-size: clamp(1.8rem, 3.5vw, 2.5rem);
  color: #0f172a;
  margin-bottom: 14px;
}
.section-sub-heading {
  font-size: 15.5px;
  color: #64748b;
  max-width: 650px;
  margin: 0 auto 40px;
  line-height: 1.6;
}
.perk-card {
  background: #f8fafc;
  border: 1.5px solid #e2e8f0;
  border-radius: 16px;
  padding: 28px 24px;
  height: 100%;
  transition: all 0.25s ease;
}
.perk-card:hover {
  background: #ffffff;
  border-color: #c7d2fe;
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(28, 34, 128, 0.06);
}
.perk-icon-wrap {
  width: 50px;
  height: 50px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 20px;
  margin-bottom: 18px;
}
.perk-title {
  font-family: 'Poppins', sans-serif;
  font-size: 17.5px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 8px;
}
.perk-desc {
  font-size: 13.5px;
  color: #64748b;
  line-height: 1.6;
  margin: 0;
}

/* Why Work With Us Section (Positioned at Bottom of Page) */
.why-work-section {
  padding: 80px 0;
  background: #ffffff;
  border-top: 1px solid #e2e8f0;
}
.ready-to-apply-box {
  background: linear-gradient(135deg, #090d24 0%, #151a44 50%, #1C2280 100%);
  border-radius: 20px;
  padding: 44px 38px;
  border: 1px solid rgba(255, 255, 255, 0.12);
  box-shadow: 0 15px 35px rgba(28, 34, 128, 0.14);
  position: relative;
  overflow: hidden;
  margin-top: 40px;
}
.ready-to-apply-box::before {
  content: '';
  position: absolute;
  top: -60px;
  right: -60px;
  width: 220px;
  height: 220px;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(99, 102, 241, 0.22) 0%, transparent 70%);
  pointer-events: none;
}
.apply-contact-card {
  background: rgba(255, 255, 255, 0.08);
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 12px;
  padding: 14px 18px;
  display: flex;
  align-items: center;
  gap: 14px;
  text-decoration: none !important;
  transition: all 0.2s ease;
  backdrop-filter: blur(8px);
}
.apply-contact-card:hover {
  background: rgba(255, 255, 255, 0.16);
  border-color: rgba(255, 255, 255, 0.35);
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
}
.apply-icon-wrap {
  width: 44px;
  height: 44px;
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 19px;
  flex-shrink: 0;
}

/* Hiring Process Timeline */
.process-section {
  padding: 70px 0;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
}
.process-step-card {
  background: #ffffff;
  border-radius: 16px;
  border: 1.5px solid #e2e8f0;
  padding: 26px 22px;
  height: 100%;
  position: relative;
}
.process-step-num {
  font-family: 'Poppins', sans-serif;
  font-weight: 800;
  font-size: 13px;
  color: #1C2280;
  background: #e0e7ff;
  width: 32px;
  height: 32px;
  border-radius: 100px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 14px;
}

/* Candidate FAQ Section */
.faq-accordion-section {
  padding: 70px 0;
  background: #ffffff;
  border-top: 1px solid #e2e8f0;
}
.accordion-custom-btn {
  font-family: 'Poppins', sans-serif;
  font-weight: 700;
  font-size: 15.5px;
  color: #0f172a !important;
  background: #f8fafc !important;
  padding: 18px 24px;
  border-radius: 12px !important;
  border: 1px solid #e2e8f0 !important;
}
.accordion-custom-btn:not(.collapsed) {
  background: #eef2ff !important;
  color: #1C2280 !important;
  border-color: #c7d2fe !important;
}
.accordion-custom-body {
  padding: 20px 24px;
  font-size: 14.5px;
  line-height: 1.75;
  color: #475569;
}

/* Bottom CTA / WhatsApp Box */
.cta-banner-box {
  background: linear-gradient(135deg, #1C2280 0%, #0d1245 100%);
  border-radius: 20px;
  padding: 40px 36px;
  color: #ffffff;
  margin-top: 40px;
}

@media (max-width: 991.98px) {
  .filter-tabs-row {
    display: flex !important;
    flex-wrap: nowrap !important;
    overflow-x: auto !important;
    -webkit-overflow-scrolling: touch !important;
    scrollbar-width: none !important;
    padding-bottom: 8px !important;
  }
  .filter-tabs-row::-webkit-scrollbar { display: none; }
  .cat-pill-btn { white-space: nowrap !important; flex-shrink: 0 !important; }
  .job-modern-card { padding: 20px 22px; }
}

@media (max-width: 767.98px) {
  .careers-hero { padding: 50px 0 42px; }
  .careers-control-hub { padding: 18px 16px; margin-top: -24px; border-radius: 16px; }
  .card-top-row { flex-direction: column; }
  .card-actions-row { justify-content: stretch; flex-direction: column-reverse; gap: 8px; }
  .btn-vsi-apply, .btn-vsi-share { width: 100%; justify-content: center; padding: 11px 16px; }
  .ready-to-apply-box { padding: 28px 20px; border-radius: 16px; }
  .apply-contact-card { width: 100%; }
}

/* General Job Application Showcase Banner */
.general-apply-banner {
  background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
  border: 1.5px solid #e0e7ff;
  border-radius: 20px;
  padding: 32px 36px;
  box-shadow: 0 10px 30px rgba(28, 34, 128, 0.05);
  transition: all 0.25s ease;
  position: relative;
  overflow: hidden;
}
.general-apply-banner::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 5px;
  height: 100%;
  background: linear-gradient(180deg, #f59e0b 0%, #1C2280 100%);
}
.general-apply-banner:hover {
  border-color: #c7d2fe;
  box-shadow: 0 14px 40px rgba(28, 34, 128, 0.09);
  transform: translateY(-2px);
}

/* Inline General Application Form Section */
.general-application-form-section {
  padding: 60px 0 80px;
  background: #f8fafc;
  border-top: 1px solid #e2e8f0;
}
.general-form-card {
  background: #ffffff;
  border: 1.5px solid #e2e8f0;
  border-radius: 20px;
  box-shadow: 0 15px 40px rgba(28, 34, 128, 0.08);
  overflow: hidden;
}
@media (max-width: 991.98px) {
  .general-form-card .row > div:first-child {
    border-radius: 20px 20px 0 0 !important;
  }
}

@media (max-width: 575.98px) {
  .careers-hero { padding: 42px 0 36px !important; }
  .hero-headline { font-size: 1.8rem !important; line-height: 1.22 !important; }
  .hero-subtext { font-size: 13.5px !important; line-height: 1.6 !important; }
  .hero-tag-badge { font-size: 11px !important; padding: 5px 11px !important; }
  .search-input-wrap { width: 100% !important; flex: 1 1 100% !important; }
  .search-input-wrap input { font-size: 16px !important; padding: 11px 14px 11px 40px !important; }
  #locationSelect { width: 100% !important; min-width: 100% !important; font-size: 16px !important; height: 44px !important; }
  .job-modern-card { padding: 16px 14px !important; border-radius: 14px !important; }
  .job-role-title { font-size: 16px !important; }
  .card-meta-row { gap: 10px !important; font-size: 12.5px !important; }
  .card-desc-text { font-size: 13px !important; line-height: 1.6 !important; }
  .accordion-custom-btn { font-size: 14px !important; padding: 13px 15px !important; }
  .accordion-custom-body { font-size: 13px !important; padding: 13px 15px 16px !important; }
}

@media (min-width: 768px) and (max-width: 1024px) {
  .careers-hero { padding: 65px 0 55px; }
  .careers-control-hub { padding: 22px 24px; }
  .job-modern-card { padding: 22px 24px; }
  .perk-card { padding: 24px 20px; }
  .process-step-card { padding: 22px 18px; }
}
</style>

<!-- ── HERO SECTION ────────────────────────────────────────────── -->
<section class="careers-hero">
  <div class="container position-relative">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <div class="hero-tag-badge">
          <i class="fas fa-briefcase text-warning"></i>
          <span>We're Hiring: Professional Careers &amp; Global Opportunities</span>
        </div>
        <h1 class="hero-headline">
          Build Your Career at <span class="text-gradient">Vortexsoft Innovations</span>
        </h1>
        <p class="hero-subtext">
          Join 200+ technology leaders and domain specialists across our Pune HQ, Bengaluru tech hub, and remote teams. Discover high-impact roles in Software Engineering, Title Search, Healthcare BPO, Customer Operations, and Analytics.
        </p>
        <div class="d-flex align-items-center flex-wrap gap-3">
          <a href="#openings" class="btn btn-primary" style="background:#4f46e5;border-color:#4f46e5;font-weight:600;padding:12px 26px;border-radius:10px;">
            <i class="fas fa-arrow-down me-2"></i> View Openings (<?= count($jobs) ?>)
          </a>
          <button type="button" data-bs-toggle="modal" data-bs-target="#applyModal" onclick="openApplyModal('General Application', 'General Talent Pool', '0')" class="btn btn-warning" style="font-weight:700;padding:12px 24px;border-radius:10px;background:#f59e0b;border-color:#f59e0b;color:#0f172a;">
            <i class="fas fa-file-upload me-2"></i> General Application
          </button>
          <a href="https://wa.me/918308906690?text=Hi%20Vortexsoft%20HR,%20I%20am%20applying%20for%20an%20open%20position" target="_blank" class="btn btn-outline-light" style="font-weight:600;padding:12px 24px;border-radius:10px;border-color:rgba(255,255,255,.3);">
            <i class="fab fa-whatsapp me-2 text-success"></i> WhatsApp HR Desk
          </a>
          <a href="tel:<?= str_replace(['-',' '], '', PHONE_HR) ?>" class="btn btn-outline-light" style="font-weight:600;padding:12px 24px;border-radius:10px;border-color:rgba(255,255,255,.3);">
            <i class="fas fa-phone-alt me-2 text-info"></i> Call HR: <?= PHONE_HR ?>
          </a>
        </div>
      </div>
      <div class="col-lg-4 d-none d-lg-block">
        <div style="background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:28px;backdrop-filter:blur(12px);">
          <div class="d-flex align-items-center gap-3 mb-3">
            <div style="width:44px;height:44px;background:#4f46e5;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:20px;">
              <i class="fas fa-award"></i>
            </div>
            <div>
              <div style="font-size:12px;color:#94a3b8;font-weight:600;text-transform:uppercase;">Certified Standards</div>
              <div style="font-weight:700;color:#fff;">ISO 27001 &amp; HIPAA</div>
            </div>
          </div>
          <p style="font-size:13.5px;color:#cbd5e1;line-height:1.6;margin-bottom:16px;">
            Work in an elite information security and data-privacy compliant environment with global exposure to US, UK, and European clients.
          </p>
          <div style="font-size:12.5px;color:#94a3b8;">
            <i class="fas fa-check-circle text-success me-1"></i> 48-Hour HR Application Review SLA
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Ribbon -->
    <div class="hero-stats-row">
      <div class="hero-stat-card">
        <div class="stat-num"><?= count($jobs) ?></div>
        <div class="stat-label">Active Career Vacancies</div>
      </div>
      <div class="hero-stat-card">
        <div class="stat-num text-warning">150+</div>
        <div class="stat-label">Global Enterprise Clients</div>
      </div>
      <div class="hero-stat-card">
        <div class="stat-num">Pune, HYD, MUM, BLR</div>
        <div class="stat-label">Multi-City Delivery Hubs + Remote</div>
      </div>
      <div class="hero-stat-card">
        <div class="stat-num text-success">48 Hrs</div>
        <div class="stat-label">Initial Screening Response</div>
      </div>
    </div>
  </div>
</section>

<!-- ── SEARCH & FILTER CONTROL HUB ────────────────────────────── -->
<div class="container" id="openings">
  <div class="careers-control-hub">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
      <!-- Search Input -->
      <div class="search-input-wrap">
        <i class="fas fa-search"></i>
        <input type="text" id="jobSearchInput" placeholder="Search by role, keyword, or skill (e.g., QA, Selenium, Java, Python, Title Search)..." autocomplete="off">
      </div>
      <!-- Quick Location Selector -->
      <div class="d-flex align-items-center gap-2">
        <span class="d-none d-md-inline" style="font-size:13px;font-weight:600;color:#64748b;">Location:</span>
        <select id="locationSelect" class="form-select form-select-sm" style="border-radius:10px;font-size:13.5px;font-weight:600;color:#334155;border-color:#cbd5e1;min-width:170px;">
          <option value="all">All Locations</option>
          <option value="pune">Pune HQ</option>
          <option value="hyderabad">Hyderabad Hub</option>
          <option value="mumbai">Mumbai Hub</option>
          <option value="bengaluru">Bengaluru Hub</option>
          <option value="chennai">Chennai</option>
          <option value="remote">Remote / WFH</option>
        </select>
      </div>
    </div>

    <!-- Category Tabs -->
    <div class="filter-tabs-row" id="categoryFilterRow">
      <?php foreach ($categories as $cat): ?>
      <?php 
        $cat_count = 0;
        foreach ($jobs as $j) {
            if ($cat === 'All' || $j['category'] === $cat) $cat_count++;
        }
      ?>
      <button 
        type="button" 
        class="cat-pill-btn <?= $cat === 'All' ? 'active' : '' ?>" 
        data-category="<?= htmlspecialchars($cat) ?>"
        onclick="filterByCategory('<?= htmlspecialchars($cat, ENT_QUOTES) ?>', this)"
      >
        <span><?= htmlspecialchars($cat) ?></span>
        <span class="cat-count"><?= $cat_count ?></span>
      </button>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<!-- ── JOB OPENINGS MULTI-COLUMN VIEW ──────────────────────────── -->
<section class="jobs-stack-section">
  <div class="container">
    <div class="d-flex align-items-center justify-content-between mb-4">
      <div>
        <h3 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:22px;color:#0f172a;margin:0;">
          Showing <span id="visibleJobsCount"><?= count($jobs) ?></span> Available Positions
        </h3>
        <p style="font-size:13.5px;color:#64748b;margin:3px 0 0;">
          Filter by category above or search directly by technology/skillset.
        </p>
      </div>
      <div>
        <button onclick="resetFilters()" class="btn btn-sm btn-link text-decoration-none" style="font-size:13px;color:#4f46e5;font-weight:600;">
          <i class="fas fa-undo me-1"></i> Reset Filters
        </button>
      </div>
    </div>

    <div class="job-cards-container" id="jobsContainer">
      <?php foreach ($jobs as $idx => $job): ?>
      <?php 
        $loc_lower = strtolower($job['location']);
      ?>
      <div 
        class="job-card-wrapper" 
        id="job-<?= $job['id'] ?>"
        data-id="<?= $job['id'] ?>"
        data-title="<?= htmlspecialchars(strtolower($job['title'])) ?>"
        data-category="<?= htmlspecialchars($job['category']) ?>"
        data-dept="<?= htmlspecialchars(strtolower($job['department'])) ?>"
        data-type="<?= htmlspecialchars(strtolower($job['type'])) ?>"
        data-exp="<?= htmlspecialchars(strtolower($job['exp'])) ?>"
        data-location="<?= htmlspecialchars($loc_lower) ?>"
        data-skills="<?= htmlspecialchars(strtolower(implode(' ', $job['skills']))) ?>"
        data-desc="<?= htmlspecialchars(strtolower($job['desc'])) ?>"
      >
        <div class="job-modern-card <?= $job['urgent'] ? 'card-urgent' : 'card-regular' ?>">
          <!-- Top Row Badges -->
          <div class="card-top-row">
            <span class="job-chip chip-dept"><i class="fas fa-layer-group"></i> <?= htmlspecialchars($job['category']) ?></span>
            <div class="d-flex align-items-center gap-1">
              <?php if ($job['urgent']): ?>
              <span class="job-chip chip-urgent"><i class="fas fa-fire"></i> Urgent</span>
              <?php endif; ?>
              <span class="job-chip chip-fulltime"><i class="fas fa-briefcase"></i> <?= htmlspecialchars($job['type']) ?></span>
            </div>
          </div>

          <!-- Job Title (Crisp, Small) -->
          <h4 class="job-role-title">
            <a href="careers.php?job=<?= $job['id'] ?>">
              <?= htmlspecialchars($job['title']) ?>
            </a>
          </h4>

          <!-- Meta Row (Location, Experience) -->
          <div class="card-meta-row">
            <span>
              <i class="fas fa-map-marker-alt text-danger"></i>
              <strong><?= htmlspecialchars($job['location']) ?></strong>
            </span>
            <span>
              <i class="fas fa-user-clock text-primary"></i>
              <?= htmlspecialchars($job['exp']) ?>
            </span>
          </div>

          <!-- Description -->
          <p class="card-desc-text">
            <?= nl2br(htmlspecialchars($job['desc'])) ?>
          </p>

          <!-- Skills Row -->
          <div class="card-skills-row">
            <?php foreach ($job['skills'] as $sk): ?>
            <span class="skill-pill"><?= htmlspecialchars($sk) ?></span>
            <?php endforeach; ?>
          </div>

          <!-- Actions Row (Pinned to bottom) -->
          <div class="card-actions-row">
            <button 
              type="button" 
              class="btn-vsi-share" 
              data-bs-toggle="modal" 
              data-bs-target="#jobShareModal"
              onclick="openJobShare(<?= htmlspecialchars(json_encode([
                'id'         => (string)$job['id'],
                'title'      => $job['title'],
                'department' => $job['department'],
                'location'   => $job['location'],
                'exp'        => $job['exp'],
                'type'       => $job['type']
              ]), ENT_QUOTES, 'UTF-8') ?>)" 
              title="Share this job opening"
            >
              <i class="fas fa-share-nodes"></i> Share
            </button>
            <button 
              type="button" 
              class="btn-vsi-apply" 
              data-bs-toggle="modal" 
              data-bs-target="#applyModal"
              onclick="openApplyModal('<?= htmlspecialchars($job['title'], ENT_QUOTES) ?>','<?= htmlspecialchars($job['department'], ENT_QUOTES) ?>','<?= $job['id'] ?>')"
            >
              <i class="fas fa-paper-plane"></i> Apply Now
            </button>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- General Job Application Submission Banner -->
    <div class="general-apply-banner mt-5">
      <div class="row align-items-center">
        <div class="col-lg-8">
          <span class="badge mb-2 px-3 py-2" style="background:#fef3c7;color:#92400e;font-weight:700;border-radius:8px;font-size:12px;">
            <i class="fas fa-bolt text-warning me-1"></i> GENERAL TALENT POOL
          </span>
          <h3 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:22px;color:#0f172a;margin-bottom:8px;">
            Don't See Your Specific Role Listed? Submit a General Application
          </h3>
          <p style="color:#64748b;font-size:14px;line-height:1.6;margin-bottom:0;max-width:720px;">
            We are continuously expanding our teams. Submit your resume to our general talent pool. Our talent acquisition recruiters review submissions weekly and proactively reach out for new opportunities across Software Engineering, US Title Search, Healthcare RCM, Customer BPO, Analytics, and Corporate Operations.
          </p>
        </div>
        <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
          <button type="button" data-bs-toggle="modal" data-bs-target="#applyModal" onclick="openApplyModal('General Application', 'General Talent Pool', '0')" class="btn btn-primary btn-lg shadow-sm" style="background:#1C2280;border-color:#1C2280;font-family:'Poppins',sans-serif;font-weight:700;font-size:14px;padding:14px 28px;border-radius:12px;">
            <i class="fas fa-paper-plane me-2"></i> Submit General Application
          </button>
        </div>
      </div>
    </div>

    <!-- Empty State Box -->
    <div class="empty-jobs-box d-none" id="emptyJobsBox">
      <div style="font-size:36px;margin-bottom:12px;">🔍</div>
      <h5 style="font-family:'Poppins',sans-serif;font-weight:700;color:#0f172a;margin-bottom:8px;">No Openings Match Your Filter</h5>
      <p style="color:#64748b;font-size:14px;max-width:520px;margin:0 auto 20px;">
        Try clearing your search terms or selecting another category. You can also submit a general application, and our recruiters will review your profile for upcoming batches.
      </p>
      <div class="d-flex align-items-center justify-content-center gap-2 flex-wrap">
        <button onclick="resetFilters()" class="btn btn-outline-primary" style="font-weight:600;padding:8px 22px;border-radius:8px;">
          <i class="fas fa-undo me-1"></i> Show All Positions
        </button>
        <button type="button" data-bs-toggle="modal" data-bs-target="#applyModal" onclick="openApplyModal('General Application', 'General Talent Pool', '0')" class="btn btn-warning" style="font-weight:700;padding:8px 22px;border-radius:8px;background:#f59e0b;border-color:#f59e0b;color:#0f172a;">
          <i class="fas fa-file-upload me-1"></i> Submit General Application
        </button>
      </div>
    </div>
  </div>
</section>

<!-- ── DEDICATED INLINE GENERAL APPLICATION FORM SECTION ────────────── -->
<section class="general-application-form-section" id="general-application">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-badge-center"><i class="fas fa-sparkles text-warning me-1"></i> Open Invitation</span>
      <h2 class="section-main-heading">General Job Application Form</h2>
      <p class="section-sub-heading">
        Submit your credentials directly into our corporate talent acquisition stream. Our recruitment team matches candidate profiles with ongoing and upcoming hiring requisitions across India and global delivery pods.
      </p>
    </div>

    <div class="general-form-card">
      <div class="row g-0 align-items-stretch">
        <!-- Left Column: Context, SLA & Direct Connect -->
        <div class="col-lg-4 d-flex flex-column justify-content-between p-4 p-md-5 text-white" style="background:linear-gradient(145deg, #0f172a 0%, #1C2280 100%);">
          <div>
            <span class="badge mb-3 px-3 py-2" style="background:rgba(245,158,11,0.2);color:#fbbf24;font-weight:700;font-size:11.5px;letter-spacing:1px;border:1px solid rgba(245,158,11,0.35);">
              TALENT NETWORK
            </span>
            <h3 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:24px;line-height:1.25;color:#ffffff;margin-bottom:14px;">
              Join Vortexsoft Innovations
            </h3>
            <p style="font-size:13.5px;color:#cbd5e1;line-height:1.65;margin-bottom:28px;">
              Whether your passion lies in high-scale Software Engineering, US Title Abstracting, Healthcare RCM, Customer BPO, or Analytics, we welcome applications from driven professionals.
            </p>

            <div class="d-flex flex-column gap-3 mb-4">
              <div class="d-flex align-items-start gap-3">
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;color:#4ade80;font-size:15px;flex-shrink:0;">
                  <i class="fas fa-bolt"></i>
                </div>
                <div>
                  <div style="font-weight:700;font-size:13.5px;color:#fff;">48-Hour Review SLA</div>
                  <div style="font-size:12px;color:#94a3b8;">Our recruitment team reviews and screens all submissions within 2 business days.</div>
                </div>
              </div>

              <div class="d-flex align-items-start gap-3">
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;color:#60a5fa;font-size:15px;flex-shrink:0;">
                  <i class="fas fa-map-marked-alt"></i>
                </div>
                <div>
                  <div style="font-weight:700;font-size:13.5px;color:#fff;">Flexible Delivery Models</div>
                  <div style="font-size:12px;color:#94a3b8;">Pune Headquarters, Bengaluru Technology Hub, or 100% Remote / WFH.</div>
                </div>
              </div>

              <div class="d-flex align-items-start gap-3">
                <div style="width:36px;height:36px;border-radius:8px;background:rgba(255,255,255,0.12);display:flex;align-items:center;justify-content:center;color:#f59e0b;font-size:15px;flex-shrink:0;">
                  <i class="fas fa-shield-halved"></i>
                </div>
                <div>
                  <div style="font-weight:700;font-size:13.5px;color:#fff;">ISO 27001 Data Privacy</div>
                  <div style="font-size:12px;color:#94a3b8;">Your resume and information are handled under certified international data protection.</div>
                </div>
              </div>
            </div>
          </div>

          <div class="pt-4 border-top" style="border-color:rgba(255,255,255,0.12) !important;">
            <div style="font-size:12px;color:#94a3b8;margin-bottom:8px;">Have urgent HR questions?</div>
            <div class="d-flex flex-column gap-2">
              <a href="tel:<?= str_replace(['-',' '], '', PHONE_HR) ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none" style="color:#93c5fd;font-weight:700;font-size:13.5px;">
                <i class="fas fa-user-tie"></i> HR Helpline: <?= PHONE_HR ?>
              </a>
              <a href="tel:<?= str_replace(['-',' '], '', PHONE_LANDLINE) ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none" style="color:#cbd5e1;font-weight:600;font-size:13px;">
                <i class="fas fa-phone-square-alt"></i> Office Landline: <?= PHONE_LANDLINE ?>
              </a>
              <a href="https://wa.me/918308906690?text=Hi%20Vortexsoft%20HR,%20I%20have%20submitted%20my%20general%20job%20application" target="_blank" class="d-inline-flex align-items-center gap-2 text-decoration-none" style="color:#4ade80;font-weight:700;font-size:13.5px;">
                <i class="fab fa-whatsapp"></i> WhatsApp HR Team (<?= PHONE_INDIA ?>)
              </a>
            </div>
          </div>
        </div>

        <!-- Right Column: Interactive Inline Application Form -->
        <div class="col-lg-8 p-4 p-md-5" style="background:#ffffff;">
          <div id="inline-apply-feedback" class="d-none mb-4" role="alert"></div>

          <form id="inlineGeneralApplyForm" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="job_title" value="General Application">
            <input type="text" name="website_hp" style="display:none !important;" tabindex="-1" autocomplete="off">

            <div class="row g-3">
              <!-- Full Name & Email -->
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Full Name <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;color:#64748b;"><i class="fas fa-user"></i></span>
                  <input type="text" class="form-control border-start-0" name="applicant_name" id="inline_applicant_name" placeholder="Enter your full name" style="border-radius:0 10px 10px 0;font-size:14px;" required>
                  <div class="invalid-feedback">Please enter your legal full name (at least 2 characters).</div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Email Address <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;color:#64748b;"><i class="fas fa-envelope"></i></span>
                  <input type="email" class="form-control border-start-0" name="email" id="inline_email" placeholder="you@example.com" style="border-radius:0 10px 10px 0;font-size:14px;" required>
                  <div class="invalid-feedback">Please enter a valid email address.</div>
                </div>
              </div>

              <!-- Phone & Current Location -->
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Phone / WhatsApp <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;color:#64748b;"><i class="fas fa-phone-alt"></i></span>
                  <input type="tel" class="form-control border-start-0" name="phone" id="inline_phone" placeholder="+91 XXXXX XXXXX" style="border-radius:0 10px 10px 0;font-size:14px;" required>
                  <div class="invalid-feedback">Please enter a valid phone number (at least 7 digits).</div>
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Current City &amp; State (Location) <span class="text-danger">*</span></label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;color:#64748b;"><i class="fas fa-map-marker-alt"></i></span>
                  <input type="text" class="form-control border-start-0" name="current_location" id="inline_location" placeholder="e.g. Pune, Maharashtra / Bengaluru" style="border-radius:0 10px 10px 0;font-size:14px;" required>
                  <div class="invalid-feedback">Please enter your current city / location.</div>
                </div>
              </div>

              <!-- Preferred Work Location & Age / Referral Source -->
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Preferred Work Location</label>
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;color:#64748b;"><i class="fas fa-building"></i></span>
                  <select class="form-select border-start-0" name="preferred_location" id="inline_pref_location" style="border-radius:0 10px 10px 0;font-size:14px;">
                    <option value="Pune HQ" selected>Pune HQ (On-site)</option>
                    <option value="Bengaluru">Bengaluru (On-site)</option>
                    <option value="Chennai">Chennai</option>
                    <option value="Hyderabad">Hyderabad</option>
                    <option value="Mumbai">Mumbai</option>
                    <option value="Remote">Remote / Work from Home</option>
                    <option value="Flexible / Any Location">Flexible / Open to Any Location</option>
                  </select>
                </div>
              </div>
              <div class="col-md-6">
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Age (Years) <span class="text-danger">*</span></label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0" style="border-radius:10px 0 0 10px;color:#64748b;"><i class="fas fa-birthday-cake"></i></span>
                      <input type="number" class="form-control border-start-0" name="age" id="inline_age" placeholder="e.g. 24" min="18" max="85" style="border-radius:0 10px 10px 0;font-size:14px;" required>
                      <div class="invalid-feedback">Enter age (18–85).</div>
                    </div>
                  </div>
                  <div class="col-6">
                    <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Where heard? <span class="text-danger">*</span></label>
                    <select class="form-select" name="heard_about" id="inline_heard_about" style="border-radius:10px;font-size:14px;" required>
                      <option value="" disabled selected>Select Source</option>
                      <option value="LinkedIn">LinkedIn</option>
                      <option value="Naukri.com">Naukri.com</option>
                      <option value="Indeed">Indeed</option>
                      <option value="Employee Referral">Employee Referral</option>
                      <option value="Company Website">Company Website</option>
                      <option value="Google Search">Google Search</option>
                      <option value="Social Media">Social Media (Insta/FB)</option>
                      <option value="Campus Placement">Campus Placement</option>
                      <option value="Other">Other</option>
                    </select>
                    <div class="invalid-feedback">Select referral source.</div>
                  </div>
                </div>
              </div>

              <!-- Preferred Domain -->
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">
                  <i class="fas fa-layer-group text-primary me-1"></i> Preferred Domain / Functional Area <span class="text-danger">*</span>
                </label>
                <select class="form-select" name="department" style="border-radius:10px;font-size:14px;background:#ffffff;border-color:#cbd5e1;" required>
                  <option value="IT & Software Engineering">IT &amp; Software Engineering (Java, Python, React, Cloud, DevOps, AI)</option>
                  <option value="Real Estate BPO & Title Search">Real Estate BPO &amp; Title Search (Title Examiner, Lease Analyst, Taxes)</option>
                  <option value="Healthcare BPO & Medical Coding">Healthcare BPO &amp; Medical Coding (ICD-10, Medical Billing, AR Caller)</option>
                  <option value="Customer Operations & BPO">Customer Operations &amp; BPO (Voice, Non-Voice, Team Leader, Support)</option>
                  <option value="Research & KPO Analytics">Research &amp; KPO Analytics (Data Analyst, Market Research)</option>
                  <option value="Corporate, Finance & HR">Corporate, Finance, Accounts &amp; Human Resources</option>
                  <option value="Publishing & Prepress">Publishing Prepress &amp; XML Typesetting</option>
                  <option value="Any Department / Open to Opportunities" selected>Any Department / Open to Best Match</option>
                </select>
              </div>

              <!-- Current Company & Expected CTC -->
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Current Employer / Company</label>
                <input type="text" class="form-control" name="current_company" placeholder="e.g. Current Employer or Fresher" style="border-radius:10px;font-size:14px;">
              </div>

              <!-- Experience & Notice Period -->
              <div class="col-md-3 col-sm-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Experience</label>
                <select class="form-select" name="experience_years" style="border-radius:10px;font-size:14px;">
                  <option value="0">Fresher (0–1 yrs)</option>
                  <option value="1">1–2 Years</option>
                  <option value="3" selected>2–4 Years</option>
                  <option value="5">5+ Years</option>
                </select>
              </div>
              <div class="col-md-3 col-sm-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Notice Period</label>
                <select class="form-select" name="notice_period" style="border-radius:10px;font-size:14px;">
                  <option value="Immediate" selected>Immediate / 7 Days</option>
                  <option value="15 Days">15 Days</option>
                  <option value="30 Days">30 Days</option>
                  <option value="60+ Days">60+ Days</option>
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Expected CTC</label>
                <input type="text" class="form-control" name="expected_ctc" placeholder="e.g. ₹6 LPA / Negotiable" style="border-radius:10px;font-size:14px;">
              </div>

              <!-- LinkedIn Profile URL -->
              <div class="col-md-6">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">LinkedIn Profile / Portfolio Link</label>
                <input type="url" class="form-control" name="linkedin_url" placeholder="https://linkedin.com/in/username" style="border-radius:10px;font-size:14px;">
              </div>

              <!-- Resume Upload (Optional) -->
              <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">
                  Upload Resume / CV (.pdf, .docx, .doc — max 5MB) <span class="text-muted fw-normal">(Recommended)</span>
                </label>
                <input type="file" class="form-control" name="resume" id="inline_resume" accept=".pdf,.doc,.docx" style="border-radius:10px;font-size:14px;padding:9px 14px;">
                <div class="invalid-feedback">File must be an authentic PDF, DOC, or DOCX document under 5MB.</div>
              </div>

              <!-- Note / Profile Links -->
              <div class="col-12">
                <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Candidate Summary / Note / Key Skills</label>
                <textarea class="form-control" name="cover_letter" rows="3" placeholder="Tell us about your background, key technical skills, notable achievements, or projects..." style="border-radius:10px;font-size:14px;"></textarea>
              </div>

              <!-- Consent Checkbox -->
              <div class="col-12 mt-2">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="consent" id="inlineConsent" value="1" required>
                  <label class="form-check-label" for="inlineConsent" style="font-size:12.5px;color:#334155;line-height:1.5;">
                    I confirm that the information provided is accurate and consent to Vortexsoft Innovations processing my details and resume for recruitment in accordance with the <a href="privacy-policy.php" target="_blank" style="color:#1C2280;text-decoration:underline;">Privacy Policy</a>. <span class="text-danger">*</span>
                  </label>
                  <div class="invalid-feedback">You must consent to data processing for recruitment purposes.</div>
                </div>
              </div>

              <!-- Submit Button & Security Note -->
              <div class="col-12 mt-4 pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div style="font-size:12.5px;color:#64748b;">
                  <i class="fas fa-lock text-primary me-1"></i> Certified ISO 27001 &amp; GDPR Data Protection.
                </div>
                <button type="submit" id="inlineApplySubmitBtn" class="btn btn-primary btn-lg shadow-sm" style="background:#1C2280;border-color:#1C2280;font-family:'Poppins',sans-serif;font-weight:700;font-size:14.5px;padding:12px 34px;border-radius:12px;">
                  <i class="fas fa-paper-plane me-2"></i> Submit General Application
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── TRANSPARENT 4-STAGE HIRING ROADMAP ───────────────────────── -->
<section class="process-section">
  <div class="container text-center">
    <div class="section-badge-center">Hiring Journey</div>
    <h2 class="section-main-heading">Our Transparent 4-Step Hiring Process</h2>
    <p class="section-sub-heading">
      From initial application to your first day on the squad, we maintain rapid turnaround SLAs and clear feedback at every step.
    </p>

    <div class="row g-4 text-start">
      <div class="col-md-6 col-lg-3">
        <div class="process-step-card">
          <div class="process-step-num">01</div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:16px;color:#0f172a;margin-bottom:8px;">Online Application</h5>
          <p style="font-size:13px;color:#64748b;line-height:1.6;margin:0;">
            Submit your resume and contact details online. Our technical recruiters screen every submission within 48 business hours.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="process-step-card">
          <div class="process-step-num">02</div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:16px;color:#0f172a;margin-bottom:8px;">Skill Evaluation</h5>
          <p style="font-size:13px;color:#64748b;line-height:1.6;margin:0;">
            Complete a practical coding challenge, test project, or domain assessment tailored to your chosen specialization.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="process-step-card">
          <div class="process-step-num">03</div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:16px;color:#0f172a;margin-bottom:8px;">Technical Discussion</h5>
          <p style="font-size:13px;color:#64748b;line-height:1.6;margin:0;">
            Deep-dive conversation with an engineering lead or domain head discussing problem-solving approaches and project experiences.
          </p>
        </div>
      </div>

      <div class="col-md-6 col-lg-3">
        <div class="process-step-card">
          <div class="process-step-num">04</div>
          <h5 style="font-family:'Poppins',sans-serif;font-weight:700;font-size:16px;color:#0f172a;margin-bottom:8px;">Offer &amp; Onboarding</h5>
          <p style="font-size:13px;color:#64748b;line-height:1.6;margin:0;">
            Formal offer letter rollout, digital documentation verification, workstation setup, and dedicated mentor pairing.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── WHY WORK WITH US (Bottom of Page Section) ───────────────── -->
<section class="why-work-section" id="why-work-with-us">
  <div class="container text-center">
    <div class="section-badge-center">Culture &amp; Growth</div>
    <h2 class="section-main-heading">Why Work With Us?</h2>
    <p class="section-sub-heading" style="max-width:760px;margin:0 auto 45px;">
      At Vortexsoft, we believe in fostering a culture of innovation, collaboration, and growth. We invest in our people with continuous training, international exposure, and career advancement opportunities.
    </p>

    <!-- 6 Benefits Grid -->
    <div class="row g-4 text-start mb-4">
      <!-- 1. Continuous Learning -->
      <div class="col-md-6 col-lg-4">
        <div class="perk-card">
          <div class="perk-icon-wrap" style="background:#eff6ff;color:#1d4ed8;">
            <i class="fas fa-book-open-reader"></i>
          </div>
          <h5 class="perk-title">Continuous Learning</h5>
          <p class="perk-desc">
            Certifications, workshops, and training programs designed to keep you at the cutting edge of modern tech.
          </p>
        </div>
      </div>

      <!-- 2. Global Exposure -->
      <div class="col-md-6 col-lg-4">
        <div class="perk-card">
          <div class="perk-icon-wrap" style="background:#f5f3ff;color:#6d28d9;">
            <i class="fas fa-globe-americas"></i>
          </div>
          <h5 class="perk-title">Global Exposure</h5>
          <p class="perk-desc">
            Work with 150+ international clients across the United States, Europe, and global delivery markets.
          </p>
        </div>
      </div>

      <!-- 3. Health Benefits -->
      <div class="col-md-6 col-lg-4">
        <div class="perk-card">
          <div class="perk-icon-wrap" style="background:#ecfdf5;color:#047857;">
            <i class="fas fa-heart-pulse"></i>
          </div>
          <h5 class="perk-title">Health Benefits</h5>
          <p class="perk-desc">
            Comprehensive health and wellness programs providing group medical coverage and family wellness support.
          </p>
        </div>
      </div>

      <!-- 4. Performance Rewards -->
      <div class="col-md-6 col-lg-4">
        <div class="perk-card">
          <div class="perk-icon-wrap" style="background:#fffbeb;color:#b45309;">
            <i class="fas fa-trophy"></i>
          </div>
          <h5 class="perk-title">Performance Rewards</h5>
          <p class="perk-desc">
            Quarterly bonuses and recognition awards celebrating standout project deliveries and innovation.
          </p>
        </div>
      </div>

      <!-- 5. Flexible Work -->
      <div class="col-md-6 col-lg-4">
        <div class="perk-card">
          <div class="perk-icon-wrap" style="background:#f0fdf4;color:#15803d;">
            <i class="fas fa-laptop-house"></i>
          </div>
          <h5 class="perk-title">Flexible Work</h5>
          <p class="perk-desc">
            Remote and hybrid work options available across software engineering, AI, and digital prepress teams.
          </p>
        </div>
      </div>

      <!-- 6. Career Growth -->
      <div class="col-md-6 col-lg-4">
        <div class="perk-card">
          <div class="perk-icon-wrap" style="background:#fdf2f8;color:#be185d;">
            <i class="fas fa-arrow-trend-up"></i>
          </div>
          <h5 class="perk-title">Career Growth</h5>
          <p class="perk-desc">
            Fast-track career advancement paths, mentorship from industry leaders, and cross-functional leadership opportunities.
          </p>
        </div>
      </div>
    </div>

    <!-- ── READY TO APPLY? (Bottom Contact Box) ───────────────────── -->
    <div class="ready-to-apply-box text-start">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <div class="d-inline-flex align-items-center gap-2 mb-2" style="font-size:12px;font-weight:700;color:#818cf8;text-transform:uppercase;letter-spacing:1px;">
            <i class="fas fa-paper-plane"></i> Direct Candidate Helpline
          </div>
          <h3 style="font-family:'Poppins',sans-serif;font-weight:800;font-size:clamp(1.6rem,3vw,2.2rem);color:#ffffff;margin-bottom:10px;">
            Ready to Apply?
          </h3>
          <p style="font-size:15px;color:#cbd5e1;line-height:1.7;margin:0;max-width:560px;">
            Browse our openings above, or send your resume directly to our HR team. We respond to all applications within 3–5 business days.
          </p>
        </div>
        <div class="col-lg-5">
          <div class="d-flex flex-column gap-3">
            <!-- HR Email Card -->
            <a href="mailto:careers@vortexsoftinnovations.com" class="apply-contact-card">
              <div class="apply-icon-wrap" style="background:rgba(99,102,241,0.22);color:#a5b4fc;">
                <i class="fas fa-envelope"></i>
              </div>
              <div class="flex-grow-1">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:#94a3b8;letter-spacing:0.5px;">HR Email</div>
                <div style="font-size:14px;font-weight:700;color:#ffffff;word-break:break-all;">careers@vortexsoftinnovations.com</div>
              </div>
              <i class="fas fa-arrow-right" style="color:#a5b4fc;font-size:13px;"></i>
            </a>

            <!-- Call HR Helpline Card -->
            <a href="tel:<?= str_replace(['-',' '], '', PHONE_HR) ?>" class="apply-contact-card">
              <div class="apply-icon-wrap" style="background:rgba(59,130,246,0.22);color:#93c5fd;">
                <i class="fas fa-user-tie"></i>
              </div>
              <div class="flex-grow-1">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:#94a3b8;letter-spacing:0.5px;">Call HR Recruitment Desk</div>
                <div style="font-size:14.5px;font-weight:700;color:#ffffff;"><?= PHONE_HR ?> <span style="font-size:12px;font-weight:500;color:#cbd5e1;">/ <?= PHONE_LANDLINE ?></span></div>
              </div>
              <i class="fas fa-arrow-right" style="color:#93c5fd;font-size:13px;"></i>
            </a>

            <!-- WhatsApp HR Card -->
            <a href="https://wa.me/918308906690?text=Hello%20Vortexsoft%20Innovations%20HR%20Team%2C%20I%20am%20a%20job%20candidate%20inquiring%20about%20career%20opportunities%20and%20openings.%20I%20would%20like%20to%20share%20my%20profile%20for%20review." target="_blank" class="apply-contact-card">
              <div class="apply-icon-wrap" style="background:rgba(37,211,102,0.22);color:#4ade80;">
                <i class="fab fa-whatsapp"></i>
              </div>
              <div class="flex-grow-1">
                <div style="font-size:11px;font-weight:600;text-transform:uppercase;color:#94a3b8;letter-spacing:0.5px;">WhatsApp HR</div>
                <div style="font-size:14.5px;font-weight:700;color:#ffffff;"><?= PHONE_INDIA ?></div>
              </div>
              <i class="fas fa-arrow-right" style="color:#4ade80;font-size:13px;"></i>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── CANDIDATE FAQ ACCORDION ──────────────────────────────────── -->
<section class="faq-accordion-section">
  <div class="container">
    <div class="text-center mb-5">
      <div class="section-badge-center">Common Queries</div>
      <h2 class="section-main-heading">Frequently Asked Questions</h2>
      <p class="section-sub-heading">
        Everything you need to know about career openings, work models, recruitment cycles, and employee benefits at Vortexsoft Innovations.
      </p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="accordion" id="careersAccordion">
          <!-- FAQ 1 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq1">
              <button class="accordion-button accordion-custom-btn" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="true">
                <i class="fas fa-briefcase me-2 text-primary"></i> What career openings and technical positions are available?
              </button>
            </h2>
            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                Vortexsoft Innovations is actively recruiting across multiple key domains including QA Automation Engineers, QA Manual Test Specialists, Java Developers, Python Developers, Data Engineers, US Mortgage Specialists, SAP Basis Consultants, Software Development Interns, HR Interns, Digital Marketing Interns, US Title Search Executives, Healthcare Medical Coders, and BPO Executives. We offer competitive salaries, multi-city delivery centers across Pune, Hyderabad, Mumbai, and Bengaluru, and hybrid/remote work flexibility.
              </div>
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq2">
              <button class="accordion-button accordion-custom-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                <i class="fas fa-file-signature me-2 text-primary"></i> How do I apply for open positions?
              </button>
            </h2>
            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                You can apply directly online through this Careers portal by clicking <strong>"Apply Now"</strong> on any vacancy. Alternatively, email your resume to <a href="mailto:<?= EMAIL_HR ?>" class="fw-bold text-primary"><?= EMAIL_HR ?></a>, call our HR Desk at <a href="tel:<?= str_replace(['-',' '], '', PHONE_HR) ?>" class="fw-bold text-primary"><?= PHONE_HR ?></a> / Office Landline <a href="tel:<?= str_replace(['-',' '], '', PHONE_LANDLINE) ?>" class="fw-bold text-primary"><?= PHONE_LANDLINE ?></a>, or message our talent acquisition team on WhatsApp at <a href="https://wa.me/918308906690" target="_blank" class="fw-bold text-success"><?= PHONE_INDIA ?></a>.
              </div>
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq3">
              <button class="accordion-button accordion-custom-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                <i class="fas fa-laptop-house me-2 text-primary"></i> Does Vortexsoft Innovations support Work-From-Home (WFH) or hybrid models?
              </button>
            </h2>
            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                Yes. Most software engineering, data engineering, QA testing, and analytics roles support hybrid or 100% remote working arrangements across India. Core title abstracting and specialized operations operate on-site from our high-security facilities in Pune and Bengaluru.
              </div>
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq4">
              <button class="accordion-button accordion-custom-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                <i class="fas fa-building me-2 text-primary"></i> What Title Search and Real Estate BPO openings are available at Pune HQ?
              </button>
            </h2>
            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                Vortexsoft operates India's premier Title Abstracting center at our Pune Corporate Headquarters (Vadgaon Budruk). We actively hire US Title Search &amp; Settlement Executives to examine county property records, deeds, open mortgages, and prepare commitment packages for 40+ US title settlement clients across all 50 US States.
              </div>
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq5">
              <button class="accordion-button accordion-custom-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5">
                <i class="fas fa-award me-2 text-primary"></i> What employee benefits and compensation structure does Vortexsoft offer?
              </button>
            </h2>
            <div id="collapse5" class="accordion-collapse collapse" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                Compensation packages are competitive and commensurate with candidate experience, technical interview evaluation, and domain expertise. Employee benefits include comprehensive group medical insurance, US shift allowances, quarterly performance bonuses, flexible work models, and sponsored professional certifications.
              </div>
            </div>
          </div>

          <!-- FAQ 6 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq6">
              <button class="accordion-button accordion-custom-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6">
                <i class="fas fa-map-pin me-2 text-primary"></i> Where are the physical offices and delivery centers located?
              </button>
            </h2>
            <div id="collapse6" class="accordion-collapse collapse" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                Vortexsoft Innovations is headquartered in <strong>Pune</strong> (502, 4th Floor, Dangat Patil Empire, Vadgaon Budruk, Pune 411041), operates engineering centers in <strong>Hyderabad</strong> (HITEC City / Madhapur) and <strong>Mumbai</strong> (Bandra Kurla Complex), maintains delivery facilities in <strong>Bengaluru</strong> (No.125, Ranganath Complex, Madiwala, HSR Layout) and <strong>Quezon City, Metro Manila, Philippines</strong> (Neopolitan Business Park, Lot 11 Block 2, Novaliches), and holds an international executive office in <strong>Sheridan, Wyoming, USA</strong>.
              </div>
            </div>
          </div>

          <!-- FAQ 7 -->
          <div class="accordion-item mb-3" style="border:none;">
            <h2 class="accordion-header" id="faq7">
              <button class="accordion-button accordion-custom-btn collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7">
                <i class="fas fa-check-double me-2 text-primary"></i> What QA Testing (Automation + Manual) openings are available across Pune, Hyderabad, and Mumbai?
              </button>
            </h2>
            <div id="collapse7" class="accordion-collapse collapse" data-bs-parent="#careersAccordion">
              <div class="accordion-body accordion-custom-body">
                We are actively hiring for <strong>QA Automation Engineers</strong> (Selenium WebDriver, Playwright, Cypress, RestAssured, CI/CD pipelines, TestNG) and <strong>QA Manual &amp; Functional Test Specialists</strong> (exhaustive test case execution, SQL verification, API testing via Postman, and Jira sprint defect management) across our <strong>Pune HQ, Hyderabad, and Mumbai</strong> delivery hubs with hybrid and remote flexibility.
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── APPLICATION MODAL ───────────────────────────────────────── -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true" data-bs-backdrop="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content" style="border-radius:18px;border:none;box-shadow:0 25px 60px rgba(0,0,0,0.25);">
      <div class="modal-header" style="background:#0f172a;color:#fff;border-bottom:1px solid rgba(255,255,255,.1);padding:20px 28px;">
        <h5 class="modal-title" id="applyModalLabel" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:18px;">
          <i class="fas fa-briefcase text-primary me-2"></i> Apply for <span id="modal-job-title" class="text-warning">Position</span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" style="background:#f8fafc;">
        <div id="apply-feedback" class="d-none mb-3" role="alert"></div>
        <form id="applyForm" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="job_title" id="form-job-title" value="General Application">
          <input type="hidden" name="department" id="form-department" value="General">
          <input type="hidden" name="job_id" id="form-job-id" value="0">
          <input type="text" name="website_hp" style="display:none !important;" tabindex="-1" autocomplete="off">

          <div class="row g-3">
            <!-- Preferred Domain Group (Visible only for General Applications) -->
            <div class="col-12 d-none" id="generalDeptSelectGroup">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">
                <i class="fas fa-layer-group text-primary me-1"></i> Preferred Domain / Functional Area <span class="text-danger">*</span>
              </label>
              <select class="form-select" id="generalDeptSelect" style="border-radius:10px;font-size:14px;background:#ffffff;border-color:#cbd5e1;">
                <option value="IT & Software Engineering">IT &amp; Software Engineering (Java, Python, React, Cloud, DevOps)</option>
                <option value="Real Estate BPO & Title Search">Real Estate BPO &amp; Title Search (40-Yr Searches, Deeds, Taxes)</option>
                <option value="Healthcare BPO & Medical Coding">Healthcare BPO &amp; Medical Coding (ICD-10, Medical Billing, AR)</option>
                <option value="Customer Operations & BPO">Customer Operations &amp; BPO (Voice, Non-Voice, CRM Support)</option>
                <option value="Research & KPO Analytics">Research &amp; KPO Analytics (Data Analytics, Market Research)</option>
                <option value="Finance, Accounts & HR">Corporate, Finance, Accounts &amp; Human Resources</option>
                <option value="Publishing & Prepress">Publishing Prepress &amp; XML Typesetting</option>
                <option value="Any Department / Open to Opportunities" selected>Any Department / Open to Best Match</option>
              </select>
              <small class="text-muted" style="font-size:12px;">Select the operational domain closest to your skillset and interest.</small>
            </div>

            <!-- Full Name -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Full Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="applicant_name" id="apply_applicant_name" placeholder="Your full legal name" style="border-radius:10px;font-size:14px;" required>
              <div class="invalid-feedback">Please enter your legal full name (at least 2 characters).</div>
            </div>

            <!-- Email Address -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Email Address <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" id="apply_email" placeholder="you@email.com" style="border-radius:10px;font-size:14px;" required>
              <div class="invalid-feedback">Please enter a valid email address.</div>
            </div>

            <!-- Phone / WhatsApp -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Phone / WhatsApp <span class="text-danger">*</span></label>
              <input type="tel" class="form-control" name="phone" id="apply_phone" placeholder="+91 XXXXX XXXXX" style="border-radius:10px;font-size:14px;" required>
              <div class="invalid-feedback">Please enter a valid phone number (at least 7 digits).</div>
            </div>

            <!-- Current Location & Preferred Work Location -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Current City &amp; State (Location) <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="current_location" id="apply_location" placeholder="e.g. Pune, Maharashtra / Bengaluru" style="border-radius:10px;font-size:14px;" required>
              <div class="invalid-feedback">Please enter your current location / city.</div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Preferred Work Location</label>
              <select class="form-select" name="preferred_location" id="apply_pref_location" style="border-radius:10px;font-size:14px;">
                <option value="Pune HQ" selected>Pune HQ (On-site)</option>
                <option value="Bengaluru">Bengaluru (On-site)</option>
                <option value="Chennai">Chennai</option>
                <option value="Hyderabad">Hyderabad</option>
                <option value="Mumbai">Mumbai</option>
                <option value="Remote">Remote / Work from Home</option>
                <option value="Flexible / Any Location">Flexible / Open to Any Location</option>
              </select>
            </div>

            <!-- Candidate Age & Referral Source -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Age (Years) <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="age" id="apply_age" placeholder="e.g. 24" min="18" max="85" style="border-radius:10px;font-size:14px;" required>
              <div class="invalid-feedback">Please enter a valid age (18 to 85).</div>
            </div>

            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Where did you hear about us? <span class="text-danger">*</span></label>
              <select class="form-select" name="heard_about" id="apply_heard_about" style="border-radius:10px;font-size:14px;" required>
                <option value="" disabled selected>Select an option</option>
                <option value="LinkedIn">LinkedIn</option>
                <option value="Naukri.com">Naukri.com</option>
                <option value="Indeed">Indeed / Job Portals</option>
                <option value="Employee Referral">Employee Referral / Colleague</option>
                <option value="Google / Web Search">Google / Web Search</option>
                <option value="Company Website">Vortexsoft Website</option>
                <option value="Social Media">Social Media (Instagram/Facebook/X)</option>
                <option value="Campus Placement">Campus Placement / University</option>
                <option value="Other">Other</option>
              </select>
              <div class="invalid-feedback">Please select where you heard about us.</div>
            </div>

            <!-- Current Company -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Current Employer / Company</label>
              <input type="text" class="form-control" name="current_company" id="apply_company" placeholder="e.g. Current Employer or Fresher" style="border-radius:10px;font-size:14px;">
            </div>

            <!-- Years of Experience -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Years of Experience</label>
              <select class="form-select" name="experience_years" id="apply_experience" style="border-radius:10px;font-size:14px;">
                <option value="0">Fresher / Entry Level (0–1 years)</option>
                <option value="1">1 Year</option>
                <option value="2">2 Years</option>
                <option value="3">3 Years</option>
                <option value="4">4 Years</option>
                <option value="5">5+ Years</option>
              </select>
            </div>

            <!-- Notice Period -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Notice Period / Availability</label>
              <select class="form-select" name="notice_period" id="apply_notice" style="border-radius:10px;font-size:14px;">
                <option value="Immediate" selected>Immediate / Within 1 Week</option>
                <option value="15 Days">15 Days</option>
                <option value="30 Days">30 Days</option>
                <option value="60+ Days">60+ Days</option>
              </select>
            </div>

            <!-- Expected CTC -->
            <div class="col-md-6">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Expected CTC</label>
              <input type="text" class="form-control" name="expected_ctc" id="apply_ctc" placeholder="e.g. ₹6 LPA / Negotiable" style="border-radius:10px;font-size:14px;">
            </div>

            <!-- LinkedIn Profile URL -->
            <div class="col-12">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">LinkedIn Profile / Portfolio Link</label>
              <input type="url" class="form-control" name="linkedin_url" id="apply_linkedin" placeholder="https://linkedin.com/in/username" style="border-radius:10px;font-size:14px;">
            </div>

            <!-- Resume Upload -->
            <div class="col-12">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">
                Upload Resume (.pdf, .docx, .doc — max 5MB) <span class="text-muted fw-normal">(Recommended)</span>
              </label>
              <input type="file" class="form-control" name="resume" id="apply_resume" accept=".pdf,.doc,.docx" style="border-radius:10px;font-size:14px;">
              <div class="invalid-feedback">File must be a valid PDF, DOC, or DOCX document under 5MB.</div>
              <small class="text-muted" style="font-size:12px;">Accepted formats: PDF, DOC, DOCX. Max file size: 5MB.</small>
            </div>

            <!-- Cover Letter / Notes -->
            <div class="col-12">
              <label class="form-label fw-semibold" style="font-size:13px;color:#334155;">Brief Note / Key Skills</label>
              <textarea class="form-control" name="cover_letter" id="apply_cover_letter" rows="3" placeholder="Tell us about your background, key projects, or relevant experience..." style="border-radius:10px;font-size:14px;"></textarea>
            </div>

            <!-- Consent Checkbox -->
            <div class="col-12 mt-2">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="consent" id="applyConsent" value="1" required>
                <label class="form-check-label" for="applyConsent" style="font-size:12.5px;color:#334155;line-height:1.5;">
                  I confirm that the information provided is accurate and consent to Vortexsoft Innovations processing my details and resume for recruitment in accordance with the <a href="privacy-policy.php" target="_blank" style="color:#1C2280;text-decoration:underline;">Privacy Policy</a>. <span class="text-danger">*</span>
                </label>
                <div class="invalid-feedback">You must consent to data processing for recruitment purposes.</div>
              </div>
            </div>
          </div>

          <div class="mt-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <span style="font-size:12px;color:#64748b;">
              <i class="fas fa-lock me-1"></i> Data handled securely under ISO 27001 standards.
            </span>
            <button type="submit" id="applySubmitBtn" class="btn btn-primary" style="background:#1C2280;border-color:#1C2280;font-weight:700;padding:10px 28px;border-radius:10px;">
              <i class="fas fa-paper-plane me-2"></i> Submit Application
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ── SHARE MODAL ─────────────────────────────────────────────── -->
<div class="modal fade" id="jobShareModal" tabindex="-1" aria-labelledby="jobShareModalLabel" aria-hidden="true" data-bs-backdrop="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="border-radius:18px;border:none;box-shadow:0 25px 60px rgba(0,0,0,0.25);">
      <div class="modal-header" style="background:#0f172a;color:#fff;border-bottom:1px solid rgba(255,255,255,.1);padding:18px 24px;">
        <h5 class="modal-title" id="jobShareModalLabel" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:17px;">
          <i class="fas fa-share-nodes text-primary me-2"></i> Share Opportunity
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-4" style="background:#ffffff;">
        <h6 id="shareModalJobTitle" style="font-family:'Poppins',sans-serif;font-weight:700;color:#0f172a;margin-bottom:6px;"></h6>
        <p id="shareModalJobMeta" style="font-size:13px;color:#64748b;margin-bottom:20px;"></p>

        <label style="font-size:12.5px;font-weight:600;color:#334155;margin-bottom:6px;display:block;">Direct Share Link</label>
        <div class="input-group mb-2">
          <input type="text" id="shareLinkInput" class="form-control" style="font-size:13px;background:#f8fafc;border-radius:8px 0 0 8px;" readonly>
          <button class="btn btn-outline-primary" type="button" id="copyShareBtn" style="font-weight:600;font-size:13px;border-radius:0 8px 8px 0;">
            <i class="fas fa-copy me-1"></i> Copy Link
          </button>
        </div>
        <div id="copyFeedback" class="d-none small mb-3"></div>

        <label style="font-size:12.5px;font-weight:600;color:#334155;margin-top:14px;margin-bottom:8px;display:block;">Share via Channels</label>
        <div class="d-flex align-items-center justify-content-center flex-wrap gap-2 mb-3">
          <a href="#" id="shareWaBtn" target="_blank" rel="noopener noreferrer" class="btn" style="background:#25D366;color:#fff;border-radius:10px;font-weight:600;font-size:12.5px;padding:8px 14px;">
            <i class="fab fa-whatsapp me-1"></i> WhatsApp
          </a>
          <a href="#" id="shareLiBtn" target="_blank" rel="noopener noreferrer" class="btn" style="background:#0A66C2;color:#fff;border-radius:10px;font-weight:600;font-size:12.5px;padding:8px 14px;">
            <i class="fab fa-linkedin me-1"></i> LinkedIn
          </a>
          <a href="#" id="shareTwBtn" target="_blank" rel="noopener noreferrer" class="btn" style="background:#000000;color:#fff;border-radius:10px;font-weight:600;font-size:12.5px;padding:8px 14px;">
            <i class="fab fa-x-twitter me-1"></i> X
          </a>
          <a href="#" id="shareFbBtn" target="_blank" rel="noopener noreferrer" class="btn" style="background:#1877F2;color:#fff;border-radius:10px;font-weight:600;font-size:12.5px;padding:8px 14px;">
            <i class="fab fa-facebook me-1"></i> Facebook
          </a>
          <a href="#" id="shareTgBtn" target="_blank" rel="noopener noreferrer" class="btn" style="background:#229ED9;color:#fff;border-radius:10px;font-weight:600;font-size:12.5px;padding:8px 14px;">
            <i class="fab fa-telegram-plane me-1"></i> Telegram
          </a>
          <a href="#" id="shareMailBtn" class="btn" style="background:#ea4335;color:#fff;border-radius:10px;font-weight:600;font-size:12.5px;padding:8px 14px;">
            <i class="fas fa-envelope me-1"></i> Email
          </a>
        </div>

        <div class="text-center mt-3 pt-2 border-top" id="nativeShareWrap">
          <button type="button" id="shareNativeBtn" class="btn btn-sm btn-outline-secondary w-100" style="border-radius:10px;font-weight:600;padding:8px 14px;">
            <i class="fas fa-share-nodes me-1"></i> Share via Device Apps
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

<!-- ── INTERACTIVE CLIENT-SIDE LOGIC ───────────────────────────── -->
<script>
(function() {
  'use strict';

  // ── Element References ─────────────────────────────────────
  const searchInput    = document.getElementById('jobSearchInput');
  const locationSelect = document.getElementById('locationSelect');
  const catButtons     = document.querySelectorAll('.cat-pill-btn');
  const jobCards       = document.querySelectorAll('.job-card-wrapper');
  const visibleCountEl = document.getElementById('visibleJobsCount');
  const emptyBox       = document.getElementById('emptyJobsBox');

  let activeCategory = 'All';
  let activeLocation = 'all';
  let searchKeyword  = '';
  let currentSharePayload = null;

  // ── Bulletproof Modal Helpers ──────────────────────────────
  function showModalSafely(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
      try {
        const modal = bootstrap.Modal.getOrCreateInstance(el);
        if (modal) {
          modal.show();
          return;
        }
      } catch (e) {}
    }
    // Fallback if bootstrap JS is delayed or unavailable
    el.classList.add('show');
    el.style.display = 'block';
    el.removeAttribute('aria-hidden');
    el.setAttribute('aria-modal', 'true');
    document.body.classList.add('modal-open');
    let backdrop = document.getElementById(elementId + '-backdrop');
    if (!backdrop) {
      backdrop = document.createElement('div');
      backdrop.id = elementId + '-backdrop';
      backdrop.className = 'modal-backdrop fade show';
      document.body.appendChild(backdrop);
    }
    const dismissModal = function() {
      hideModalSafely(elementId);
    };
    el.querySelectorAll('[data-bs-dismiss="modal"]').forEach(btn => {
      btn.onclick = dismissModal;
    });
    backdrop.onclick = dismissModal;
  }

  function hideModalSafely(elementId) {
    const el = document.getElementById(elementId);
    if (!el) return;
    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
      try {
        const modal = bootstrap.Modal.getInstance(el);
        if (modal) {
          modal.hide();
          return;
        }
      } catch (e) {}
    }
    el.classList.remove('show');
    el.style.display = 'none';
    el.setAttribute('aria-hidden', 'true');
    el.removeAttribute('aria-modal');
    document.body.classList.remove('modal-open');
    const b = document.getElementById(elementId + '-backdrop');
    if (b) b.remove();
  }

  // ── Filter & Search Logic ──────────────────────────────────
  function applyFilters() {
    let count = 0;
    const query = searchKeyword.toLowerCase();

    jobCards.forEach(card => {
      const cardTitle    = (card.getAttribute('data-title') || '').toLowerCase();
      const cardCategory = card.getAttribute('data-category') || '';
      const cardDept     = (card.getAttribute('data-dept') || '').toLowerCase();
      const cardType     = (card.getAttribute('data-type') || '').toLowerCase();
      const cardExp      = (card.getAttribute('data-exp') || '').toLowerCase();
      const cardLocation = (card.getAttribute('data-location') || '').toLowerCase();
      const cardSkills   = (card.getAttribute('data-skills') || '').toLowerCase();
      const cardDesc     = (card.getAttribute('data-desc') || '').toLowerCase();

      // 1. Category check
      const matchCat = (activeCategory === 'All') || (cardCategory.trim() === activeCategory.trim());

      // 2. Location check
      let matchLoc = true;
      if (activeLocation !== 'all') {
        matchLoc = cardLocation.includes(activeLocation.toLowerCase());
      }

      // 3. Search check (searches title, department, skills, technology, location, experience, type, description)
      let matchSearch = true;
      if (query.length > 0) {
        const searchPool = cardTitle + ' ' + cardCategory.toLowerCase() + ' ' + cardDept + ' ' + 
                           cardType + ' ' + cardExp + ' ' + cardLocation + ' ' + cardSkills + ' ' + cardDesc;
        // Support multi-term searches (e.g., "python remote")
        const terms = query.split(/\s+/).filter(t => t.length > 0);
        matchSearch = terms.every(term => searchPool.includes(term));
      }

      if (matchCat && matchLoc && matchSearch) {
        card.classList.remove('d-none');
        count++;
      } else {
        card.classList.add('d-none');
      }
    });

    if (visibleCountEl) visibleCountEl.textContent = count;
    if (emptyBox) {
      if (count === 0) {
        emptyBox.classList.remove('d-none');
      } else {
        emptyBox.classList.add('d-none');
      }
    }
  }

  // ── Filter by Category ─────────────────────────────────────
  window.filterByCategory = function(cat, btn) {
    activeCategory = cat || 'All';
    catButtons.forEach(b => {
      const bCat = b.getAttribute('data-category');
      if (bCat === activeCategory) {
        b.classList.add('active');
      } else {
        b.classList.remove('active');
      }
    });
    if (btn) btn.classList.add('active');
    applyFilters();
  };

  // ── Search Input Event ─────────────────────────────────────
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      searchKeyword = this.value.trim();
      applyFilters();
    });
  }

  // ── Location Selector Event ────────────────────────────────
  if (locationSelect) {
    locationSelect.addEventListener('change', function() {
      activeLocation = this.value;
      applyFilters();
    });
  }

  // ── Reset Filters ──────────────────────────────────────────
  window.resetFilters = function() {
    activeCategory = 'All';
    activeLocation = 'all';
    searchKeyword = '';
    if (searchInput) searchInput.value = '';
    if (locationSelect) locationSelect.value = 'all';
    catButtons.forEach(b => {
      if (b.getAttribute('data-category') === 'All') {
        b.classList.add('active');
      } else {
        b.classList.remove('active');
      }
    });
    applyFilters();
  };

  // ── Deep-Linking (Open Shared Vacancy) ──────────────────────
  const urlParams = new URLSearchParams(window.location.search);
  const targetJobId = urlParams.get('job');
  if (targetJobId) {
    const targetEl = document.getElementById('job-' + targetJobId);
    if (targetEl) {
      // Ensure target vacancy is visible by setting category to All if currently filtered out
      const targetCat = targetEl.getAttribute('data-category');
      if (targetCat && activeCategory !== 'All' && activeCategory !== targetCat) {
        window.filterByCategory('All');
      }
      targetEl.classList.remove('d-none');
      setTimeout(() => {
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const cardInner = targetEl.querySelector('.job-modern-card');
        if (cardInner) {
          cardInner.classList.add('job-card-highlighted');
          setTimeout(() => {
            cardInner.classList.remove('job-card-highlighted');
          }, 4500);
        }
      }, 400);
    }
  }

  // ── Clipboard Copy Helper with Robust Fallback ─────────────
  function copyTextToClipboard(text, onDone) {
    if (navigator.clipboard && window.isSecureContext) {
      navigator.clipboard.writeText(text)
        .then(() => onDone(true))
        .catch(() => fallbackCopy(text, onDone));
    } else {
      fallbackCopy(text, onDone);
    }
  }

  function fallbackCopy(text, onDone) {
    try {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.position = 'fixed';
      ta.style.left = '-9999px';
      ta.style.top = '-9999px';
      ta.setAttribute('readonly', '');
      document.body.appendChild(ta);
      ta.select();
      const successful = document.execCommand('copy');
      document.body.removeChild(ta);
      onDone(successful);
    } catch (e) {
      onDone(false);
    }
  }

  // ── Client-Side Form Validation ────────────────────────────
  function validateCandidateForm(form) {
    let isValid = true;
    let firstInvalidEl = null;

    function markField(fieldEl, valid, customMsg) {
      if (!fieldEl) return;
      if (valid) {
        fieldEl.classList.remove('is-invalid');
      } else {
        fieldEl.classList.add('is-invalid');
        if (customMsg) {
          const feedback = fieldEl.parentElement.querySelector('.invalid-feedback') || fieldEl.nextElementSibling;
          if (feedback && feedback.classList.contains('invalid-feedback')) {
            feedback.textContent = customMsg;
          }
        }
        if (!firstInvalidEl) firstInvalidEl = fieldEl;
        isValid = false;
      }
    }

    // Name check
    const nameEl = form.querySelector('[name="applicant_name"]');
    if (nameEl) {
      const val = nameEl.value.trim();
      markField(nameEl, val.length >= 2, 'Please enter your legal full name (at least 2 characters).');
    }

    // Email check
    const emailEl = form.querySelector('[name="email"]');
    if (emailEl) {
      const val = emailEl.value.trim();
      const emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      markField(emailEl, emailRe.test(val), 'Please enter a valid email address.');
    }

    // Phone check
    const phoneEl = form.querySelector('[name="phone"]');
    if (phoneEl) {
      const val = phoneEl.value.trim();
      const phoneRe = /^[\+0-9\-\s\(\)]{7,20}$/;
      markField(phoneEl, phoneRe.test(val), 'Please enter a valid contact phone number (at least 7 digits).');
    }

    // Location check
    const locEl = form.querySelector('[name="current_location"]');
    if (locEl) {
      const val = locEl.value.trim();
      markField(locEl, val.length >= 2, 'Please enter your current city / location (at least 2 characters).');
    }

    // Age check
    const ageEl = form.querySelector('[name="age"]');
    if (ageEl) {
      const val = parseInt(ageEl.value, 10);
      markField(ageEl, !isNaN(val) && val >= 18 && val <= 85, 'Please enter a valid age between 18 and 85.');
    }

    // Where heard about us check
    const heardEl = form.querySelector('[name="heard_about"]');
    if (heardEl) {
      const val = (heardEl.value || '').trim();
      markField(heardEl, val.length > 0, 'Please select where you heard about us.');
    }

    // Consent check
    const consentEl = form.querySelector('[name="consent"]');
    if (consentEl) {
      markField(consentEl, consentEl.checked, 'You must consent to data processing for recruitment purposes.');
    }

    // Resume check (if a file is selected)
    const resumeEl = form.querySelector('[name="resume"]');
    if (resumeEl && resumeEl.files && resumeEl.files.length > 0) {
      const file = resumeEl.files[0];
      const ext = file.name.split('.').pop().toLowerCase();
      const allowedExts = ['pdf', 'doc', 'docx'];
      if (!allowedExts.includes(ext)) {
        markField(resumeEl, false, 'Resume file must be a PDF, DOC, or DOCX document.');
      } else if (file.size > 5 * 1024 * 1024) {
        markField(resumeEl, false, 'Resume file size exceeds the 5MB limit.');
      } else {
        markField(resumeEl, true);
      }
    }

    // Real-time error removal on input
    form.querySelectorAll('input, select, textarea').forEach(el => {
      el.addEventListener('input', () => el.classList.remove('is-invalid'), { once: true });
      el.addEventListener('change', () => el.classList.remove('is-invalid'), { once: true });
    });

    if (!isValid && firstInvalidEl) {
      firstInvalidEl.focus();
    }

    return isValid;
  }

  // ── Application Modal Functions ────────────────────────────
  window.openApplyModal = function(title, dept, jobId) {
    const isGeneral    = (!title || title === 'General Application');
    const form         = document.getElementById('applyForm');
    const modalTitle   = document.getElementById('modal-job-title');
    const deptGroup    = document.getElementById('generalDeptSelectGroup');
    const deptSelect   = document.getElementById('generalDeptSelect');
    const formJobTitle = document.getElementById('form-job-title');
    const formDept     = document.getElementById('form-department');
    const formJobId    = document.getElementById('form-job-id');
    const fb           = document.getElementById('apply-feedback');
    const submitBtn    = document.getElementById('applySubmitBtn');

    // 1. Reset applicant fields FIRST so form.reset() never clears populated job details
    if (form) {
      form.reset();
      form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    }

    // 2. Populate job information safely using textContent
    if (isGeneral) {
      if (modalTitle) modalTitle.textContent = 'General Application (Open Talent Pool)';
      if (formJobTitle) formJobTitle.value = 'General Application';
      if (formDept) formDept.value = dept || 'Any Department / Open to Opportunities';
      if (formJobId) formJobId.value = '0';
      if (deptGroup) deptGroup.classList.remove('d-none');
      if (deptSelect && dept && dept !== 'General' && dept !== 'General Talent Pool') {
        deptSelect.value = dept;
      }
    } else {
      if (modalTitle) modalTitle.textContent = title;
      if (formJobTitle) formJobTitle.value = title;
      if (formDept) formDept.value = dept || 'General';
      if (formJobId) formJobId.value = (jobId !== undefined && jobId !== null) ? String(jobId) : '';
      if (deptGroup) deptGroup.classList.add('d-none');
    }

    // 3. Clear feedback area & restore submit button
    if (fb) {
      fb.className = 'd-none mb-3';
      fb.innerHTML = '';
    }
    if (submitBtn) {
      submitBtn.disabled = false;
      submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Application';
    }

    // 4. Open Modal safely
    showModalSafely('applyModal');
  };

  document.getElementById('generalDeptSelect')?.addEventListener('change', function() {
    const formDept = document.getElementById('form-department');
    if (formDept) formDept.value = this.value;
  });

  // ── Share Modal Functions ──────────────────────────────────
  window.openJobShare = function(job) {
    const origin = window.location.origin || (window.location.protocol + '//' + window.location.host);
    const path = window.location.pathname.replace(/\/+$/, '') || '/careers.php';
    const cleanPath = path.endsWith('.php') ? path : (path + '/careers.php');
    const shareUrl = origin + cleanPath + '?job=' + encodeURIComponent(job.id);

    currentSharePayload = {
      id: job.id,
      title: job.title,
      department: job.department,
      location: job.location,
      type: job.type,
      exp: job.exp,
      url: shareUrl
    };

    const titleEl   = document.getElementById('shareModalJobTitle');
    const metaEl    = document.getElementById('shareModalJobMeta');
    const linkInput = document.getElementById('shareLinkInput');
    const copyFb    = document.getElementById('copyFeedback');

    if (titleEl) titleEl.textContent = job.title;
    if (metaEl) {
      const parts = [job.department, job.location, job.type, job.exp].filter(Boolean);
      metaEl.textContent = parts.join(' • ');
    }
    if (linkInput) linkInput.value = shareUrl;
    if (copyFb) { copyFb.className = 'd-none'; copyFb.textContent = ''; }

    const textMsg = 'Explore opening for ' + job.title + ' (' + (job.location || 'India') + ') at Vortexsoft Innovations: ' + shareUrl;
    const encText = encodeURIComponent(textMsg);
    const encUrl  = encodeURIComponent(shareUrl);
    const encSubj = encodeURIComponent('Career Opening: ' + job.title + ' — Vortexsoft Innovations');

    const waBtn   = document.getElementById('shareWaBtn');
    const liBtn   = document.getElementById('shareLiBtn');
    const twBtn   = document.getElementById('shareTwBtn');
    const fbBtn   = document.getElementById('shareFbBtn');
    const tgBtn   = document.getElementById('shareTgBtn');
    const mailBtn = document.getElementById('shareMailBtn');

    if (waBtn)   waBtn.href   = 'https://api.whatsapp.com/send?text=' + encText;
    if (liBtn)   liBtn.href   = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encUrl;
    if (twBtn)   twBtn.href   = 'https://twitter.com/intent/tweet?text=' + encodeURIComponent('Explore opening for ' + job.title + ' at Vortexsoft Innovations: ') + '&url=' + encUrl;
    if (fbBtn)   fbBtn.href   = 'https://www.facebook.com/sharer/sharer.php?u=' + encUrl;
    if (tgBtn)   tgBtn.href   = 'https://t.me/share/url?url=' + encUrl + '&text=' + encText;
    if (mailBtn) mailBtn.href = 'mailto:?subject=' + encSubj + '&body=' + encText;

    showModalSafely('jobShareModal');
  };

  // ── Copy Share Link Event ──────────────────────────────────
  document.getElementById('copyShareBtn')?.addEventListener('click', function() {
    const input = document.getElementById('shareLinkInput');
    const btn   = this;
    const fb    = document.getElementById('copyFeedback');
    if (!input) return;

    copyTextToClipboard(input.value, function(success) {
      if (success) {
        btn.innerHTML = '<i class="fas fa-check text-success me-1"></i> Copied!';
        if (fb) {
          fb.className = 'text-success fw-bold small mb-2';
          fb.textContent = 'Link copied to clipboard!';
        }
      } else {
        btn.innerHTML = '<i class="fas fa-times text-danger me-1"></i> Copy Failed';
        if (fb) {
          fb.className = 'text-danger fw-bold small mb-2';
          fb.textContent = 'Could not copy automatically. Please copy the link above manually.';
        }
        input.select();
      }
      setTimeout(() => {
        btn.innerHTML = '<i class="fas fa-copy me-1"></i> Copy Link';
        if (fb) fb.className = 'd-none';
      }, 2500);
    });
  });

  // ── Native Device Share ────────────────────────────────────
  document.getElementById('shareNativeBtn')?.addEventListener('click', function() {
    if (navigator.share && currentSharePayload) {
      navigator.share({
        title: currentSharePayload.title + ' | Vortexsoft Innovations Careers',
        text: 'Explore vacancy for ' + currentSharePayload.title + ' at Vortexsoft Innovations: ',
        url: currentSharePayload.url
      }).catch(() => {});
    } else {
      document.getElementById('copyShareBtn')?.click();
    }
  });

  // ── Apply Form Submission via Fetch ────────────────────────
  document.getElementById('applyForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const form      = this;
    const submitBtn = document.getElementById('applySubmitBtn');
    const fb        = document.getElementById('apply-feedback');

    // Run field-level validation
    if (!validateCandidateForm(form)) {
      if (fb) {
        fb.className = 'alert alert-danger mb-3';
        fb.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> Please review and complete all required fields highlighted in red.';
      }
      return;
    }

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting Application...';
    }

    const formData = new FormData(form);

    fetch('api/apply.php', {
      method: 'POST',
      body: formData
    })
    .then(async res => {
      const isJson = (res.headers.get('content-type') || '').includes('application/json');
      const data = isJson ? await res.json() : null;
      if (!res.ok) {
        const errorMsg = (data && (data.error || data.message)) || ('Server returned HTTP ' + res.status);
        throw new Error(errorMsg);
      }
      return data;
    })
    .then(data => {
      if (data && data.success) {
        fb.className = 'alert alert-success mb-3';
        fb.innerHTML = '<i class="fas fa-check-circle me-2"></i> ' + (data.message || 'Application submitted successfully! Our HR team will contact you within 48 business hours.');
        form.reset();
        if (submitBtn) {
          submitBtn.innerHTML = '<i class="fas fa-check me-2"></i> Application Sent!';
        }
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
          event: 'job_application_submitted',
          job_title: formData.get('job_title') || 'General Application'
        });
        setTimeout(() => {
          hideModalSafely('applyModal');
        }, 3000);
      } else {
        const err = (data && (data.error || data.message)) || 'Submission error. Please verify required fields and file format.';
        fb.className = 'alert alert-danger mb-3';
        fb.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> ' + err;
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Application';
        }
      }
    })
    .catch(err => {
      fb.className = 'alert alert-danger mb-3';
      fb.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> ' + (err.message || 'Network error occurred. Please try again or email your resume to hr@vortexsoftinnovations.com.');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Application';
      }
    });
  });

  // ── Inline General Application Form Submission ─────────────
  document.getElementById('inlineGeneralApplyForm')?.addEventListener('submit', function(e) {
    e.preventDefault();
    const form      = this;
    const submitBtn = document.getElementById('inlineApplySubmitBtn');
    const fb        = document.getElementById('inline-apply-feedback');

    // Run field-level validation
    if (!validateCandidateForm(form)) {
      if (fb) {
        fb.className = 'alert alert-danger mb-4';
        fb.innerHTML = '<div class="d-flex align-items-center gap-2"><i class="fas fa-exclamation-circle fs-5"></i> <div><strong>Validation Error:</strong> Please review and correct all required fields highlighted in red.</div></div>';
      }
      return;
    }

    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Submitting Profile...';
    }

    const formData = new FormData(form);

    fetch('api/apply.php', {
      method: 'POST',
      body: formData
    })
    .then(async res => {
      const isJson = (res.headers.get('content-type') || '').includes('application/json');
      const data = isJson ? await res.json() : null;
      if (!res.ok) {
        const errorMsg = (data && (data.error || data.message)) || ('Server returned HTTP ' + res.status);
        throw new Error(errorMsg);
      }
      return data;
    })
    .then(data => {
      if (data && data.success) {
        fb.className = 'alert alert-success mb-4';
        fb.innerHTML = '<div class="d-flex align-items-center gap-2"><i class="fas fa-check-circle fs-5"></i> <div><strong>General Application Submitted Successfully!</strong><br>' + (data.message || 'Our talent acquisition team has received your profile and resume. We will contact you within 48 business hours.') + '</div></div>';
        form.reset();
        if (submitBtn) {
          submitBtn.innerHTML = '<i class="fas fa-check me-2"></i> Application Sent!';
        }
        window.dataLayer = window.dataLayer || [];
        window.dataLayer.push({
          event: 'general_job_application_submitted',
          submission_type: 'inline_general_form'
        });
        setTimeout(() => {
          if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit Another Application';
          }
        }, 5000);
      } else {
        const err = (data && (data.error || data.message)) || 'Submission error. Please ensure all required fields and resume file are provided.';
        fb.className = 'alert alert-danger mb-4';
        fb.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i> ' + err;
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit General Application';
        }
      }
    })
    .catch(err => {
      fb.className = 'alert alert-danger mb-4';
      fb.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i> ' + (err.message || 'Network error occurred. Please try again or email your resume directly to hr@vortexsoftinnovations.com.');
      if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit General Application';
      }
    });
  });

  // Smooth scroll & highlight targeted job opening from deep-link
  <?php if (!empty($shared_job_id)): ?>
  window.addEventListener('DOMContentLoaded', function() {
    setTimeout(function() {
      const targetCard = document.querySelector('[data-job-id="<?= (int)$shared_job_id ?>"]') || document.getElementById('job-card-<?= (int)$shared_job_id ?>');
      if (targetCard) {
        targetCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        targetCard.style.transition = 'all 0.5s ease';
        targetCard.style.boxShadow = '0 0 0 4px #1C2280, 0 10px 30px rgba(28,34,128,0.2)';
        targetCard.style.borderRadius = '16px';
        <?php if (!empty($_GET['apply'])): ?>
        setTimeout(function() {
          if (typeof openApplyModal === 'function') {
            openApplyModal('<?= htmlspecialchars($shared_job['title'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars($shared_job['department'] ?? '', ENT_QUOTES) ?>', '<?= (int)$shared_job_id ?>');
          }
        }, 500);
        <?php endif; ?>
      }
    }, 400);
  });
  <?php endif; ?>

})();
</script>
