<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Shared Home Page CMS defaults and sanitization helpers.
 * Used by both the public site (`application/`) and admin panel (`acquimer_admin/`).
 */
if (!function_exists('am_sc_home_defaults')) {
    function am_sc_home_defaults()
    {
        return array(
            'seo' => array(
                'meta_title'       => 'AcquiMerge® — Buy, Sell or Invest in Businesses',
                'meta_description' => 'A confidential marketplace connecting business owners, acquirers, strategic merger partners, and investors across diverse industries.',
            ),
            'hero' => array(
                'enabled'             => 1,
                'eyebrow'             => 'Mergers • Acquisitions • Investments',
                'title'               => "Buy, Sell or Invest\nin Businesses",
                'subtitle'            => 'A confidential marketplace connecting business owners, acquirers, strategic merger partners, and investors across diverse industries.',
                'primary_btn_text'    => 'Explore Opportunities',
                'primary_btn_url'     => '#businessesForSale',
                'secondary_btn_text'  => 'List Your Business',
                'secondary_btn_url'   => 'sellerpanel',
                'floating_card_label' => 'Live Marketplace',
                'bg_image'            => '',
                'bg_color'            => '',
                'trust_items'         => array(
                    array('icon' => 'fa-solid fa-circle-check', 'text' => 'Verified Sellers'),
                    array('icon' => 'fa-solid fa-lock', 'text' => 'Confidential Listings'),
                    array('icon' => 'fa-solid fa-file-shield', 'text' => 'Structured Deal Docs'),
                ),
            ),
            'search' => array(
                'enabled'              => 1,
                'tab_all'              => 'All Opportunities',
                'tab_acq'              => 'Acquisition',
                'tab_mrg'              => 'Merger',
                'tab_inv'              => 'Investment',
                'keyword_placeholder'  => 'Keyword, business or industry',
                'location_placeholder' => 'Location (Any)',
                'button_text'          => 'Search',
            ),
            'stats' => array(
                'enabled'     => 1,
                'label_opps'  => 'Business Opportunities',
                'label_users' => 'Registered Investors & Users',
                'label_deals' => 'Active & Closed Deals',
                'label_cats'  => 'Industry Verticals',
            ),
            'industries' => array(
                'enabled'  => 1,
                'heading'  => 'Browse Opportunities by Industry',
                'subtitle' => 'Explore curated deals across all {count} active industry verticals',
            ),
            'deals_acq' => array(
                'enabled'        => 1,
                'tag'            => 'Acquisitions',
                'heading'        => 'Businesses for Sale',
                'subtitle'       => 'Discover established businesses and acquisition opportunities.',
                'view_all_text'  => 'View All',
                'view_all_url'   => 'Welcome/pagelisting/1',
                'promo_tag'      => 'For Sellers',
                'promo_heading'  => 'Ready to Sell Your Business?',
                'promo_text'     => 'Connect confidentially with vetted acquirers looking for established businesses in your sector.',
                'promo_btn_text' => 'List Your Business',
                'promo_btn_url'  => 'sellerpanel',
            ),
            'deals_mrg' => array(
                'enabled'        => 1,
                'tag'            => 'Strategic Mergers',
                'heading'        => 'Merger Opportunities',
                'subtitle'       => 'Find strategic merger partners and build stronger, scalable businesses.',
                'view_all_text'  => 'View All',
                'view_all_url'   => 'Welcome/pagelisting/2',
                'empty_heading'  => 'No Active Merger Proposals',
                'empty_text'     => 'Submit your company to connect with strategic merger partners.',
                'empty_btn_text' => 'Propose a Merger',
                'empty_btn_url'  => 'sellerpanel',
            ),
            'deals_inv' => array(
                'enabled'        => 1,
                'tag'            => 'Equity & Growth',
                'heading'        => 'Investment Opportunities',
                'subtitle'       => 'Explore promising equity and growth capital opportunities across emerging sectors.',
                'view_all_text'  => 'View All',
                'view_all_url'   => 'Welcome/pagelisting/3',
                'promo_tag'      => 'Capital Raising',
                'promo_heading'  => 'Have an Investment Opportunity?',
                'promo_text'     => 'Connect directly with registered investors and institutional buyers seeking high-potential growth businesses and equity partnerships.',
                'promo_btn_text' => 'List Your Investment Opportunity',
                'promo_btn_url'  => 'sellerpanel',
            ),
            'how_it_works' => array(
                'enabled'  => 1,
                'heading'  => 'How AcquiMerge Works',
                'subtitle' => 'A structured four-step workflow designed for confidentiality and clarity',
                'steps'    => array(
                    array('title' => 'List Your Business', 'description' => 'Submit business details, financials, and deal goals through your private Seller Portal.'),
                    array('title' => 'Verify Your Opportunity', 'description' => 'Our team reviews submitted records and approves qualified listings before going live.'),
                    array('title' => 'Connect With Buyers', 'description' => 'Engage interested buyers, merger partners, or investors under structured oversight.'),
                    array('title' => 'Complete Your Transaction', 'description' => 'Manage agreements, financial closure, and asset handover inside one workspace.'),
                ),
            ),
            'why_choose' => array(
                'enabled'  => 1,
                'heading'  => 'Why Choose AcquiMerge',
                'subtitle' => 'Built for serious business owners, corporate buyers, and investors',
                'items'    => array(
                    array('icon' => 'fa-solid fa-layer-group', 'title' => 'More Deal Choices', 'description' => 'Curated acquisitions, mergers, and equity opportunities across diverse verticals.'),
                    array('icon' => 'fa-solid fa-bolt', 'title' => 'Streamlined Closing', 'description' => 'Structured agreements, payment tracking, and closure milestones in one portal.'),
                    array('icon' => 'fa-solid fa-globe', 'title' => 'Cross-Industry Reach', 'description' => 'From IT & SaaS to manufacturing, healthcare, education, and retail.'),
                    array('icon' => 'fa-solid fa-shield-halved', 'title' => 'Confidential Process', 'description' => 'Controlled document access and admin-approved onboarding for every member.'),
                ),
            ),
            'trust_band' => array(
                'enabled'  => 1,
                'eyebrow'  => 'Trust & Governance',
                'heading'  => 'A More Trusted Way to Discover Opportunities',
                'subtitle' => 'Every listing and account moves through structured administrative checks.',
                'bg_color' => '',
                'items'    => array(
                    array('icon' => 'fa-solid fa-user-check', 'title' => 'Account Verification', 'description' => 'Email OTP verification and manual admin approval before portal activation.'),
                    array('icon' => 'fa-solid fa-clipboard-check', 'title' => 'Listing Review', 'description' => 'Proposals are reviewed by the AcquiMerge team prior to public visibility.'),
                    array('icon' => 'fa-solid fa-lock', 'title' => 'Confidential Handling', 'description' => 'Sensitive documents are uploaded directly inside secured user workspaces.'),
                    array('icon' => 'fa-solid fa-file-signature', 'title' => 'Structured Agreements', 'description' => 'Digital assignment, agreement uploads, and counter-sign tracking built in.'),
                ),
            ),
            'referral' => array(
                'enabled'      => 1,
                'eyebrow'      => 'Partner Referral Programme',
                'heading'      => 'Build Your Income With AcquiMerge',
                'description'  => 'Introduce buyers, sellers, or business owners to AcquiMerge and earn <strong style="color:#D8AD63;">20%</strong> commission on qualifying deposits from referred clients.',
                'btn_text'     => 'Get Started',
                'btn_url'      => 'contactus',
                'bg_color'     => '',
                'banner_image' => '',
            ),
            'partner_network' => array(
                'enabled'  => 1,
                'heading'  => 'Advisory & Partner Network',
                'subtitle' => 'Connecting business leaders, advisors, and investment stakeholders across India',
                'items'    => array(
                    array('icon' => 'fa-solid fa-briefcase', 'color' => 'var(--am-gold-dark)', 'title' => 'M&A Advisors', 'description' => 'Independent dealmakers supporting valuations, structuring, and buyer outreach.'),
                    array('icon' => 'fa-solid fa-building-columns', 'color' => 'var(--am-teal)', 'title' => 'Corporate Acquirers', 'description' => 'Growing enterprises seeking bolt-on acquisitions and strategic market entry.'),
                    array('icon' => 'fa-solid fa-chart-pie', 'color' => 'var(--am-blue)', 'title' => 'Private Investors', 'description' => 'Qualified investors evaluating equity opportunities across core growth sectors.'),
                ),
            ),
            'faqs' => array(
                'enabled'  => 1,
                'heading'  => 'Frequently Asked Questions',
                'subtitle' => 'Clear answers on listing, verification, and closing deals on AcquiMerge',
                'items'    => array(
                    array('q' => 'How do I list my business on AcquiMerge?', 'a' => 'Register as a Seller, verify your email via OTP, and wait for account approval. Inside your Seller Portal, add your business profile, upload supporting documents, and publish your acquisition, merger, or investment proposal.'),
                    array('q' => 'How are accounts and opportunities verified?', 'a' => 'All newly registered members complete email OTP verification and remain inactive until approved by the AcquiMerge administration team. Submitted listings are reviewed before appearing live on the marketplace.'),
                    array('q' => 'How do buyers contact sellers?', 'a' => 'Buyers can express interest directly from any Opportunity Details page. Interested inquiries appear inside the Seller Portal where bids, assignments, and next-step agreements are managed centrally.'),
                    array('q' => 'What types of businesses can be listed?', 'a' => 'AcquiMerge supports opportunities across IT Companies, Manufacturing, Finance, Real Estate, Engineering, Health Care, Biotech, Education, Retail, and related industries.'),
                    array('q' => 'How do investment opportunities work?', 'a' => 'Founders seeking equity or strategic capital can list under Investment Opportunities. Prospective investors browse available deals, review high-level metrics, and submit inquiries through their Buyer Portal.'),
                    array('q' => 'How is confidentiality maintained?', 'a' => 'Sensitive business records and agreements are handled exclusively inside authenticated Seller and Buyer portals rather than exposed publicly, with controlled document upload and assignment workflows.'),
                ),
            ),
        );
    }
}

if (!function_exists('am_sc_merge_sections')) {
    function am_sc_merge_sections($defaults, $stored)
    {
        $merged = $defaults;
        if (!is_array($stored)) {
            return $merged;
        }
        foreach ($stored as $sec_key => $sec_val) {
            if (!isset($merged[$sec_key]) || !is_array($sec_val)) {
                continue;
            }
            foreach ($sec_val as $field => $val) {
                $merged[$sec_key][$field] = $val;
            }
        }
        return $merged;
    }
}

if (!function_exists('am_sc_contact_defaults')) {
    function am_sc_contact_defaults()
    {
        return array(
            'seo' => array(
                'meta_title'       => 'Contact Us — AcquiMerge®',
                'meta_description' => 'Get in touch with AcquiMerge LLP for business acquisitions, mergers, investments, and M&A advisory.',
            ),
            'header' => array(
                'eyebrow'     => "Let's Connect",
                'title'       => "Let's discuss your next opportunity.",
                'subtitle'    => '',
                'description' => "Whether you're exploring an acquisition, seeking investment opportunities, selling your business or looking for strategic advisory, our team is ready to assist.",
                'bg_image'    => '',
            ),
            'info' => array(
                'company_name'    => 'AcquiMerge LLP',
                'email_primary'   => 'info@acquimerge.com',
                'email_secondary' => 'info@acquimer.com',
                'phone_primary'   => '+91 90521 09435',
                'phone_secondary' => '+91 94932 29435',
                'address_short'   => 'AcquiMerge LLP, Surya Towers, 4th Floor, Opp. RTC Bus Stand, Thullur – 522237, AP, India',
                'address_full'    => 'Surya Towers, 4th Floor, Opposite RTC Bus Stand, Thullur – 522237, Guntur District, Andhra Pradesh, India',
                'additional_info' => '',
                'footer_tagline'  => 'AcquiMerge is a confidential marketplace connecting buyers, sellers, investors, and advisors for mergers, acquisitions, and strategic investments.',
                'hours'           => array(
                    array('day' => 'Monday – Friday', 'time' => '9:30 AM – 6:00 PM'),
                    array('day' => 'Saturday', 'time' => '10:00 AM – 2:00 PM'),
                    array('day' => 'Sunday', 'time' => 'Closed'),
                ),
            ),
            'form' => array(
                'enabled'              => 1,
                'heading'              => 'Send Us an Enquiry',
                'description'          => 'Tell us about your requirements and our team will get back to you.',
                'submit_text'          => 'Submit Enquiry',
                'success_message'      => 'Thank you for reaching out. Your enquiry has been submitted and our team will respond shortly.',
                'confidentiality_note' => 'All enquiries are treated confidentially.',
                'recipient_email'      => 'info@acquimer.com',
                'disabled_message'     => 'Online enquiries are temporarily unavailable. Please contact us directly by email or phone.',
            ),
            'map' => array(
                'enabled'        => 1,
                'heading'        => 'Office Location',
                'subtitle'       => 'Registered corporate office and meeting hours.',
                'location_query' => 'Opposite RTC Bus Stand, Thullur 522237, Guntur District, Andhra Pradesh, India',
                'embed_url'      => '',
            ),
            'social' => array(
                'facebook_url'  => '',
                'linkedin_url'  => 'https://www.linkedin.com/',
                'instagram_url' => '',
                'twitter_url'   => '',
                'youtube_url'   => '',
                'other_label'   => '',
                'other_url'     => '',
            ),
            'trust' => array(
                'enabled'  => 1,
                'heading'  => 'Your Next Business Opportunity Starts With a Conversation.',
                'subtitle' => 'A confidential marketplace built for serious buyers, sellers, investors, and advisors.',
                'items'    => array(
                    array('icon' => 'fa-solid fa-lock', 'title' => 'Confidential Enquiries', 'description' => 'Every enquiry and supporting document is handled discreetly by the AcquiMerge team.'),
                    array('icon' => 'fa-solid fa-briefcase', 'title' => 'Experienced Advisory', 'description' => 'Dedicated support for mergers, acquisitions, business exits, and strategic investments.'),
                    array('icon' => 'fa-solid fa-handshake', 'title' => 'Strategic Business Connections', 'description' => 'Connecting qualified buyers, sellers, investors, and advisors on a single marketplace.'),
                ),
            ),
        );
    }
}

if (!function_exists('am_sc_safe_map_embed')) {
    function am_sc_safe_map_embed($url)
    {
        $u = trim((string)$url);
        if ($u === '') {
            return '';
        }
        if (preg_match('#^https://(www\.google\.com/maps|maps\.google\.com/)#i', $u)) {
            return $u;
        }
        return '';
    }
}

if (!function_exists('am_sc_load_contact')) {
    function am_sc_load_contact($ci)
    {
        static $cached = null;
        if ($cached !== null) {
            return $cached;
        }
        $defaults = am_sc_contact_defaults();
        $stored = array();
        if (is_object($ci) && isset($ci->db) && $ci->db->table_exists('site_content')) {
            $rows = $ci->db
                ->select('section_key, content_json')
                ->from('site_content')
                ->where('page_key', 'contact')
                ->get()
                ->result_array();
            foreach ($rows as $row) {
                $dec = json_decode((string)$row['content_json'], true);
                if (is_array($dec)) {
                    $stored[$row['section_key']] = $dec;
                }
            }
        }
        $cached = am_sc_merge_sections($defaults, $stored);
        return $cached;
    }
}

if (!function_exists('am_sc_safe_url')) {
    function am_sc_safe_url($url, $fallback = '#')
    {
        $u = trim((string)$url);
        if ($u === '') {
            return $fallback;
        }
        if (preg_match('/^(javascript|data|vbscript):/i', $u)) {
            return $fallback;
        }
        if (strpos($u, '#') === 0 || preg_match('/^(https?:\/\/|mailto:|tel:|\/)/i', $u)) {
            return $u;
        }
        return function_exists('base_url') ? base_url($u) : $u;
    }
}

if (!function_exists('am_sc_safe_color')) {
    function am_sc_safe_color($color, $fallback = '')
    {
        $c = trim((string)$color);
        if ($c === '') {
            return $fallback;
        }
        if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $c)) {
            return $c;
        }
        return $fallback;
    }
}

if (!function_exists('am_sc_safe_icon')) {
    function am_sc_safe_icon($icon, $fallback = 'fa-solid fa-circle-check')
    {
        $i = trim((string)$icon);
        if ($i !== '' && preg_match('/^[a-z0-9\-\s]+$/i', $i)) {
            return $i;
        }
        return $fallback;
    }
}

if (!function_exists('am_sc_sanitize_richtext')) {
    function am_sc_sanitize_richtext($html)
    {
        $html = (string)$html;
        // Strip script/style/iframe/object/embed tags and contents
        $html = preg_replace('#<(script|style|iframe|object|embed|svg|form|input|button)[^>]*>.*?</\1>#is', '', $html);
        $html = preg_replace('#<(script|style|iframe|object|embed|svg|form|input|button)[^>]*/?>#is', '', $html);
        // Allow only safe formatting tags
        $html = strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><a><span>');
        // Remove event handler attributes (on*) and style expressions
        $html = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        // Neutralize javascript: / data: / vbscript: hrefs
        $html = preg_replace_callback('/href\s*=\s*(["\'])(.*?)\1/i', function ($m) {
            $href = trim($m[2]);
            if (preg_match('/^(javascript|data|vbscript):/i', $href)) {
                return 'href="#"';
            }
            return 'href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '"';
        }, $html);
        // Only allow safe color/font-weight inline styles
        $html = preg_replace_callback('/style\s*=\s*(["\'])(.*?)\1/i', function ($m) {
            $kept = array();
            foreach (explode(';', $m[2]) as $decl) {
                $parts = explode(':', $decl, 2);
                if (count($parts) !== 2) continue;
                $prop = strtolower(trim($parts[0]));
                $val  = trim($parts[1]);
                if ($prop === 'color' && preg_match('/^(#[0-9a-fA-F]{3,6}|var\(--[a-z0-9\-]+\))$/', $val)) {
                    $kept[] = "color:{$val}";
                } elseif ($prop === 'font-weight' && preg_match('/^(normal|bold|600|700)$/', $val)) {
                    $kept[] = "font-weight:{$val}";
                }
            }
            return !empty($kept) ? 'style="' . implode(';', $kept) . '"' : '';
        }, $html);

        return trim($html);
    }
}

if (!function_exists('am_sc_media_url')) {
    function am_sc_media_url($filename)
    {
        $f = basename(trim((string)$filename));
        if ($f === '') {
            return '';
        }
        $root = defined('FCPATH') ? rtrim(FCPATH, '/\\') : '';
        // If running inside acquimer_admin/
        if ($root !== '' && is_file($root . '/upload/channels/' . $f)) {
            return base_url('upload/channels/' . rawurlencode($f));
        }
        // If running from main site root, check acquimer_admin/upload/channels/
        if ($root !== '' && is_file($root . '/acquimer_admin/upload/channels/' . $f)) {
            return base_url('acquimer_admin/upload/channels/' . rawurlencode($f));
        }
        // If running inside acquimer_admin/, also check parent upload/channels/
        if ($root !== '' && is_file(dirname($root) . '/upload/channels/' . $f)) {
            return '/upload/channels/' . rawurlencode($f);
        }
        return '';
    }
}
