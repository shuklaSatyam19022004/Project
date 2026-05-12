<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DevelopmentServicesSeeder extends Seeder
{
    public function run()
    {
        // Category
        $exists = $this->db->table('service_categories')->where('slug','development')->get()->getRowArray();
        if (!$exists) {
            $this->db->table('service_categories')->insert(['name'=>'Development','slug'=>'development','sort_order'=>1,'status'=>1]);
            $catId = $this->db->insertID();
        } else {
            $catId = $exists['id'];
        }

        $services = [

            // 1. Website Development
            [
                'slug'              => 'website-development',
                'category_id'       => $catId,
                'title'             => 'Website Development',
                'icon'              => 'assets/home/image/Icon-4.png',
                'banner_image'      => 'assets/home/image/young-business-team-working-EH8KQ2R-1024x683.jpg',
                'short_desc'        => 'We design and develop high-performance websites that load fast, rank higher, and turn visitors into customers.',
                'overview'          => "We build websites that work harder than your competitors'. Every line of code is engineered for speed, search visibility, and conversion — not just visual polish.\n\nWho it is for: Startups, growing businesses, and enterprises that need a website built on solid technical foundations — not a recycled template.\n\nWhy it matters: Your website is your most important sales asset. A slow, outdated, or poorly structured site quietly costs you leads every day. We fix that.",
                'included_items'    => "Custom Website Development\nCMS-Powered Websites\nWeb Application Development\nLanding Page Development\nWebsite Migration & Re-platforming\nPerformance & Core Web Vitals",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'We bring 10+ years of hands-on web development experience with a conversion-first approach built into every project.',
                'why_choose_points' => json_encode([
                    ['title'=>'10+ Years Experience',      'desc'=>'Hands-on web development experience across industries'],
                    ['title'=>'Conversion-First Thinking', 'desc'=>'Baked into every layout and CTA'],
                    ['title'=>'In-House Team',             'desc'=>'No outsourcing, no surprises'],
                    ['title'=>'Transparent Process',       'desc'=>'Clear milestones and weekly updates'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Discovery & Strategy',     'desc'=>'We map your business goals, audience, and competitive landscape before a single pixel is designed.'],
                    ['step'=>'02','title'=>'UI/UX Wireframing',        'desc'=>'Clean wireframes and prototypes that prioritise conversion before aesthetics.'],
                    ['step'=>'03','title'=>'Design Approval',          'desc'=>'You sign off on a pixel-perfect design system before development begins.'],
                    ['step'=>'04','title'=>'Development & Integration','desc'=>'Clean, modular code with seamless integrations for CRM, payments, analytics, and more.'],
                    ['step'=>'05','title'=>'QA & Launch',              'desc'=>'Cross-device, cross-browser testing. Zero-downtime deployment.'],
                    ['step'=>'06','title'=>'Post-Launch Support',      'desc'=>'Performance monitoring, security patches, and growth-focused iteration.'],
                ]),
                'benefits'          => json_encode([
                    'Faster load speeds that reduce bounce rates and improve SEO',
                    'A scalable codebase that grows with your business',
                    'Higher conversion rates from engineered user journeys',
                    'A measurable competitive edge in your industry',
                    'Lower long-term maintenance costs',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'How long does a website project take?',             'a'=>'Most projects launch within 4-8 weeks, depending on scope, integrations, and feedback cycles.'],
                    ['q'=>'Do you offer custom designs or templates?',         'a'=>'Every website we build is custom-designed around your brand. We never use off-the-shelf templates.'],
                    ['q'=>'Will my website be mobile-friendly and SEO-ready?', 'a'=>'Yes. Mobile responsiveness, accessibility, and SEO foundations are built in by default.'],
                    ['q'=>'Can you redesign my existing website?',             'a'=>'Absolutely. We handle full redesigns and migrations without losing your traffic or rankings.'],
                    ['q'=>'Do you provide hosting and maintenance?',           'a'=>'Yes. We offer managed hosting and ongoing maintenance plans tailored to your traffic and growth.'],
                    ['q'=>'Will I be able to update content myself?',          'a'=>'Yes. We deliver an intuitive admin dashboard so your team can manage content without a developer.'],
                ]),
                'cta_headline'     => 'Ready To Build A Website That Actually Drives Growth?',
                'cta_paragraph'    => "Stop losing leads to a website that doesn't pull its weight. Let's build one engineered for performance, ranking, and revenue — from the ground up.",
                'cta_button'       => 'Get a Free Consultation',
                'meta_title'       => 'Custom Website Development Services | Build, Scale, Convert',
                'meta_description' => 'Build a fast, scalable, conversion-ready website with our expert development team. Custom code, clean architecture, measurable results.',
                'sort_order'       => 1,
                'status'           => 1,
            ],

            // 2. E-commerce Development
            [
                'slug'              => 'ecommerce-development',
                'category_id'       => $catId,
                'title'             => 'E-commerce Development',
                'icon'              => 'assets/home/image/Icon-7.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg',
                'short_desc'        => 'From single-product launches to enterprise marketplaces — we build online stores that convert traffic into recurring revenue.',
                'overview'          => "We build e-commerce platforms that don't just look good — they move product. Every store we ship is optimised for speed, checkout conversion, and lifetime customer value.\n\nWho it is for: D2C brands, retailers, multi-vendor marketplaces, and enterprises ready to scale their online sales.\n\nWhy it matters: A slow checkout or a clunky catalogue can quietly kill 30-60% of your sales. We engineer every layer of the funnel to remove that friction.",
                'included_items'    => "Shopify Development\nWooCommerce Development\nMagento & Custom Platforms\nHeadless Commerce\nPayment & Shipping Integrations\nMarketplace Development",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'We have hands-on experience with 100+ live stores and deep expertise across every major e-commerce platform.',
                'why_choose_points' => json_encode([
                    ['title'=>'100+ Live Stores',         'desc'=>'Hands-on experience across industries'],
                    ['title'=>'Multi-Platform Expertise', 'desc'=>'Shopify, WooCommerce, Magento & headless'],
                    ['title'=>'Built-in CRO',             'desc'=>'Conversion rate optimisation at every step'],
                    ['title'=>'Secure Payments',          'desc'=>'PCI-aligned payment handling'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Business & Catalogue Audit','desc'=>'We study your products, margins, and customer journey before designing anything.'],
                    ['step'=>'02','title'=>'Platform Selection',        'desc'=>'We recommend the right platform — Shopify, WooCommerce, Magento, or custom — based on your goals.'],
                    ['step'=>'03','title'=>'UX & Storefront Design',    'desc'=>'A storefront engineered for category browsing, product discovery, and checkout speed.'],
                    ['step'=>'04','title'=>'Development & Integration', 'desc'=>'Clean, optimised code with full payment, inventory, and CRM integrations.'],
                    ['step'=>'05','title'=>'Testing & Launch',          'desc'=>'End-to-end checkout testing, load testing, and a smooth go-live.'],
                    ['step'=>'06','title'=>'Optimisation & Scale',      'desc'=>'Ongoing CRO, performance tuning, and feature additions as your business grows.'],
                ]),
                'benefits'          => json_encode([
                    'Higher conversion rates from frictionless checkout',
                    'Faster page loads that lift SEO and reduce cart abandonment',
                    'A storefront that scales from 100 to 100,000 SKUs',
                    'Integrated analytics for data-driven decision making',
                    'A competitive online presence ready for paid traffic',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Which platform should I choose — Shopify or WooCommerce?','a'=>'It depends on your scale, customisation needs, and budget. We help you pick the right one in our discovery call.'],
                    ['q'=>'Can you migrate my existing store to a new platform?',     'a'=>'Yes. We handle full migrations with zero data loss and minimal downtime.'],
                    ['q'=>'Do you build multi-vendor marketplaces?',                  'a'=>'Absolutely. We build full marketplace ecosystems with vendor dashboards and automated payouts.'],
                    ['q'=>'Will my store handle high traffic spikes?',                'a'=>'Yes. We architect every store for scale, with CDN, caching, and load balancing built in.'],
                    ['q'=>'Can you integrate with my ERP, CRM, or inventory system?','a'=>'Yes. We integrate with virtually any third-party system through APIs.'],
                    ['q'=>'Do you provide post-launch support?',                      'a'=>'Yes. We offer dedicated support plans covering performance, security, and feature updates.'],
                ]),
                'cta_headline'     => 'Ready To Turn Your Store Into A Revenue Machine?',
                'cta_paragraph'    => "Whether you're launching your first product or scaling to seven figures, we'll build the e-commerce engine that gets you there.",
                'cta_button'       => 'Start Your E-commerce Project',
                'meta_title'       => 'E-commerce Website Development | Sell More, Scale Faster',
                'meta_description' => 'Custom e-commerce stores built to convert. Shopify, WooCommerce, and headless commerce solutions engineered for growth.',
                'sort_order'       => 2,
                'status'           => 1,
            ],

            // 3. CRM Development
            [
                'slug'              => 'crm-development',
                'category_id'       => $catId,
                'title'             => 'CRM Development',
                'icon'              => 'assets/home/image/Icon-8.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-AN9FZBQ-1024x683.jpg',
                'short_desc'        => 'Stop forcing your team into off-the-shelf tools. We build CRMs that match your exact workflow, scale, and growth strategy.',
                'overview'          => "We design and develop CRM platforms that turn scattered customer data into actionable revenue. Every workflow, automation, and dashboard is built around how your team actually sells, supports, and grows.\n\nWho it is for: Sales-driven teams, agencies, real estate firms, B2B SaaS, and service businesses that have outgrown spreadsheets or generic CRMs.\n\nWhy it matters: Generic CRMs slow your team down with features they don't need and missing features they do. A custom CRM eliminates that drag — and lifts conversion across every pipeline stage.",
                'included_items'    => "Custom CRM Development\nSales & Pipeline Automation\nCustomer Support Modules\nMarketing Automation\nReporting & Analytics Dashboards\nThird-Party Integrations",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'We bring deep CRM experience across sales, real estate, healthcare, and B2B SaaS with a workflow-first approach.',
                'why_choose_points' => json_encode([
                    ['title'=>'Workflow-First Thinking', 'desc'=>'We model your process, then build the system'],
                    ['title'=>'Scalable Architecture',   'desc'=>'Grows from 5 users to 5,000'],
                    ['title'=>'Strict Data Security',    'desc'=>'Role-based access controls throughout'],
                    ['title'=>'Long-Term Partnership',   'desc'=>'Ongoing support and upgrades'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Workflow Discovery',      'desc'=>'We map every step of your current sales, marketing, and support process.'],
                    ['step'=>'02','title'=>'System Architecture',     'desc'=>'A blueprint for your CRM modules, user roles, and data flows.'],
                    ['step'=>'03','title'=>'UI/UX Design',            'desc'=>'Clean, intuitive interfaces designed for daily team use — not flashy demos.'],
                    ['step'=>'04','title'=>'Development & Automation','desc'=>'We build the platform with secure architecture, role-based access, and smart automation.'],
                    ['step'=>'05','title'=>'Testing & Onboarding',    'desc'=>'QA, user training, and a structured rollout for your team.'],
                    ['step'=>'06','title'=>'Ongoing Optimisation',    'desc'=>'Continuous improvements, new modules, and integration support as you scale.'],
                ]),
                'benefits'          => json_encode([
                    'A single source of truth for every customer interaction',
                    'Faster sales cycles through automated pipelines',
                    'Higher close rates from data-driven decision making',
                    'Lower software costs by replacing multiple tools with one',
                    'A clear, scalable foundation for future growth',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'How is a custom CRM better than Salesforce or HubSpot?','a'=>'Custom CRMs are built around your exact workflow with no unnecessary modules — and no per-seat costs at scale.'],
                    ['q'=>'Can you integrate with my existing tools?',              'a'=>'Yes. We integrate with email, calling tools, accounting platforms, and any system with an API.'],
                    ['q'=>'How long does it take to build a custom CRM?',           'a'=>'Most custom CRMs go live in 8-14 weeks, depending on feature scope.'],
                    ['q'=>'Will my data be secure?',                                'a'=>'Yes. We use encrypted databases, role-based access, and security best practices throughout.'],
                    ['q'=>'Can you migrate data from my existing CRM?',             'a'=>'Yes. We handle full migrations from any platform, including custom legacy systems.'],
                    ['q'=>'Do you provide team training?',                          'a'=>'Yes. Every project includes structured onboarding and documentation for your team.'],
                ]),
                'cta_headline'     => 'Build A CRM Your Team Will Actually Use.',
                'cta_paragraph'    => "Stop adapting your business to generic tools. Let's build a CRM that mirrors your workflow, accelerates your sales, and scales with you.",
                'cta_button'       => 'Schedule A Strategy Call',
                'meta_title'       => 'Custom CRM Development Services | Built For Your Workflow',
                'meta_description' => 'Custom CRM systems that automate sales, marketing, and support. Built around your team, not the other way round.',
                'sort_order'       => 3,
                'status'           => 1,
            ],

            // 4. Web Designing
            [
                'slug'              => 'web-designing',
                'category_id'       => $catId,
                'title'             => 'Web Designing',
                'icon'              => 'assets/home/image/Icon-6.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-LY58K9U-1024x683.jpg',
                'short_desc'        => 'We craft modern, conversion-focused web designs that elevate your brand and move users toward action.',
                'overview'          => "We design websites that combine brand storytelling with conversion psychology. Every layout, font, and CTA is intentional — built to guide visitors from first scroll to final action.\n\nWho it is for: Brands, startups, and agencies that want a website that looks world-class and performs even better.\n\nWhy it matters: Good design isn't decoration — it's the silent salesperson your business deserves. Bad design quietly kills credibility and conversions.",
                'included_items'    => "UI/UX Design\nCustom Website Design\nLanding Page Design\nResponsive & Mobile-First Design\nDesign Systems\nRedesign & UX Audits",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A design team trained in both aesthetics and conversion with 100+ live websites across SaaS, e-commerce, and enterprise.',
                'why_choose_points' => json_encode([
                    ['title'=>'Aesthetics + Conversion', 'desc'=>'A design team trained in both aesthetics and conversion'],
                    ['title'=>'100+ Live Websites',      'desc'=>'Across SaaS, e-commerce, and enterprise'],
                    ['title'=>'Figma-First Workflow',    'desc'=>'Collaborative design reviews at every stage'],
                    ['title'=>'Accessibility Focus',     'desc'=>'Usability, load performance, and accessibility built in'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Brand & Audience Research','desc'=>'We learn your brand, audience, and competitors before sketching a single screen.'],
                    ['step'=>'02','title'=>'Wireframes & UX Flow',     'desc'=>'Low-fidelity wireframes that focus on layout, hierarchy, and journey first.'],
                    ['step'=>'03','title'=>'Visual Design',            'desc'=>'Pixel-perfect mockups with typography, colour, and component design locked in.'],
                    ['step'=>'04','title'=>'Prototyping & Feedback',   'desc'=>'Interactive prototypes you can click through and test before any code is written.'],
                    ['step'=>'05','title'=>'Design Handoff',           'desc'=>'Clean, developer-ready files in Figma with a fully documented design system.'],
                    ['step'=>'06','title'=>'Launch Support',           'desc'=>'We collaborate with developers to make sure the final build matches the vision.'],
                ]),
                'benefits'          => json_encode([
                    'A premium brand image that builds instant trust',
                    'Higher engagement, lower bounce rates',
                    'Conversion-focused layouts that lift inquiries and sales',
                    'A design system that scales across new pages and campaigns',
                    'A clear competitive edge in saturated markets',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Do you offer custom design or templates?', 'a'=>'Every project is custom-designed around your brand. We never reuse templates.'],
                    ['q'=>'Can you redesign my current website?',     'a'=>'Yes. We handle full redesigns, brand refreshes, and partial revamps.'],
                    ['q'=>'Do you also provide development?',         'a'=>'Yes. We can hand off to your dev team or build the website ourselves.'],
                    ['q'=>'How many design revisions do I get?',      'a'=>'We include structured revision rounds at every stage to make sure the design lands perfectly.'],
                    ['q'=>'What design tools do you use?',            'a'=>'We primarily work in Figma, with full design systems and component libraries.'],
                    ['q'=>'How long does a design project take?',     'a'=>'Most projects take 2-5 weeks depending on scope and feedback cycles.'],
                ]),
                'cta_headline'     => "Let's Design A Website That Earns Its Place On The Web.",
                'cta_paragraph'    => "Premium design isn't a luxury — it's how serious brands stand out and win. Let's craft yours.",
                'cta_button'       => 'Start Your Design Project',
                'meta_title'       => 'Professional Web Design Services | Design That Converts',
                'meta_description' => 'Premium web design that blends brand identity with conversion psychology. Modern, mobile-first, and built to drive action.',
                'sort_order'       => 4,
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

        echo "Development category and 4 services seeded/updated successfully.\n";
    }
}
