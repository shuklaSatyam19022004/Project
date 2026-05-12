<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SaasDesigningServicesSeeder extends Seeder
{
    public function run()
    {
        // ── SAAS Category ────────────────────────────────────────────────────
        $saas = $this->db->table('service_categories')->where('slug','saas')->get()->getRowArray();
        if (!$saas) {
            $this->db->table('service_categories')->insert(['name'=>'SAAS','slug'=>'saas','sort_order'=>3,'status'=>1]);
            $saasId = $this->db->insertID();
        } else {
            $saasId = $saas['id'];
        }

        // ── Designing Category ───────────────────────────────────────────────
        $designing = $this->db->table('service_categories')->where('slug','designing')->get()->getRowArray();
        if (!$designing) {
            $this->db->table('service_categories')->insert(['name'=>'Designing','slug'=>'designing','sort_order'=>4,'status'=>1]);
            $designId = $this->db->insertID();
        } else {
            $designId = $designing['id'];
        }

        $services = [

            // 10. HRM Software
            [
                'slug'              => 'hrm-software',
                'category_id'       => $saasId,
                'title'             => 'HRM Software',
                'icon'              => 'assets/home/image/Icon-3.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-LELW4NP.jpg',
                'short_desc'        => 'From recruitment to retirement — we build custom HRM platforms that automate HR, lift productivity, and scale with your team.',
                'overview'          => "We design and develop modern HRM platforms that consolidate every HR process — attendance, payroll, performance, leave, recruitment — into a single, intuitive system built for your business.\n\nWho it is for: Growing teams, mid-market enterprises, multi-location businesses, and HR-tech startups looking for a tailored HR platform.\n\nWhy it matters: Generic HRM tools force your team into rigid workflows. A custom HRM mirrors your processes — and saves dozens of hours every week.",
                'included_items'    => "Employee Management\nAttendance & Leave Management\nPayroll Automation\nPerformance Management\nRecruitment & Onboarding\nReports & Analytics",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Deep expertise in HR-tech and SaaS architecture with compliance-aware, modular builds.',
                'why_choose_points' => json_encode([
                    ['title'=>'HR-Tech Expertise',         'desc'=>'Deep expertise in HR-tech and SaaS architecture'],
                    ['title'=>'Compliance-Aware',          'desc'=>'Indian and international payroll regulations'],
                    ['title'=>'Modular Builds',            'desc'=>'Start small, expand as you scale'],
                    ['title'=>'Secure Data Handling',      'desc'=>'Full role-based access controls throughout'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'HR Process Discovery',    'desc'=>'We map your hiring, payroll, performance, and engagement workflows.'],
                    ['step'=>'02','title'=>'Module Planning',         'desc'=>'A clear blueprint of modules, user roles, and automation requirements.'],
                    ['step'=>'03','title'=>'UI/UX Design',            'desc'=>'Clean, intuitive interfaces designed for daily HR and employee use.'],
                    ['step'=>'04','title'=>'Development & Integration','desc'=>'Secure, scalable architecture with payroll, biometric, and CRM integrations.'],
                    ['step'=>'05','title'=>'Testing & Rollout',       'desc'=>'End-to-end QA, employee onboarding, and structured rollout.'],
                    ['step'=>'06','title'=>'Ongoing Support',         'desc'=>'Continuous improvements, new modules, and dedicated support.'],
                ]),
                'benefits'          => json_encode([
                    'Dozens of hours saved on manual HR tasks every week',
                    'Faster, error-free payroll processing',
                    'Higher employee engagement through self-service',
                    'Better workforce visibility for leadership',
                    'A scalable platform that grows with your headcount',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Is the HRM software cloud-based?',              'a'=>'Yes. We build cloud-based platforms with optional on-premise deployment for enterprises.'],
                    ['q'=>'Can you integrate with my payroll or accounting tools?','a'=>'Yes. We integrate with most major payroll, accounting, and ERP systems.'],
                    ['q'=>'Will employees have a self-service portal?',    'a'=>'Yes. Every HRM we build includes employee and manager self-service portals.'],
                    ['q'=>'How secure is the platform?',                   'a'=>'Highly secure. We use encrypted data, role-based access, and industry best practices.'],
                    ['q'=>'Can it handle multi-country payroll?',          'a'=>"Yes. We've built systems supporting multi-country, multi-currency payroll."],
                    ['q'=>'Will you train our HR team?',                   'a'=>'Yes. Structured training, documentation, and ongoing support are included.'],
                ]),
                'cta_headline'     => 'Build An HRM That Runs Itself.',
                'cta_paragraph'    => "Stop juggling spreadsheets, plugins, and disconnected tools. Let's build a single HRM platform engineered around how your business actually runs.",
                'cta_button'       => 'Schedule A Demo',
                'meta_title'       => 'HRM Software Development | Custom HR Systems Built To Scale',
                'meta_description' => 'Custom HRM software that automates payroll, attendance, recruitment, and performance — built around your team and workflow.',
                'sort_order'       => 1,
                'status'           => 1,
            ],

            // 11. CMS Development
            [
                'slug'              => 'cms-development',
                'category_id'       => $saasId,
                'title'             => 'CMS Development',
                'icon'              => 'assets/home/image/Icon-4.png',
                'banner_image'      => 'assets/home/image/young-business-team-working-EH8KQ2R-1024x683.jpg',
                'short_desc'        => 'From editorial teams to global brands — we build CMS platforms that put you in full control of your content, structure, and scale.',
                'overview'          => "We design and develop CMS platforms that fit your exact editorial, marketing, and product workflows — without the bloat of off-the-shelf systems.\n\nWho it is for: Media brands, e-commerce businesses, SaaS companies, agencies, and enterprises that need full control over content.\n\nWhy it matters: Generic CMS tools slow editorial teams down with friction, plugin overload, and security risks. A custom CMS removes that drag — for good.",
                'included_items'    => "Custom CMS Development\nHeadless CMS Builds\nWordPress Development\nMulti-Site Management\nWorkflow & Role Management\nMigration From Legacy Systems",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Deep expertise in custom, headless, and WordPress CMS with workflow-led design that real editors love using.',
                'why_choose_points' => json_encode([
                    ['title'=>'CMS Expertise',             'desc'=>'Custom, headless, and WordPress CMS specialists'],
                    ['title'=>'Workflow-Led Design',       'desc'=>'Real editors love using what we build'],
                    ['title'=>'Security-First',            'desc'=>'Regular updates and patches built in'],
                    ['title'=>'Scalable Architecture',     'desc'=>'Multi-site, multi-region brands supported'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Content & Team Audit',  'desc'=>'We map your content types, editorial flow, and team structure.'],
                    ['step'=>'02','title'=>'System Architecture',   'desc'=>'A clear blueprint for content models, roles, and integrations.'],
                    ['step'=>'03','title'=>'Design & UX',           'desc'=>'Editor-first interfaces designed for daily content production.'],
                    ['step'=>'04','title'=>'Development',           'desc'=>'Secure, scalable code with clean APIs and a future-proof architecture.'],
                    ['step'=>'05','title'=>'Testing & Migration',   'desc'=>'Full QA, performance testing, and data migration from your old system.'],
                    ['step'=>'06','title'=>'Training & Support',    'desc'=>'Editorial team training, documentation, and ongoing optimisation.'],
                ]),
                'benefits'          => json_encode([
                    'Faster content production with frictionless editorial flows',
                    'Lower long-term costs vs. enterprise CMS licenses',
                    'Better SEO and performance from clean, optimised code',
                    'Stronger security with no plugin sprawl',
                    'A scalable foundation for multi-brand, multi-region growth',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Why build a custom CMS instead of using WordPress?','a'=>'WordPress is great for many sites, but at scale or with complex workflows, a custom CMS is faster, leaner, and more secure.'],
                    ['q'=>'Can you migrate my existing site to a new CMS?',    'a'=>'Yes. We handle full migrations with zero data loss.'],
                    ['q'=>'Do you build headless CMS systems?',                'a'=>'Yes. We build headless CMS architectures with modern frontend stacks like Next.js.'],
                    ['q'=>'Will my CMS be SEO-friendly?',                      'a'=>'Yes. SEO best practices are built into every CMS we ship.'],
                    ['q'=>'Can multiple teams manage content?',                'a'=>'Yes. We build granular role-based permissions and multi-user workflows.'],
                    ['q'=>'Do you offer ongoing support?',                     'a'=>'Yes. Maintenance, updates, and feature additions are part of our retainer plans.'],
                ]),
                'cta_headline'     => 'A CMS That Works The Way Your Team Does.',
                'cta_paragraph'    => "Stop wrestling with bloated, generic CMS tools. Let's build one designed around how your team actually creates, approves, and ships content.",
                'cta_button'       => 'Start Your CMS Project',
                'meta_title'       => 'Custom CMS Development | Content Systems Built Your Way',
                'meta_description' => 'Custom CMS development services for businesses that need control, scale, and speed. WordPress, headless, and fully bespoke CMS solutions.',
                'sort_order'       => 2,
                'status'           => 1,
            ],

            // 12. LMS Development
            [
                'slug'              => 'lms-development',
                'category_id'       => $saasId,
                'title'             => 'LMS Development',
                'icon'              => 'assets/home/image/Icon-5.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-AN9FZBQ-1024x683.jpg',
                'short_desc'        => 'From schools to enterprises — we build modern Learning Management Systems that combine clean UX, rich content, and powerful analytics.',
                'overview'          => "We design and develop modern LMS platforms that deliver engaging learning experiences across devices — for schools, edtech startups, corporate training teams, and independent educators.\n\nWho it is for: Edtech founders, corporate L&D teams, training institutes, coaching businesses, and educators ready to scale learning online.\n\nWhy it matters: Off-the-shelf LMS tools force you to compromise on branding, UX, and pedagogy. A custom LMS gives you full control — and a learning experience your audience actually completes.",
                'included_items'    => "Custom LMS Development\nCourse & Content Management\nLive Classes & Webinars\nAssessments & Certifications\nGamification & Engagement\nAnalytics & Reporting",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Deep expertise in edtech, corporate learning, and SaaS with scalable architecture ready for thousands of concurrent learners.',
                'why_choose_points' => json_encode([
                    ['title'=>'Edtech Expertise',          'desc'=>'Corporate learning and SaaS specialists'],
                    ['title'=>'Scalable Architecture',     'desc'=>'Ready for thousands of concurrent learners'],
                    ['title'=>'Built-in Gamification',     'desc'=>'Lifts course completion rates significantly'],
                    ['title'=>'Mobile-First Design',       'desc'=>'Built for modern learning behaviour'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Learning Goal Discovery', 'desc'=>'We define your audience, learning model, and content structure.'],
                    ['step'=>'02','title'=>'System Architecture',     'desc'=>'Clear blueprints for courses, users, payments, and analytics.'],
                    ['step'=>'03','title'=>'UI/UX Design',            'desc'=>'Engaging, mobile-first design built for learner attention spans.'],
                    ['step'=>'04','title'=>'Development',             'desc'=>'Scalable platform with secure payments, live classes, and content delivery.'],
                    ['step'=>'05','title'=>'Testing & Launch',        'desc'=>'Full QA across devices, networks, and high-load scenarios.'],
                    ['step'=>'06','title'=>'Optimisation & Scale',    'desc'=>'Ongoing improvements, content tools, and feature releases.'],
                ]),
                'benefits'          => json_encode([
                    'Higher learner engagement and course completion',
                    'Scalable infrastructure for global rollouts',
                    'Higher revenue per learner through cleaner upsells',
                    'Stronger brand experience vs. generic LMS tools',
                    'A long-term, fully-owned learning platform',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Can you build a school, college, or corporate LMS?','a'=>"Yes. We've built LMS platforms across schools, universities, corporate L&D, and independent educators."],
                    ['q'=>'Do you support live classes?',                      'a'=>'Yes. We integrate Zoom, Jitsi, or build custom live-class modules.'],
                    ['q'=>'Can I sell courses on my LMS?',                     'a'=>'Yes. We integrate Razorpay, Stripe, and PayPal with full subscription support.'],
                    ['q'=>'Will it work on mobile?',                           'a'=>'Yes. Every LMS we build is fully mobile-first.'],
                    ['q'=>'Can students download content offline?',            'a'=>'Yes. We support encrypted offline downloads with mobile apps.'],
                    ['q'=>'Do you build mobile apps too?',                     'a'=>'Yes. We deliver native iOS and Android apps alongside the web platform.'],
                ]),
                'cta_headline'     => 'Launch An LMS Your Learners Will Actually Finish.',
                'cta_paragraph'    => "Generic LMS tools kill engagement. Let's build one designed around your learners, your content, and your growth.",
                'cta_button'       => 'Book A Free Consultation',
                'meta_title'       => 'LMS Development Services | Custom Learning Platforms Built To Scale',
                'meta_description' => 'Custom LMS platforms for schools, edtech, enterprises, and trainers. Modern, scalable, and built around your learning experience.',
                'sort_order'       => 3,
                'status'           => 1,
            ],

            // 13. Logo Design
            [
                'slug'              => 'logo-design',
                'category_id'       => $designId,
                'title'             => 'Logo Design',
                'icon'              => 'assets/home/image/Icon-6.png',
                'banner_image'      => 'assets/home/image/business-team-working-in-a-start-up-office-8ENVVX5-1024x683.jpg',
                'short_desc'        => 'Strategy-led logo design that builds instant recognition, trust, and a brand identity worth remembering.',
                'overview'          => "We design logos that go far beyond aesthetics. Every logo we craft is built on brand strategy, audience psychology, and timeless design principles — so it works today and ten years from now.\n\nWho it is for: Founders, startups, enterprises, and rebrands that want a logo built on strategy — not trends.\n\nWhy it matters: Your logo is the most visible part of your brand. A weak logo silently erodes trust. A strong one quietly compounds it across every customer touchpoint.",
                'included_items'    => "Custom Logo Design\nBrand Identity Systems\nLogo Redesign & Refresh\nLogo Variations\nBrand Guidelines\nApplication Mockups",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A design team obsessed with strategy and craft — hand-drawn originality with decades of combined experience.',
                'why_choose_points' => json_encode([
                    ['title'=>'Strategy-Obsessed',         'desc'=>'Every logo built on brand strategy, not trends'],
                    ['title'=>'Hand-Drawn Originality',    'desc'=>'Never AI-generated, never templated'],
                    ['title'=>'Decades of Experience',     'desc'=>'Combined design experience across industries'],
                    ['title'=>'Full IP Transfer',          'desc'=>'Full ownership and rights transferred on delivery'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Brand Discovery',      'desc'=>'We deep-dive into your brand story, audience, and competitors.'],
                    ['step'=>'02','title'=>'Strategy & Direction', 'desc'=>'A clear creative direction with concept boards and visual references.'],
                    ['step'=>'03','title'=>'Sketches & Concepts',  'desc'=>'Multiple original concepts crafted around your brand strategy.'],
                    ['step'=>'04','title'=>'Refinement',           'desc'=>'Structured revisions to refine your chosen direction to perfection.'],
                    ['step'=>'05','title'=>'Final Delivery',       'desc'=>"Master files in every format you'll ever need — vector, raster, monochrome, and more."],
                    ['step'=>'06','title'=>'Brand System',         'desc'=>'Full brand guidelines and identity assets ready to deploy.'],
                ]),
                'benefits'          => json_encode([
                    'Instant brand recognition and recall',
                    'A premium brand image that builds trust',
                    'Versatile assets for every channel and surface',
                    'A logo system that scales with your business',
                    "A long-term identity that doesn't go out of style",
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'How many concepts will I receive?',     'a'=>'We typically present 3-5 strong concepts, refined to one final direction.'],
                    ['q'=>'How long does the process take?',       'a'=>'Most logo projects complete in 2-4 weeks, depending on revisions.'],
                    ['q'=>'Will I get all the source files?',      'a'=>"Yes. You'll receive editable vector files (AI, SVG, EPS) plus PNG and JPG exports."],
                    ['q'=>'Do you also build full brand identities?','a'=>'Yes. We offer complete brand systems including typography, colour, and guidelines.'],
                    ['q'=>'Can you refresh my existing logo?',     'a'=>'Yes. We handle modernisations that retain brand equity while elevating quality.'],
                    ['q'=>'Do I own the final design?',            'a'=>'Yes. Full intellectual property is transferred to you on project completion.'],
                ]),
                'cta_headline'     => 'Build A Logo Worth Building A Brand Around.',
                'cta_paragraph'    => "A great logo is the simplest, most powerful brand asset you'll ever own. Let's design yours with the strategy it deserves.",
                'cta_button'       => 'Start My Logo Project',
                'meta_title'       => 'Professional Logo Design Services | Build A Brand That Sticks',
                'meta_description' => 'Premium logo design services that create memorable, scalable brand marks. Strategy-led design built to last for decades.',
                'sort_order'       => 1,
                'status'           => 1,
            ],

            // 14. Graphic Designing
            [
                'slug'              => 'graphic-designing',
                'category_id'       => $designId,
                'title'             => 'Graphic Designing',
                'icon'              => 'assets/home/image/Icon-2.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg',
                'short_desc'        => 'From social creatives to brand collateral — we craft visuals that elevate your brand and earn attention in every feed.',
                'overview'          => "We provide end-to-end graphic design across digital, print, and brand collateral — built around your brand identity, audience, and conversion goals. Every asset is strategic, on-brand, and built to perform.\n\nWho it is for: Brands, marketing teams, agencies, and founders that need consistent, premium-quality visual content at scale.\n\nWhy it matters: Bad design quietly erodes trust. Great design earns attention, builds credibility, and lifts conversions across every channel.",
                'included_items'    => "Social Media Creatives\nMarketing Collateral\nPrint Design\nBranding Assets\nAd Creatives\nInfographics & Reports",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A team of dedicated designers, illustrators, and motion artists with fast turnaround and brand-system aligned output.',
                'why_choose_points' => json_encode([
                    ['title'=>'Dedicated Design Team',     'desc'=>'Designers, illustrators, and motion artists'],
                    ['title'=>'Fast Turnaround',           'desc'=>'Without compromising quality'],
                    ['title'=>'Brand-System Aligned',      'desc'=>'Never off-brand assets'],
                    ['title'=>'Scalable Retainers',        'desc'=>'Built for high-volume marketing teams'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Brief & Brand Audit',    'desc'=>'We study your brand guidelines, audience, and content goals.'],
                    ['step'=>'02','title'=>'Creative Direction',     'desc'=>'A clear visual direction with moodboards, typography, and tone.'],
                    ['step'=>'03','title'=>'Design Production',      'desc'=>'Original designs crafted across the formats you need.'],
                    ['step'=>'04','title'=>'Review & Refinement',    'desc'=>'Structured revision rounds to refine and finalise every asset.'],
                    ['step'=>'05','title'=>'Final Delivery',         'desc'=>'Production-ready files in all required formats — print, web, and motion.'],
                    ['step'=>'06','title'=>'Ongoing Design Support', 'desc'=>'Retainer-based design support for high-volume content needs.'],
                ]),
                'benefits'          => json_encode([
                    'A consistent, premium brand image across every channel',
                    'Higher engagement on social and ad creatives',
                    'Faster content production for marketing teams',
                    'Stronger brand recall and trust',
                    'A scalable design partnership without hiring overheads',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Can you work as our outsourced design team?',    'a'=>'Yes. Many of our clients use us as their dedicated design partner on retainer.'],
                    ['q'=>"What's your turnaround time?",                   'a'=>'Most single assets ship in 24-72 hours, depending on scope.'],
                    ['q'=>'Can you design within our existing brand guidelines?','a'=>'Yes. We work within strict brand systems while elevating the output.'],
                    ['q'=>'Do you do motion and video?',                    'a'=>'Yes. We design motion graphics, animated reels, and short-form video.'],
                    ['q'=>'Do you handle print-ready design?',              'a'=>'Yes. We deliver production-ready files for any print vendor.'],
                    ['q'=>'Can you handle bulk design needs every month?',  'a'=>'Yes. We offer scalable retainers built for high-volume content needs.'],
                ]),
                'cta_headline'     => 'Design That Builds Brands And Drives Business.',
                'cta_paragraph'    => "Stop settling for inconsistent, off-brand visuals. Let's build a design system and creative engine that lifts your brand on every channel.",
                'cta_button'       => 'Talk To A Design Strategist',
                'meta_title'       => 'Graphic Design Services | Premium Visuals For Modern Brands',
                'meta_description' => 'End-to-end graphic design services for digital, print, and brand assets. Premium design built around strategy and conversion.',
                'sort_order'       => 2,
                'status'           => 1,
            ],

        ];

        foreach ($services as $svc) {
            $existing = $this->db->table('services')->where('slug', $svc['slug'])->get()->getRowArray();
            if ($existing) {
                $this->db->table('services')->where('slug', $svc['slug'])->update($svc);
            } else {
                $this->db->table('services')->insert($svc);
            }
        }

        echo "SAAS (3) and Designing (2) categories with 5 services seeded/updated successfully.\n";
    }
}
