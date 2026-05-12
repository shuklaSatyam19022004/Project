<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MarketingServicesSeeder extends Seeder
{
    public function run()
    {
        // Category
        $exists = $this->db->table('service_categories')->where('slug','marketing')->get()->getRowArray();
        if (!$exists) {
            $this->db->table('service_categories')->insert(['name'=>'Marketing','slug'=>'marketing','sort_order'=>2,'status'=>1]);
            $catId = $this->db->insertID();
        } else {
            $catId = $exists['id'];
        }

        $services = [

            // 5. SEO
            [
                'slug'              => 'seo',
                'category_id'       => $catId,
                'title'             => 'SEO',
                'icon'              => 'assets/home/image/Icon-5.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-ALTECKG.jpg',
                'short_desc'        => 'We engineer search visibility into your brand — with technical SEO, on-page optimisation, and content that ranks and converts.',
                'overview'          => "We don't sell vague SEO promises. We engineer search visibility through technical fixes, content built around real search intent, and authority that compounds over time.\n\nWho it is for: Brands, e-commerce stores, and B2B businesses serious about turning organic search into a long-term growth channel.\n\nWhy it matters: Organic search is still the highest-intent, highest-ROI marketing channel. Done right, it pays for itself for years.",
                'included_items'    => "Technical SEO\nOn-Page SEO\nContent SEO\nLocal SEO\nLink Building\nReporting & Analytics",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'An SEO team with proven case studies, technical depth, and white-hat strategies that compound over time.',
                'why_choose_points' => json_encode([
                    ['title'=>'Proven Case Studies',       'desc'=>'Across industries with measurable results'],
                    ['title'=>'Technical Depth',           'desc'=>'We touch site code, not just blog posts'],
                    ['title'=>'White-Hat Only',            'desc'=>'Strategies that will never get penalised'],
                    ['title'=>'Transparent Reporting',     'desc'=>'Clear ROI metrics every month'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'SEO Audit',                 'desc'=>'A full technical, on-page, and competitive audit to expose every opportunity.'],
                    ['step'=>'02','title'=>'Keyword & Intent Research', 'desc'=>'We map keywords to funnel stages — not just search volume.'],
                    ['step'=>'03','title'=>'Strategy Roadmap',          'desc'=>'A 90-day plan with clear deliverables, KPIs, and projected outcomes.'],
                    ['step'=>'04','title'=>'Execution',                 'desc'=>'Technical fixes, content creation, on-page work, and authority building — all in motion.'],
                    ['step'=>'05','title'=>'Tracking & Reporting',      'desc'=>'Weekly progress, monthly reporting, and full transparency into what\'s moving.'],
                    ['step'=>'06','title'=>'Continuous Optimisation',   'desc'=>'SEO is never finished — we iterate, test, and refine every month.'],
                ]),
                'benefits'          => json_encode([
                    'Higher rankings for high-intent keywords',
                    'Sustained, compounding organic traffic',
                    'Lower CAC compared to paid channels',
                    'Stronger domain authority and brand visibility',
                    'A defensible long-term growth channel',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'How long until I see SEO results?',          'a'=>'Most clients see meaningful traction in 3-6 months, with compounding growth from month six onward.'],
                    ['q'=>'Do you guarantee #1 rankings?',              'a'=>'No reputable agency does. We guarantee strategy, execution, and transparent reporting.'],
                    ['q'=>'Do you handle content writing too?',         'a'=>'Yes. We have an in-house team of SEO-trained writers and editors.'],
                    ['q'=>'Can you fix Google penalties?',              'a'=>'Yes. We handle penalty recovery and link clean-ups.'],
                    ['q'=>'Do you provide local and international SEO?','a'=>'Yes. We cover local SEO, multi-location SEO, and multi-country/multi-language SEO.'],
                    ['q'=>'Will you share monthly reports?',            'a'=>'Yes. Detailed, jargon-free reports every month with rankings, traffic, and conversions.'],
                ]),
                'cta_headline'     => "Let's Make Google Send You Customers.",
                'cta_paragraph'    => "SEO done right is the most cost-efficient growth channel in your stack. Let's build yours into one.",
                'cta_button'       => 'Claim My Free Audit',
                'meta_title'       => 'SEO Services | Rank Higher, Get Found, Drive Revenue',
                'meta_description' => 'Strategic SEO services that lift rankings, traffic, and revenue. Technical SEO, on-page, content, and link building — all under one roof.',
                'sort_order'       => 1,
                'status'           => 1,
            ],

            // 6. SMO
            [
                'slug'              => 'smo',
                'category_id'       => $catId,
                'title'             => 'SMO',
                'icon'              => 'assets/home/image/Icon-7.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-YK9CA3B.jpg',
                'short_desc'        => 'We turn your social profiles into discovery engines — with strategy, content, and optimisation that grows real audiences and real revenue.',
                'overview'          => "Social Media Optimization is more than scheduling posts. We turn your profiles into branded sales channels with clear positioning, content systems, and audience growth strategies.\n\nWho it is for: Brands, founders, and businesses that want social media to drive real business outcomes — not just vanity metrics.\n\nWhy it matters: Your social profiles are often your audience's first impression. A weak presence costs you trust, attention, and revenue.",
                'included_items'    => "Profile Optimisation\nContent Strategy\nContent Creation\nHashtag & Audience Research\nCommunity Management\nPerformance Reporting",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A social team that lives on every major platform daily with a focus on conversion, not just followers.',
                'why_choose_points' => json_encode([
                    ['title'=>'Platform Experts',          'desc'=>'A social team that lives on every major platform daily'],
                    ['title'=>'Conversion Focus',          'desc'=>'We focus on business outcomes, not vanity metrics'],
                    ['title'=>'In-House Creators',         'desc'=>'Editors and strategists all under one roof'],
                    ['title'=>'Transparent Reporting',     'desc'=>'Content tied directly to business outcomes'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Brand & Audience Research','desc'=>'We define your voice, audience, and competitive landscape.'],
                    ['step'=>'02','title'=>'Platform Strategy',        'desc'=>'A custom strategy for every platform — Instagram, LinkedIn, X, YouTube, and beyond.'],
                    ['step'=>'03','title'=>'Profile Optimisation',     'desc'=>'Refined bios, banners, links, and visual identity across all your social channels.'],
                    ['step'=>'04','title'=>'Content Production',       'desc'=>'Reels, carousels, posts, and short-form video produced in monthly batches.'],
                    ['step'=>'05','title'=>'Posting & Engagement',     'desc'=>'Consistent posting, real engagement, and active community management.'],
                    ['step'=>'06','title'=>'Analytics & Optimisation', 'desc'=>'Monthly performance reviews and continuous refinement based on what\'s working.'],
                ]),
                'benefits'          => json_encode([
                    'A stronger, more memorable brand presence',
                    'Sustained organic reach and follower growth',
                    'Higher engagement that converts to inquiries',
                    'A trusted social proof layer that supports paid campaigns',
                    'A scalable content engine that runs every month',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Which platforms do you cover?',              'a'=>'Instagram, LinkedIn, Facebook, X, YouTube, TikTok, and Pinterest — based on where your audience lives.'],
                    ['q'=>'Do you produce video and reels?',            'a'=>'Yes. Our in-house team produces short-form video, reels, and full video edits.'],
                    ['q'=>'Can SMO replace paid social ads?',           'a'=>'No, but a strong organic presence makes paid ads far more efficient and trusted.'],
                    ['q'=>'Do you write captions and post copy?',       'a'=>'Yes. All copy is written by our team and approved by you before publishing.'],
                    ['q'=>'How many posts do you publish each month?',  'a'=>'Volume depends on your plan, but we typically publish 12-30 posts per month per platform.'],
                    ['q'=>'Will I get monthly reports?',                'a'=>'Yes. Detailed analytics, learnings, and next-month strategy every month.'],
                ]),
                'cta_headline'     => "Let's Turn Your Social Profiles Into A Sales Engine.",
                'cta_paragraph'    => "Social media is no longer optional. Let's build a presence that grows, engages, and converts every day.",
                'cta_button'       => 'Build My Social Strategy',
                'meta_title'       => 'Social Media Optimization Services | Build A Brand That Sells',
                'meta_description' => 'Strategic SMO services that turn social platforms into brand engines. Optimised profiles, content, and campaigns that grow real audiences.',
                'sort_order'       => 2,
                'status'           => 1,
            ],

            // 7. Digital Marketing
            [
                'slug'              => 'digital-marketing',
                'category_id'       => $catId,
                'title'             => 'Digital Marketing',
                'icon'              => 'assets/home/image/digital-marketing-icons-F4LJ4W8.png',
                'banner_image'      => 'assets/home/image/collaborative-process-of-multicultural-skilled-peo-5EHBQRG-1024x683.jpg',
                'short_desc'        => 'SEO, paid ads, social, email, and content — strategised, executed, and optimised under one roof to drive measurable growth.',
                'overview'          => "We run digital marketing as a system, not a checklist. SEO, paid media, social, and content all feed each other — and every campaign maps to revenue, not vanity metrics.\n\nWho it is for: Growth-stage startups, established brands, and enterprises that want a single team owning their entire digital growth strategy.\n\nWhy it matters: Disjointed marketing wastes budget. A unified strategy compounds — every channel makes the others stronger and more efficient.",
                'included_items'    => "Marketing Strategy\nSearch Engine Optimization\nPaid Advertising\nContent Marketing\nEmail Marketing & Automation\nConversion Rate Optimisation",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A team that owns strategy and execution with cross-channel expertise and an ROI-first mindset.',
                'why_choose_points' => json_encode([
                    ['title'=>'Strategy + Execution',      'desc'=>'We own both — not just slides'],
                    ['title'=>'Cross-Channel Expertise',   'desc'=>'Every channel under one roof'],
                    ['title'=>'ROI-First Mindset',         'desc'=>'Revenue-linked KPIs on every campaign'],
                    ['title'=>'Long-Term Partnership',     'desc'=>'Focused on compounding growth'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Business Audit',         'desc'=>'A deep dive into your funnel, channels, and current marketing performance.'],
                    ['step'=>'02','title'=>'Strategy & Roadmap',     'desc'=>'A clear 90-day growth roadmap with channels, KPIs, and budgets.'],
                    ['step'=>'03','title'=>'Campaign Setup',         'desc'=>'Channels, tracking, creatives, and copy all set up for measurable launch.'],
                    ['step'=>'04','title'=>'Execution',              'desc'=>'Daily execution across every active channel — SEO, ads, social, email.'],
                    ['step'=>'05','title'=>'Tracking & Reporting',   'desc'=>'Clear dashboards and weekly check-ins on what\'s working and what\'s not.'],
                    ['step'=>'06','title'=>'Optimisation & Scale',   'desc'=>'We double down on winners, kill underperformers, and continuously scale ROI.'],
                ]),
                'benefits'          => json_encode([
                    'Higher revenue from existing traffic',
                    'Lower customer acquisition costs across channels',
                    'A measurable, predictable growth engine',
                    'Better brand visibility and recall',
                    'A single accountable team for your entire funnel',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Do you handle strategy or just execution?',      'a'=>'Both. We start with strategy, then execute every channel ourselves.'],
                    ['q'=>'How quickly will I see results?',                'a'=>'Paid channels deliver in weeks. SEO and content compound over months. We\'ll set expectations clearly from day one.'],
                    ['q'=>'Do you work with small businesses?',             'a'=>'Yes, as long as you\'re committed to a real growth budget and timeline.'],
                    ['q'=>'Can you replace my existing in-house team?',     'a'=>'We can fully replace, augment, or work alongside your in-house team — your call.'],
                    ['q'=>'What reporting will I get?',                     'a'=>'Custom dashboards, weekly updates, and detailed monthly performance reports.'],
                    ['q'=>'Do you sign performance contracts?',             'a'=>'We focus on transparent KPIs and outcomes. We\'re open to performance-aligned structures with the right fit.'],
                ]),
                'cta_headline'     => 'One Strategy. One Team. Compounding Growth.',
                'cta_paragraph'    => "Stop running channels in silos. Let's build a digital marketing engine where every channel feeds the next.",
                'cta_button'       => 'Book A Free Strategy Call',
                'meta_title'       => 'Digital Marketing Services | Full-Funnel Growth Strategy',
                'meta_description' => 'End-to-end digital marketing services that combine SEO, ads, social, and content into one growth engine. Strategy, execution, and ROI.',
                'sort_order'       => 3,
                'status'           => 1,
            ],

            // 8. Google Ads
            [
                'slug'              => 'google-ads',
                'category_id'       => $catId,
                'title'             => 'Google Ads',
                'icon'              => 'assets/home/image/Icon-8.png',
                'banner_image'      => 'assets/home/image/young-people-working-in-the-grunge-office-V55NNM4-1024x683.jpg',
                'short_desc'        => 'Strategic Google Ads management across Search, Display, Shopping, and YouTube — built to capture high-intent demand at scale.',
                'overview'          => "We run Google Ads as a revenue engine, not a spend report. Every campaign is built around intent, bid strategy, and conversion tracking — so every rupee is accountable.\n\nWho it is for: E-commerce brands, lead-gen businesses, SaaS companies, and service brands that need scalable, predictable customer acquisition.\n\nWhy it matters: Google Ads is one of the highest-intent channels available. Done poorly, it burns budget. Done right, it's a printing press.",
                'included_items'    => "Search Ads\nDisplay Ads\nShopping Ads\nYouTube Ads\nPerformance Max\nConversion Tracking & CRO",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'Google Ads certified specialists with a focus on revenue, CPA, and ROAS — not impressions.',
                'why_choose_points' => json_encode([
                    ['title'=>'Certified Specialists',     'desc'=>'Google Ads certified with multi-industry experience'],
                    ['title'=>'Revenue Focus',             'desc'=>'CPA and ROAS — not impressions'],
                    ['title'=>'Conversion Tracking',       'desc'=>'GA4, server-side, and offline tracking experts'],
                    ['title'=>'Zero Hidden Fees',          'desc'=>'Transparent budgets and clean reporting'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Account & Funnel Audit',  'desc'=>'We audit your existing account, landing pages, and conversion tracking.'],
                    ['step'=>'02','title'=>'Strategy & Forecasting',  'desc'=>'A clear campaign strategy with budget, channel split, and ROAS targets.'],
                    ['step'=>'03','title'=>'Campaign Build',          'desc'=>'Keyword research, ad copy, creatives, and conversion tracking — all built clean.'],
                    ['step'=>'04','title'=>'Launch & Optimisation',   'desc'=>'Daily bid management, creative testing, and audience optimisation.'],
                    ['step'=>'05','title'=>'Reporting & Insights',    'desc'=>'Weekly performance updates and clear monthly reporting on revenue and CPA.'],
                    ['step'=>'06','title'=>'Scale',                   'desc'=>'We scale what works, kill what doesn\'t, and continuously test new angles.'],
                ]),
                'benefits'          => json_encode([
                    'Lower cost-per-acquisition across campaigns',
                    'Higher return on ad spend (ROAS)',
                    'Predictable, scalable lead and revenue flow',
                    'Smarter remarketing and audience nurturing',
                    'A clear, measurable performance dashboard',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'What\'s the minimum ad budget you work with?','a'=>'We typically work best with brands spending Rs.50,000+/month on ads, but we\'ll be honest if it\'s not yet the right fit.'],
                    ['q'=>'How soon will I see results?',                'a'=>'Most accounts see meaningful improvements within 30-60 days of optimisation.'],
                    ['q'=>'Do you handle landing pages too?',            'a'=>'Yes. We optimise or build dedicated landing pages to lift conversion rates.'],
                    ['q'=>'Will I own my Google Ads account?',           'a'=>'Yes. Always. We manage your account — we don\'t lock you into ours.'],
                    ['q'=>'Can you fix a poorly performing account?',    'a'=>'Yes. Account audits and turnarounds are one of our specialities.'],
                    ['q'=>'How do you report performance?',              'a'=>'Weekly updates and a detailed monthly report with revenue, CPA, ROAS, and next steps.'],
                ]),
                'cta_headline'     => "Let's Make Every Click Pay For Itself.",
                'cta_paragraph'    => "Stop guessing with ad budgets. Let's run Google Ads as a revenue engine with clear ROI from day one.",
                'cta_button'       => 'Get A Free Account Audit',
                'meta_title'       => 'Google Ads Management Services | Lower CPA, Higher ROI',
                'meta_description' => 'Expert Google Ads management that lowers CPA and lifts ROAS. Search, Display, Shopping, and YouTube campaigns engineered for revenue.',
                'sort_order'       => 4,
                'status'           => 1,
            ],

            // 9. PPC Advertising
            [
                'slug'              => 'ppc-advertising',
                'category_id'       => $catId,
                'title'             => 'PPC Advertising',
                'icon'              => 'assets/home/image/Icon-2.png',
                'banner_image'      => 'assets/home/image/business-team-working-in-a-start-up-office-8ENVVX5-1024x683.jpg',
                'short_desc'        => 'From Google to Meta to LinkedIn — we run paid campaigns that capture demand, lower CPA, and scale ROI predictably.',
                'overview'          => "We run PPC as a discipline, not a button-press. Strategy, creatives, bidding, tracking, and landing pages — every layer of the funnel is optimised for revenue.\n\nWho it is for: D2C brands, B2B companies, SaaS, and service businesses that need scalable, accountable paid acquisition.\n\nWhy it matters: Most PPC accounts leak 30-50% of their budget on poor targeting, bad creatives, or broken tracking. We fix the leaks first, then scale.",
                'included_items'    => "Google Ads Management\nMeta Ads (Facebook & Instagram)\nLinkedIn Ads\nMicrosoft (Bing) Ads\nRemarketing & Retention Campaigns\nTracking & Attribution Setup",
                'why_choose_title'  => 'Why Choose Us',
                'why_choose_desc'   => 'A full-funnel PPC team with cross-platform expertise and a strict ROAS, CPA, and LTV focus.',
                'why_choose_points' => json_encode([
                    ['title'=>'Full-Funnel Team',           'desc'=>'Strategy, creatives, copy, tracking, and management'],
                    ['title'=>'Cross-Platform Expertise',   'desc'=>'Google, Meta, LinkedIn, Bing, TikTok'],
                    ['title'=>'ROAS & CPA Focus',           'desc'=>'Strict revenue-linked performance metrics'],
                    ['title'=>'In-House Creative Team',     'desc'=>'Fast iteration without agency delays'],
                ]),
                'how_we_work'       => json_encode([
                    ['step'=>'01','title'=>'Account Audit',              'desc'=>'We audit your accounts, tracking, and creative performance to expose every leak.'],
                    ['step'=>'02','title'=>'Strategy & Channel Mix',     'desc'=>'We pick the right channels, budgets, and goals for your offer and audience.'],
                    ['step'=>'03','title'=>'Creative & Copy Production', 'desc'=>'Static, video, and copy variations built specifically for each platform.'],
                    ['step'=>'04','title'=>'Campaign Launch',            'desc'=>'Clean builds, structured testing, and proper conversion tracking from day one.'],
                    ['step'=>'05','title'=>'Optimisation',               'desc'=>'Daily bid management, creative iteration, and audience refinement.'],
                    ['step'=>'06','title'=>'Scale',                      'desc'=>'We scale top performers across budgets, audiences, and new geographies.'],
                ]),
                'benefits'          => json_encode([
                    'Lower customer acquisition costs across every paid channel',
                    'Higher ROAS and predictable revenue from paid traffic',
                    "A creative pipeline that doesn't run out of fresh ad variations",
                    'Clean tracking and attribution you can trust',
                    'A clear, scalable paid acquisition engine',
                ]),
                'faq_items'         => json_encode([
                    ['q'=>'Which platforms do you specialise in?',       'a'=>'Google, Meta, LinkedIn, Bing, YouTube, and TikTok — based on your audience.'],
                    ['q'=>'Do you produce ad creatives?',                'a'=>'Yes. Our in-house team handles static, motion, and video creatives.'],
                    ['q'=>'How long until I see results?',               'a'=>'Most accounts see meaningful gains within the first 30-60 days.'],
                    ['q'=>'Do you work on retainer or performance?',     'a'=>'We offer transparent retainers and performance-aligned models depending on fit.'],
                    ['q'=>'Can you fix a broken ad account?',            'a'=>'Yes. Account turnarounds and creative refreshes are one of our specialities.'],
                    ['q'=>'Will I keep ownership of my accounts?',       'a'=>'Yes. You always own your ad accounts, pixels, and data.'],
                ]),
                'cta_headline'     => 'Make Every Ad Rupee Accountable.',
                'cta_paragraph'    => "Let's audit your accounts, plug the leaks, and turn paid media into a predictable growth channel.",
                'cta_button'       => 'Get A Free PPC Audit',
                'meta_title'       => 'PPC Advertising Services | High-Intent Paid Traffic, Higher ROI',
                'meta_description' => 'Full-funnel PPC management across Google, Meta, LinkedIn, and more. Strategy, creatives, and optimisation built to drive measurable ROI.',
                'sort_order'       => 5,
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

        echo "Marketing category and 5 services seeded/updated successfully.\n";
    }
}
