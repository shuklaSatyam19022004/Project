<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ChatbotWebSupportServicesSeeder extends Seeder
{
    public function run()
    {
        // ── Chatbot Development Category ─────────────────────────────────────
        $chatbot = $this->db->table('service_categories')->where('slug','chatbot-development')->get()->getRowArray();
        if (!$chatbot) {
            $this->db->table('service_categories')->insert(['name'=>'Chatbot Development','slug'=>'chatbot-development','sort_order'=>5,'status'=>1]);
            $chatbotId = $this->db->insertID();
        } else {
            $chatbotId = $chatbot['id'];
        }

        // ── Web Support Category ─────────────────────────────────────────────
        $webSupport = $this->db->table('service_categories')->where('slug','web-support')->get()->getRowArray();
        if (!$webSupport) {
            $this->db->table('service_categories')->insert(['name'=>'Web Support','slug'=>'web-support','sort_order'=>6,'status'=>1]);
            $webSupportId = $this->db->insertID();
        } else {
            $webSupportId = $webSupport['id'];
        }

        $services = [

            // 15. Chatbot Development
            [
                'slug'              => 'chatbot-development',
                'category_id'       => $chatbotId,
                'title'             => 'Chatbot Development',
                'icon'              => 'assets/home/image/Icon-3.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-ALTECKG.jpg',
                'short_desc'        => 'Custom AI chatbots built to capture leads, automate support, and deliver instant answers — across your website, WhatsApp, and beyond.',
                'overview'          => "We build AI-powered chatbots that don't just answer questions — they qualify leads, close support tickets, and lift revenue while your team sleeps. Trained on your data, integrated with your stack, and built to scale.\n\nWho it is for: D2C brands, SaaS companies, service businesses, and enterprises that want to automate customer interactions intelligently.\n\nWhy it matters: Customers expect instant answers 24/7. A smart chatbot lowers support costs, lifts conversion, and ensures no inquiry is ever missed.",
                'included_items'    => "AI Chatbot Development\nLead Generation Bots\nCustomer Support Bots\nWhatsApp Business Bots\nMulti-Channel Deployment\nAnalytics & Optimisation",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Deep expertise in GPT-based and custom AI chatbots with multi-channel deployment and conversion-focused conversation design.',
                'why_choose_points' => json_encode([
                    ['title'=>'GPT & AI Expertise',        'desc'=>'Deep expertise in GPT-based and custom AI chatbots'],
                    ['title'=>'Multi-Channel Deployment',  'desc'=>'Web, WhatsApp, Messenger, Instagram, and Telegram'],
                    ['title'=>'CRM Integrations',          'desc'=>'HubSpot, Salesforce, Zoho, and custom CRMs built in'],
                    ['title'=>'Privacy-Aware',             'desc'=>'Compliant data handling throughout'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Use Case Discovery',    'desc'=>'We map your customer journey and pinpoint the highest-impact use cases.'],
                    ['step'=>'02','title'=>'Conversation Design',   'desc'=>'We design conversation flows that guide users to outcomes — not loops.'],
                    ['step'=>'03','title'=>'AI Training',           'desc'=>'We train the bot on your data, FAQs, products, and brand voice.'],
                    ['step'=>'04','title'=>'Integration',           'desc'=>'Seamless integrations with your CRM, helpdesk, calendar, and payment tools.'],
                    ['step'=>'05','title'=>'Testing & Launch',      'desc'=>'Real-world testing across edge cases, then a phased rollout.'],
                    ['step'=>'06','title'=>'Optimisation & Scale',  'desc'=>'Ongoing tuning based on real conversations, conversions, and feedback.'],
                ]),
                'benefits'          => json_encode([
                    '24/7 customer engagement without growing your team',
                    'Higher lead capture rates from instant responses',
                    'Lower support costs through tier-1 automation',
                    'Better customer experience and faster resolutions',
                    'A scalable AI layer that grows with your business',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'What AI models do you use?',                     'a'=>"We use leading models including OpenAI's GPT, Anthropic's Claude, and custom fine-tuned LLMs depending on your needs."],
                    ['q'=>'Can the chatbot integrate with my CRM?',         'a'=>'Yes. We integrate with HubSpot, Salesforce, Zoho, custom CRMs, and any system with an API.'],
                    ['q'=>'Can it understand multiple languages?',          'a'=>'Yes. Our chatbots support multilingual conversations out of the box.'],
                    ['q'=>'Will the chatbot replace my support team?',      'a'=>'No. It handles repetitive tier-1 queries so your team can focus on complex, high-value issues.'],
                    ['q'=>"Can I update the chatbot's knowledge base?",     'a'=>'Yes. We deliver an admin dashboard for easy content updates.'],
                    ['q'=>'Will my data stay private?',                     'a'=>'Yes. We follow strict data privacy and compliance standards.'],
                ]),
                'cta_headline'     => 'Let AI Handle Conversations While You Scale The Business.',
                'cta_paragraph'    => "Stop losing leads to slow responses and overwhelmed inboxes. Let's build a smart AI chatbot that works for you 24/7.",
                'cta_button'       => 'Schedule A Free Demo',
                'meta_title'       => 'AI Chatbot Development Services | Automate Support, Capture Leads',
                'meta_description' => 'Custom AI chatbots for sales, support, and lead generation. Built on modern AI models and integrated across your channels.',
                'sort_order'       => 1,
                'status'           => 1,
            ],

            // 16. Website Security
            [
                'slug'              => 'website-security',
                'category_id'       => $webSupportId,
                'title'             => 'Website Security',
                'icon'              => 'assets/home/image/Icon-8.png',
                'banner_image'      => 'assets/home/image/young-people-working-in-the-grunge-office-V55NNM4-1024x683.jpg',
                'short_desc'        => 'Proactive monitoring, hardening, and malware protection that keeps your website safe, fast, and trusted by Google and your customers.',
                'overview'          => "We protect your website from malware, hackers, downtime, and data breaches with proactive security audits, hardening, and 24/7 monitoring. Every layer of your stack — from the server to the CMS — is secured by design.\n\nWho it is for: E-commerce stores, SaaS companies, agencies, and businesses that can't afford downtime, data loss, or reputational damage.\n\nWhy it matters: A single security breach can wipe out years of trust, traffic, and revenue. Most hacks happen quietly — until it's too late.",
                'included_items'    => "Security Audits\nMalware Removal\nWebsite Hardening\n24/7 Monitoring\nFirewall & DDoS Protection\nBackup & Recovery",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A security-first team with 24/7 monitoring, rapid incident response, and proactive hardening — not just reactive fixes.',
                'why_choose_points' => json_encode([
                    ['title'=>'Security-First Team',       'desc'=>'Cross-platform expertise across every stack'],
                    ['title'=>'24/7 Monitoring',           'desc'=>'Rapid incident response around the clock'],
                    ['title'=>'Proactive Hardening',       'desc'=>'Not just reactive fixes — prevention first'],
                    ['title'=>'Recovery Guarantee',        'desc'=>'Full backup and rollback support included'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Security Audit',           'desc'=>'A full audit of your site, server, and stack to expose every vulnerability.'],
                    ['step'=>'02','title'=>'Threat Assessment',        'desc'=>'We rank risks by severity and impact, with a clear remediation plan.'],
                    ['step'=>'03','title'=>'Hardening & Cleanup',      'desc'=>'We remove malware, patch vulnerabilities, and harden every layer.'],
                    ['step'=>'04','title'=>'Firewall & Monitoring Setup','desc'=>'WAF, DDoS protection, and 24/7 uptime and intrusion monitoring.'],
                    ['step'=>'05','title'=>'Backup System',            'desc'=>'Automated, encrypted backups with tested recovery workflows.'],
                    ['step'=>'06','title'=>'Ongoing Protection',       'desc'=>'Continuous monitoring, patching, and incident response.'],
                ]),
                'benefits'          => json_encode([
                    'Zero unplanned downtime from security incidents',
                    'Stronger customer trust and brand reputation',
                    'Higher SEO trust signals (Google penalises insecure sites)',
                    'Faster, more stable site performance',
                    'Peace of mind from 24/7 monitoring',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Will you fix a hacked website?',                     'a'=>'Yes. We handle full malware cleanup, blacklist removal, and post-incident hardening.'],
                    ['q'=>'Do you support WordPress, Shopify, and custom sites?','a'=>'Yes. We support every major CMS, e-commerce platform, and custom stack.'],
                    ['q'=>'How often do you back up the website?',              'a'=>'Daily by default, with real-time backups available for high-traffic sites.'],
                    ['q'=>'Will security slow down my website?',                'a'=>'No. Done right, security improves performance through caching, CDNs, and clean code.'],
                    ['q'=>'Do you provide SSL setup?',                          'a'=>'Yes. SSL setup and renewal are included in every plan.'],
                    ['q'=>'What happens if my site gets hacked while under your protection?','a'=>'We restore your site immediately at no additional cost.'],
                ]),
                'cta_headline'     => "Don't Wait For A Breach To Take Security Seriously.",
                'cta_paragraph'    => "A single attack can wipe out years of work. Let's lock your website down before that ever happens.",
                'cta_button'       => 'Get A Free Security Scan',
                'meta_title'       => 'Website Security Services | Protect Your Site, Data, And Customers',
                'meta_description' => 'End-to-end website security services — malware removal, hardening, monitoring, and recovery. Protect your business 24/7.',
                'sort_order'       => 1,
                'status'           => 1,
            ],

            // 17. Domain Registration
            [
                'slug'              => 'domain-registration',
                'category_id'       => $webSupportId,
                'title'             => 'Domain Registration',
                'icon'              => 'assets/home/image/Icon-5.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-YK9CA3B.jpg',
                'short_desc'        => 'Fast, secure domain registration with full management, privacy protection, and DNS support — built for serious brands.',
                'overview'          => "We help you secure the right domain, manage your DNS, and protect your brand identity online — across .com, .in, .io, .ai, and 500+ extensions.\n\nWho it is for: Startups, businesses, agencies, and enterprises serious about owning and protecting their digital brand.\n\nWhy it matters: Your domain is the foundation of your online identity. The wrong choice, expired renewal, or weak security can cost you customers, rankings, and trust.",
                'included_items'    => "Domain Search & Registration\nBulk & Premium Domains\nDomain Transfer\nWHOIS Privacy Protection\nDNS Management\nRenewal Management",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Trusted ICANN-accredited registration partners with transparent pricing and free WHOIS privacy on every domain.',
                'why_choose_points' => json_encode([
                    ['title'=>'ICANN-Accredited Partners', 'desc'=>'Trusted registration with full compliance'],
                    ['title'=>'Transparent Pricing',       'desc'=>'No hidden renewal hikes ever'],
                    ['title'=>'Free WHOIS Privacy',        'desc'=>'Domain lock included on every domain'],
                    ['title'=>'Full DNS Control',          'desc'=>'Email and hosting management from one dashboard'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Brand & Keyword Analysis', 'desc'=>'We help shortlist domains aligned with your brand, SEO, and audience.'],
                    ['step'=>'02','title'=>'Availability Check',       'desc'=>'We check availability across primary, ccTLD, and premium extensions.'],
                    ['step'=>'03','title'=>'Registration',             'desc'=>'Secure, instant registration with full ownership in your name.'],
                    ['step'=>'04','title'=>'DNS & Email Setup',        'desc'=>'DNS records configured for hosting, email, and subdomains.'],
                    ['step'=>'05','title'=>'Privacy & Security Setup', 'desc'=>'WHOIS privacy, domain lock, and 2FA security enabled by default.'],
                    ['step'=>'06','title'=>'Ongoing Management',       'desc'=>'Auto-renewals, monitoring, and full support for any changes.'],
                ]),
                'benefits'          => json_encode([
                    "Full ownership of your brand's online identity",
                    'Strong protection against domain hijacking',
                    'Smoother DNS, email, and hosting management',
                    'Reliable auto-renewals — never lose a domain again',
                    'Long-term brand security across every extension',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Which domain extensions can I register?',  'a'=>'.com, .in, .io, .ai, .co, .org, .net, and 500+ other extensions.'],
                    ['q'=>'Can you transfer my existing domain?',     'a'=>'Yes. We handle full domain transfers with zero downtime.'],
                    ['q'=>'Will my information stay private?',        'a'=>'Yes. Free WHOIS privacy is included with every domain.'],
                    ['q'=>'Can I register multiple domains?',         'a'=>'Yes. We support bulk registration and management.'],
                    ['q'=>'Do you handle DNS and email setup?',       'a'=>'Yes. Full DNS management and email setup are included.'],
                    ['q'=>'What if I forget to renew?',               'a'=>'We proactively monitor renewals and offer auto-renewal to prevent loss.'],
                ]),
                'cta_headline'     => 'Own Your Brand. Own Your Domain.',
                'cta_paragraph'    => "A great domain is your brand's foundation online. Let's secure yours — quickly, safely, and for the long run.",
                'cta_button'       => 'Find My Domain',
                'meta_title'       => 'Domain Registration Services | Secure Your Brand Online',
                'meta_description' => 'Secure, affordable domain registration services with full management, privacy protection, and renewal support.',
                'sort_order'       => 2,
                'status'           => 1,
            ],

            // 18. Web Hosting
            [
                'slug'              => 'web-hosting',
                'category_id'       => $webSupportId,
                'title'             => 'Web Hosting',
                'icon'              => 'assets/home/image/Icon-7.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-LY58K9U-1024x683.jpg',
                'short_desc'        => 'Fully managed hosting on enterprise-grade infrastructure — built for fast websites, growing businesses, and zero downtime.',
                'overview'          => "We provide fully managed web hosting on enterprise-grade cloud infrastructure with built-in security, performance, and 24/7 support — so your website stays fast, safe, and online.\n\nWho it is for: Businesses, e-commerce stores, agencies, and enterprises that can't afford slow load times, downtime, or hosting headaches.\n\nWhy it matters: Hosting silently impacts your speed, SEO, and conversion rates. Cheap, shared hosting costs you far more in lost revenue than it saves.",
                'included_items'    => "Managed Cloud Hosting\nVPS Hosting\nDedicated Hosting\nE-commerce Hosting\nWordPress Hosting\nBackup & Disaster Recovery",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Enterprise-grade infrastructure with 99.99% uptime, fully managed hosting, and 24/7 expert support from real engineers.',
                'why_choose_points' => json_encode([
                    ['title'=>'99.99% Uptime',             'desc'=>'Enterprise-grade infrastructure guaranteed'],
                    ['title'=>'Fully Managed',             'desc'=>'You focus on business, we handle servers'],
                    ['title'=>'24/7 Expert Support',       'desc'=>'Real engineers, not chatbots'],
                    ['title'=>'Free Migrations',           'desc'=>'Zero downtime migrations from any provider'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Needs Assessment',         'desc'=>'We evaluate your traffic, stack, and performance goals.'],
                    ['step'=>'02','title'=>'Plan Recommendation',      'desc'=>'A hosting plan matched to your traffic, budget, and growth roadmap.'],
                    ['step'=>'03','title'=>'Setup & Migration',        'desc'=>'We migrate your site with zero downtime and optimised configuration.'],
                    ['step'=>'04','title'=>'Performance Optimisation', 'desc'=>'Caching, CDN, image optimisation, and database tuning out of the box.'],
                    ['step'=>'05','title'=>'Security & Monitoring',    'desc'=>'Firewalls, malware scanning, and 24/7 uptime monitoring.'],
                    ['step'=>'06','title'=>'Ongoing Management',       'desc'=>'Server updates, security patches, and proactive performance tuning.'],
                ]),
                'benefits'          => json_encode([
                    'Lightning-fast website load speeds',
                    'Higher conversion rates from faster pages',
                    'Better SEO from improved Core Web Vitals',
                    'Zero downtime during traffic spikes',
                    'A reliable hosting partner that scales with you',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Do you migrate websites for free?',                  'a'=>'Yes. We handle full migrations from any provider with zero downtime.'],
                    ['q'=>'What kind of uptime do you guarantee?',              'a'=>'We guarantee 99.99% uptime backed by our enterprise infrastructure.'],
                    ['q'=>'Is hosting suitable for high-traffic e-commerce?',   'a'=>'Yes. We have dedicated stacks optimised for Shopify, WooCommerce, and Magento.'],
                    ['q'=>'Do you support managed WordPress hosting?',          'a'=>'Yes. Speed and security-optimised WordPress hosting is included.'],
                    ['q'=>'Do you offer backups?',                              'a'=>'Yes. Daily automated backups with geo-redundant storage.'],
                    ['q'=>'Is support available 24/7?',                        'a'=>'Yes. Round-the-clock support from real engineers.'],
                ]),
                'cta_headline'     => "Hosting Shouldn't Be A Headache.",
                'cta_paragraph'    => "Let's move your site to managed hosting that's fast, secure, and supported by real humans — 24/7.",
                'cta_button'       => 'Migrate To Managed Hosting',
                'meta_title'       => 'Managed Web Hosting Services | Fast, Secure, And Always Online',
                'meta_description' => 'Managed web hosting built for speed, security, and uptime. Cloud, VPS, and dedicated hosting with 24/7 expert support.',
                'sort_order'       => 3,
                'status'           => 1,
            ],

            // 19. SSL Certificate
            [
                'slug'              => 'ssl-certificate',
                'category_id'       => $webSupportId,
                'title'             => 'SSL Certificate',
                'icon'              => 'assets/home/image/Icon-2.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg',
                'short_desc'        => 'Secure your website, lift SEO rankings, and protect customer data with enterprise-grade SSL — installed, renewed, and managed for you.',
                'overview'          => "We provide, install, and manage SSL certificates that secure every page of your website, lift Google trust signals, and protect every byte of customer data in transit.\n\nWho it is for: Any business with a website — from personal portfolios to enterprise platforms, and every e-commerce store in between.\n\nWhy it matters: Browsers now flag non-HTTPS sites as \"not secure.\" That single warning silently destroys trust, conversions, and SEO rankings.",
                'included_items'    => "Domain Validation (DV) SSL\nOrganisation Validation (OV) SSL\nExtended Validation (EV) SSL\nWildcard SSL\nMulti-Domain (SAN) SSL\nInstallation & Renewal",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Globally trusted Certificate Authorities with hands-off management — issuance, installation, and renewal all handled for you.',
                'why_choose_points' => json_encode([
                    ['title'=>'Trusted CAs',               'desc'=>'Sectigo, DigiCert, GeoTrust, and more'],
                    ['title'=>'Hands-Off Management',      'desc'=>'Issuance, installation, renewal — all handled'],
                    ['title'=>'Multi-Domain Support',      'desc'=>'Wildcard and SAN certificates available'],
                    ['title'=>'Transparent Pricing',       'desc'=>'No hidden fees ever'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'SSL Needs Assessment',  'desc'=>'We evaluate your domain structure, traffic, and trust requirements.'],
                    ['step'=>'02','title'=>'Certificate Selection', 'desc'=>'We recommend the right SSL type — DV, OV, EV, Wildcard, or SAN.'],
                    ['step'=>'03','title'=>'Issuance',              'desc'=>'We issue your SSL from a globally trusted Certificate Authority.'],
                    ['step'=>'04','title'=>'Installation',          'desc'=>'We install and configure SSL across your domain and subdomains.'],
                    ['step'=>'05','title'=>'HTTPS Enforcement',     'desc'=>'We enforce HTTPS sitewide and fix mixed-content errors.'],
                    ['step'=>'06','title'=>'Renewal & Monitoring',  'desc'=>'We monitor expiry dates and renew proactively — no expired SSLs, ever.'],
                ]),
                'benefits'          => json_encode([
                    'A secure, trusted "https://" padlock on every page',
                    'Higher trust and conversion rates from customers',
                    'Better SEO rankings (Google rewards HTTPS sites)',
                    'Stronger data protection across forms and payments',
                    'Compliance with PCI, GDPR, and modern security standards',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Which SSL certificate is right for me?',             'a'=>'It depends on your business type — DV for small sites, OV for businesses, EV for enterprises.'],
                    ['q'=>'How long does SSL installation take?',               'a'=>'Most installations complete within a few hours after verification.'],
                    ['q'=>'Do you handle SSL renewal?',                         'a'=>'Yes. We monitor expiry dates and renew proactively to prevent any downtime.'],
                    ['q'=>'Can one SSL cover multiple domains or subdomains?',  'a'=>'Yes. Wildcard SSLs cover unlimited subdomains, and SAN SSLs cover multiple domains.'],
                    ['q'=>'Will SSL slow down my website?',                     'a'=>'No. Modern SSL paired with HTTP/2 and HTTP/3 can actually improve performance.'],
                    ['q'=>'Will SSL improve my SEO?',                          'a'=>'Yes. Google uses HTTPS as a positive ranking signal.'],
                ]),
                'cta_headline'     => '"Don\'t Let "Not Secure" Cost You Customers.',
                'cta_paragraph'    => "A trusted SSL certificate is the simplest, highest-ROI security upgrade your website will ever get. Let's set yours up today.",
                'cta_button'       => 'Secure My Website',
                'meta_title'       => 'SSL Certificate Services | Secure Your Website And Customers',
                'meta_description' => "Affordable SSL certificate installation, renewal, and management. Build trust, lift SEO, and protect your customers' data.",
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

        echo "Chatbot Development (1) and Web Support (4) categories with 5 services seeded/updated successfully.\n";
    }
}
