<?php
/**
 * Site Configuration, Content Data & Validation Helpers
 * Space Digital - Social Media Marketing Agency
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    $savePath = session_save_path();
    if ($savePath === '' || !is_writable($savePath)) {
        session_save_path(sys_get_temp_dir());
    }
    @session_start();
}

define('SITE_NAME', 'SPACE DIGITAL');
define('SITE_TAGLINE', 'Social Media Marketing Agency');
define('SITE_TITLE_DEFAULT', 'Space Digital | Social Media Marketing Agency in Sri Lanka');
define('SITE_META_DESC', 'Space Digital supports businesses with social media management, content creation, graphic design, video editing, branding, and digital advertising services.');
define('SITE_URL', 'https://spacedigital.lk');
define('LOGO_PATH', 'assets/images/space-digital-logo.jpg');

// Official Contact Information
define('AGENCY_OWNER', 'W.A.N Anjana');
define('AGENCY_ADDRESS', 'No.7A Temples Road, Mount Lavinia');
define('AGENCY_EMAIL', 'spacedigitallk@gmail.com');
define('WHATSAPP_NUMBER_INTL', '94783077777');
define('WHATSAPP_DISPLAY', '+94 78 307 7777');
define('WHATSAPP_LOCAL', '0783077777');
define('HOTLINE_LOCAL', '0712770070');
define('HOTLINE_TEL', '+94712770070');

define('PHONE_NUMBERS', [
    ['label' => 'WhatsApp', 'display' => '078 307 7777', 'tel' => '+94783077777', 'is_whatsapp' => true],
    ['label' => 'Hotline',  'display' => '071 277 0070', 'tel' => '+94712770070', 'is_whatsapp' => false],
    ['label' => 'Mobile',   'display' => '076 729 3535', 'tel' => '+94767293535', 'is_whatsapp' => false],
    ['label' => 'Support',  'display' => '+94 (78) 299 6592', 'tel' => '+94782996592', 'is_whatsapp' => true],
]);

define('SOCIAL_LINKS', [
    'facebook'  => 'https://www.facebook.com/share/1AL3SuxDkR/?mibextid=wwXIfr',
    'instagram' => 'https://www.instagram.com/space_digital.lk?avpt=MXhycXU1aGM0b3IzYQ%3D%3D&utm_source=qr',
    'whatsapp'  => 'https://wa.me/' . WHATSAPP_NUMBER_INTL,
    'tiktok'    => 'https://www.tiktok.com/',
    'youtube'   => 'https://www.youtube.com/',
]);

/**
 * Generates a WhatsApp deep link with a pre-filled UTF-8 encoded message.
 */
function buildWhatsAppUrl(string $message = ''): string
{
    $base = 'https://wa.me/' . WHATSAPP_NUMBER_INTL;
    if (trim($message) === '') {
        return $base;
    }
    return $base . '?text=' . rawurlencode($message);
}

/**
 * HTML-escape helper.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * CSRF Token helpers.
 */
function getCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Server-side Inquiry Validation
 * Returns ['valid' => bool, 'errors' => array, 'data' => array]
 */
function validateInquiryInput(array $input): array
{
    $errors = [];

    $name            = trim((string) ($input['name'] ?? ''));
    $businessName    = trim((string) ($input['business_name'] ?? ''));
    $phone           = trim((string) ($input['phone'] ?? ''));
    $email           = trim((string) ($input['email'] ?? ''));
    $socialLink      = trim((string) ($input['social_link'] ?? ''));
    $serviceInterest = trim((string) ($input['service_interest'] ?? ''));
    $platforms       = trim((string) ($input['platforms'] ?? ''));
    $planType        = trim((string) ($input['plan_type'] ?? 'Custom Inquiry'));
    $message         = trim((string) ($input['message'] ?? ''));

    // Name validation
    if ($name === '') {
        $errors['name'] = 'Please enter your full name.';
    } elseif (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
        $errors['name'] = 'Name must be between 2 and 120 characters.';
    } elseif (!preg_match('/^[\p{L}\s.\'-]+$/u', $name)) {
        $errors['name'] = 'Name may only contain letters, spaces, dots, and hyphens.';
    }

    // Business name validation (optional, but validate length if provided)
    if ($businessName !== '' && (mb_strlen($businessName) < 2 || mb_strlen($businessName) > 150)) {
        $errors['business_name'] = 'Business name must be between 2 and 150 characters.';
    }

    // Phone / WhatsApp number validation
    $cleanPhone = preg_replace('/[\s\-().]/', '', $phone);
    if ($phone === '') {
        $errors['phone'] = 'Please enter your phone or WhatsApp number.';
    } elseif (!preg_match('/^\+?[0-9]{9,15}$/', $cleanPhone)) {
        $errors['phone'] = 'Enter a valid phone or WhatsApp number (e.g., 0783077777 or +94783077777).';
    }

    // Email validation
    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 160) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Social media link validation (optional)
    if ($socialLink !== '') {
        if (!preg_match('#^https?://#i', $socialLink)) {
            $socialLink = 'https://' . $socialLink;
        }
        if (!filter_var($socialLink, FILTER_VALIDATE_URL) || mb_strlen($socialLink) > 255) {
            $errors['social_link'] = 'Please enter a valid social media page or profile URL.';
        }
    }

    // Service interest validation
    $validServices = array_column(getAgencyServices(), 'title');
    $validServices[] = 'Monthly Package / Retainer';
    $validServices[] = 'Custom / Multiple Services';
    if ($serviceInterest === '') {
        $errors['service_interest'] = 'Please select the service you are interested in.';
    } elseif (!in_array($serviceInterest, $validServices, true)) {
        $errors['service_interest'] = 'Please select a valid service option.';
    }

    // Message validation
    if ($message === '') {
        $errors['message'] = 'Please tell us about your business and requirements.';
    } elseif (mb_strlen($message) < 10) {
        $errors['message'] = 'Message must be at least 10 characters so we can assist you properly.';
    } elseif (mb_strlen($message) > 2000) {
        $errors['message'] = 'Message cannot exceed 2000 characters.';
    }

    return [
        'valid'  => empty($errors),
        'errors' => $errors,
        'data'   => [
            'name'             => $name,
            'business_name'    => $businessName,
            'phone'            => $phone,
            'email'            => $email,
            'social_link'      => $socialLink,
            'service_interest' => $serviceInterest,
            'platforms'        => $platforms,
            'plan_type'        => $planType !== '' ? $planType : 'Custom Inquiry',
            'message'          => $message,
        ],
    ];
}

/**
 * Formats an inquiry into a clean, structured WhatsApp message.
 */
function formatInquiryWhatsAppMessage(array $data): string
{
    $lines = [
        "🚀 *New Inquiry — Space Digital Website*",
        "",
        "👤 *Name:* " . $data['name'],
    ];
    if (!empty($data['business_name'])) {
        $lines[] = "🏢 *Business:* " . $data['business_name'];
    }
    $lines[] = "📱 *Phone / WhatsApp:* " . $data['phone'];
    $lines[] = "📧 *Email:* " . $data['email'];
    if (!empty($data['social_link'])) {
        $lines[] = "🔗 *Social Profile:* " . $data['social_link'];
    }
    $lines[] = "🎯 *Service Interested:* " . $data['service_interest'];
    if (!empty($data['plan_type']) && $data['plan_type'] !== 'Custom Inquiry') {
        $lines[] = "📦 *Plan Type:* " . $data['plan_type'];
    }
    if (!empty($data['platforms'])) {
        $lines[] = "🌐 *Platforms:* " . $data['platforms'];
    }
    $lines[] = "";
    $lines[] = "💬 *Message:*";
    $lines[] = $data['message'];

    return implode("\n", $lines);
}

/**
 * Official Agency Services Data
 */
function getAgencyServices(): array
{
    return [
        [
            'id'      => '01',
            'slug'    => 'social-media-management',
            'title'   => 'Social Media Management',
            'icon'    => 'orbit',
            'summary' => 'Keep your social channels active and consistent with planned content and professional page support.',
            'features' => [
                'Monthly content planning',
                'Post and story scheduling',
                'Caption and hashtag writing',
                'Page and profile management',
                'Community and message monitoring, where included in the selected plan',
            ],
            'note' => null,
        ],
        [
            'id'      => '02',
            'slug'    => 'social-media-content-creation',
            'title'   => 'Social Media Content Creation',
            'icon'    => 'layers',
            'summary' => 'Create content that presents your business clearly and professionally.',
            'features' => [
                'Promotional artwork and graphics',
                'Reels and short-form video editing',
                'Product and service promotions',
                'Campaign and seasonal content',
                'Captions and calls to action',
            ],
            'note' => null,
        ],
        [
            'id'      => '03',
            'slug'    => 'digital-advertising-support',
            'title'   => 'Digital Advertising Support',
            'icon'    => 'target',
            'summary' => 'Promote selected products, services, or offers through social media advertising.',
            'features' => [
                'Campaign planning and setup',
                'Audience and placement selection',
                'Ad creative preparation',
                'Campaign monitoring',
                'Performance summaries',
            ],
            'note' => 'Advertising costs and service fees are quoted separately where applicable.',
        ],
        [
            'id'      => '04',
            'slug'    => 'branding-and-design',
            'title'   => 'Branding and Design',
            'icon'    => 'pen',
            'summary' => 'Give your business a consistent look across digital and print materials.',
            'features' => [
                'Logo design',
                'Business cards',
                'Social media covers and profile graphics',
                'Price lists and promotional posters',
                'Branded templates and marketing materials',
            ],
            'note' => null,
        ],
        [
            'id'      => '05',
            'slug'    => 'video-editing',
            'title'   => 'Video Editing',
            'icon'    => 'film',
            'summary' => 'Turn your footage and ideas into clear, engaging social media videos.',
            'features' => [
                'Reels and short-form edits',
                'Promotional video editing',
                'Text, captions, and subtitles',
                'Basic colour and sound adjustments',
                'Format versions for selected platforms',
            ],
            'note' => null,
        ],
        [
            'id'      => '06',
            'slug'    => 'social-media-strategy',
            'title'   => 'Social Media Strategy',
            'icon'    => 'compass',
            'summary' => 'Get a clearer plan for what to post, where to post, and how to communicate with your audience.',
            'features' => [
                'Platform recommendations',
                'Content themes and campaign ideas',
                'Posting guidance',
                'Brand communication support',
                'Review of existing social media pages',
            ],
            'note' => null,
        ],
    ];
}

/**
 * Supported Platforms
 */
function getSupportedPlatforms(): array
{
    return [
        ['name' => 'Facebook',  'tag' => 'Pages & Ads'],
        ['name' => 'Instagram', 'tag' => 'Reels & Grid'],
        ['name' => 'TikTok',    'tag' => 'Short Video'],
        ['name' => 'YouTube',   'tag' => 'Shorts & Channels'],
        ['name' => 'WhatsApp',  'tag' => 'Business & Broadcast'],
        ['name' => 'Threads',   'tag' => 'Conversations'],
        ['name' => 'X',         'tag' => 'Updates & Reach'],
    ];
}

/**
 * Why Choose Space Digital
 */
function getWhyChooseUs(): array
{
    return [
        [
            'num'   => '01',
            'title' => 'Creative support',
            'desc'  => 'Content and designs prepared for your brand.',
        ],
        [
            'num'   => '02',
            'title' => 'Clear communication',
            'desc'  => 'We explain the scope, timeline, and costs before work begins.',
        ],
        [
            'num'   => '03',
            'title' => 'Flexible options',
            'desc'  => 'Select services that suit your business needs.',
        ],
        [
            'num'   => '04',
            'title' => 'Platform-aware planning',
            'desc'  => 'Content is prepared with the intended platform in mind.',
        ],
        [
            'num'   => '05',
            'title' => 'Ongoing support',
            'desc'  => 'Get assistance throughout the agreed service period.',
        ],
    ];
}

/**
 * How It Works Steps
 */
function getHowItWorks(): array
{
    return [
        [
            'step'  => '01',
            'title' => 'Tell us about your business',
            'desc'  => 'Share your business details, goals, platforms, and the services you need.',
        ],
        [
            'step'  => '02',
            'title' => 'Choose a service',
            'desc'  => 'We’ll recommend a suitable option and confirm what is included.',
        ],
        [
            'step'  => '03',
            'title' => 'Approve the plan and quotation',
            'desc'  => 'Review the scope, timeline, and price before confirming your order.',
        ],
        [
            'step'  => '04',
            'title' => 'Share the required materials',
            'desc'  => 'Send your logo, photos, videos, brand details, and account links as needed.',
        ],
        [
            'step'  => '05',
            'title' => 'We begin the work',
            'desc'  => 'Our team prepares and delivers the agreed content or service.',
        ],
        [
            'step'  => '06',
            'title' => 'Review and receive your delivery',
            'desc'  => 'You’ll receive the completed work or updates according to the agreed schedule.',
        ],
    ];
}

/**
 * Official FAQs
 */
function getAgencyFaqs(): array
{
    return [
        [
            'q' => 'How do I get a price?',
            'a' => 'Send us the platforms you use and the services you need. We’ll share the relevant price or prepare a quotation.',
        ],
        [
            'q' => 'What information should I send?',
            'a' => 'Usually, we need your business name, service details, logo, social media links, preferred style, and any photos or videos you want us to use.',
        ],
        [
            'q' => 'Do you create the content?',
            'a' => 'Yes. Content creation is available depending on the service or package selected. We’ll confirm the deliverables before starting.',
        ],
        [
            'q' => 'How long does delivery take?',
            'a' => 'Delivery time depends on the type and quantity of work. We’ll confirm the expected timeline when your order is approved.',
        ],
        [
            'q' => 'Can I request changes?',
            'a' => 'Revision terms vary by service. The number of included revisions and any additional charges should be confirmed in your quotation.',
        ],
        [
            'q' => 'Do you need to share my account password?',
            'a' => 'Only provide the access needed for the agreed work. We’ll explain the access requirements before starting. Never send passwords through public forms or social media comments.',
        ],
        [
            'q' => 'Do you run paid advertisements?',
            'a' => 'Advertising support is available. The advertising budget and agency service fee should be confirmed separately before the campaign begins.',
        ],
        [
            'q' => 'Do you guarantee a particular number of followers, sales, or views?',
            'a' => 'Results vary by audience, platform, content, budget, and other factors. We don’t promise specific sales or reach outcomes.',
        ],
        [
            'q' => 'How can I place an order?',
            'a' => 'Contact Space Digital with your requirements. We’ll confirm the service, price, timeline, and payment instructions before proceeding.',
        ],
    ];
}
