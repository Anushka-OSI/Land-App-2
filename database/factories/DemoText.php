<?php

namespace Database\Factories;

/**
 * Demo text in English / Sinhala / Tamil for the factories (Faker itself only writes English).
 * Templates use {d} for a district name and {n} for a number.
 * Used only for local / demo data – never for real content.
 */
class DemoText
{
    /** Districts with their Sinhala and Tamil names. */
    public const DISTRICTS = [
        ['en' => 'Colombo', 'si' => 'කොළඹ', 'ta' => 'கொழும்பு'],
        ['en' => 'Gampaha', 'si' => 'ගම්පහ', 'ta' => 'கம்பஹா'],
        ['en' => 'Kandy', 'si' => 'මහනුවර', 'ta' => 'கண்டி'],
        ['en' => 'Galle', 'si' => 'ගාල්ල', 'ta' => 'காலி'],
        ['en' => 'Matara', 'si' => 'මාතර', 'ta' => 'மாத்தறை'],
        ['en' => 'Kurunegala', 'si' => 'කුරුණෑගල', 'ta' => 'குருநாகல்'],
        ['en' => 'Anuradhapura', 'si' => 'අනුරාධපුරය', 'ta' => 'அநுராதபுரம்'],
        ['en' => 'Ratnapura', 'si' => 'රත්නපුර', 'ta' => 'இரத்தினபுரி'],
        ['en' => 'Badulla', 'si' => 'බදුල්ල', 'ta' => 'பதுளை'],
        ['en' => 'Jaffna', 'si' => 'යාපනය', 'ta' => 'யாழ்ப்பாணம்'],
    ];

    public const NEWS_TITLES = [
        ['en' => 'Title registration awareness programme held in {d}', 'si' => '{d} හි හිමිකම් ලියාපදිංචිය පිළිබඳ දැනුවත් කිරීමේ වැඩසටහනක් පැවැත්විණි', 'ta' => '{d} இல் உரித்துப் பதிவு விழிப்புணர்வு நிகழ்ச்சி நடைபெற்றது'],
        ['en' => '{n} title certificates issued in {d} district', 'si' => '{d} දිස්ත්‍රික්කයේ හිමිකම් සහතික {n} ක් නිකුත් කෙරිණි', 'ta' => '{d} மாவட்டத்தில் {n} உரித்துச் சான்றிதழ்கள் வழங்கப்பட்டன'],
        ['en' => 'Mobile service for land owners in {d}', 'si' => '{d} හි ඉඩම් හිමියන් සඳහා ජංගම සේවාවක්', 'ta' => '{d} இல் காணி உரிமையாளர்களுக்கான நடமாடும் சேவை'],
        ['en' => 'Progress review meeting of the {d} regional office', 'si' => '{d} ප්‍රාදේශීය කාර්යාලයේ ප්‍රගති සමාලෝචන රැස්වීම', 'ta' => '{d} பிராந்திய அலுவலகத்தின் முன்னேற்ற மீளாய்வுக் கூட்டம்'],
    ];

    public const NEWS_EXCERPT = [
        'en' => 'Officers of the Department met land owners and explained the Bimsaviya title registration process.',
        'si' => 'දෙපාර්තමේන්තුවේ නිලධාරීන් ඉඩම් හිමියන් හමු වී බිම්සවිය හිමිකම් ලියාපදිංචි ක්‍රියාවලිය පැහැදිලි කළහ.',
        'ta' => 'திணைக்கள அலுவலர்கள் காணி உரிமையாளர்களைச் சந்தித்து பிம்சவிய உரித்துப் பதிவுச் செயன்முறையை விளக்கினர்.',
    ];

    public const ANNOUNCEMENT_TITLES = [
        ['en' => 'Section 13 public inquiry – {d} district', 'si' => '13 වන වගන්තිය යටතේ මහජන විමර්ශනය – {d} දිස්ත්‍රික්කය', 'ta' => 'பிரிவு 13 இன் கீழ் பொது விசாரணை – {d} மாவட்டம்'],
        ['en' => 'Calling for title claims – {d} (Section 12)', 'si' => 'හිමිකම් ඉල්ලීම් කැඳවීම – {d} (12 වන වගන්තිය)', 'ta' => 'உரித்துக் கோரிக்கைகள் கோரல் – {d} (பிரிவு 12)'],
        ['en' => 'Gazette notice of title determinations – {d}', 'si' => 'හිමිකම් නිර්ණය පිළිබඳ ගැසට් නිවේදනය – {d}', 'ta' => 'உரித்துத் தீர்மானங்கள் தொடர்பான வர்த்தமானி அறிவித்தல் – {d}'],
    ];

    public const ANNOUNCEMENT_EXCERPT = [
        'en' => 'Land owners in the area are requested to be present with their documents on the stated dates.',
        'si' => 'ප්‍රදේශයේ ඉඩම් හිමියන් නියමිත දිනවල තම ලේඛන සමඟ පැමිණෙන ලෙස ඉල්ලා සිටිමු.',
        'ta' => 'பிரதேசத்திலுள்ள காணி உரிமையாளர்கள் குறிப்பிட்ட திகதிகளில் தமது ஆவணங்களுடன் சமுகமளிக்குமாறு கேட்டுக்கொள்ளப்படுகின்றனர்.',
    ];

    public const EVENT_TITLES = [
        ['en' => 'Bimsaviya mobile clinic – {d}', 'si' => 'බිම්සවිය ජංගම සායනය – {d}', 'ta' => 'பிம்சவிய நடமாடும் சேவை – {d}'],
        ['en' => 'Training workshop for survey officers – {d}', 'si' => 'මිනින්දෝරු නිලධාරීන් සඳහා පුහුණු වැඩමුළුව – {d}', 'ta' => 'நில அளவை அலுவலர்களுக்கான பயிற்சிப் பட்டறை – {d}'],
        ['en' => 'Title certificate award ceremony – {d}', 'si' => 'හිමිකම් සහතික ප්‍රදානෝත්සවය – {d}', 'ta' => 'உரித்துச் சான்றிதழ் வழங்கும் விழா – {d}'],
    ];

    public const EVENT_EXCERPT = [
        'en' => 'Land owners and officers took part in the programme organised by the Department.',
        'si' => 'දෙපාර්තමේන්තුව සංවිධානය කළ වැඩසටහනට ඉඩම් හිමියන් සහ නිලධාරීන් සහභාගී වූහ.',
        'ta' => 'திணைக்களம் ஏற்பாடு செய்த நிகழ்ச்சியில் காணி உரிமையாளர்களும் அலுவலர்களும் பங்கேற்றனர்.',
    ];

    /** Designations for the four homepage ministers, in display order. */
    public const DESIGNATIONS = [
        ['en' => 'Minister of Lands', 'si' => 'ඉඩම් අමාත්‍ය', 'ta' => 'காணி அமைச்சர்'],
        ['en' => 'Deputy Minister of Lands', 'si' => 'ඉඩම් නියෝජ්‍ය අමාත්‍ය', 'ta' => 'காணி பிரதி அமைச்சர்'],
        ['en' => 'Secretary, Ministry of Lands', 'si' => 'ලේකම්, ඉඩම් අමාත්‍යාංශය', 'ta' => 'செயலாளர், காணி அமைச்சு'],
        ['en' => 'Commissioner General of Title Settlement', 'si' => 'හිමිකම් නිරවුල් කිරීමේ කොමසාරිස් ජනරාල්', 'ta' => 'உரித்து நிர்ணய ஆணையாளர் நாயகம்'],
    ];

    /** Starter "Our Values" (About Us → Overview), in display order, with an icon from CoreValue::ICONS. */
    public const VALUES = [
        [
            'icon' => 'shield-check',
            'title' => ['en' => 'Integrity', 'si' => 'අවංකභාවය', 'ta' => 'நேர்மை'],
            'description' => [
                'en' => 'We act honestly, fairly and impartially in every title investigation and decision.',
                'si' => 'සෑම හිමිකම් විමර්ශනයකදීම සහ තීරණයකදීම අපි අවංකව, සාධාරණව සහ අපක්ෂපාතීව කටයුතු කරමු.',
                'ta' => 'ஒவ்வொரு உரித்து விசாரணையிலும் தீர்மானத்திலும் நாம் நேர்மையாகவும் நியாயமாகவும் பக்கச்சார்பின்றியும் செயற்படுகின்றோம்.',
            ],
        ],
        [
            'icon' => 'search',
            'title' => ['en' => 'Transparency', 'si' => 'විනිවිදභාවය', 'ta' => 'வெளிப்படைத்தன்மை'],
            'description' => [
                'en' => 'Our processes, notices and decisions are open and easy for the public to follow.',
                'si' => 'අපගේ ක්‍රියාවලි, නිවේදන සහ තීරණ විවෘත වන අතර මහජනතාවට පහසුවෙන් අවබෝධ කරගත හැකිය.',
                'ta' => 'எமது செயன்முறைகள், அறிவித்தல்கள் மற்றும் தீர்மானங்கள் வெளிப்படையானவை; பொதுமக்கள் எளிதில் பின்பற்றக்கூடியவை.',
            ],
        ],
        [
            'icon' => 'check-circle',
            'title' => ['en' => 'Accountability', 'si' => 'වගවීම', 'ta' => 'பொறுப்புக்கூறல்'],
            'description' => [
                'en' => 'We take responsibility for accurate records and timely service.',
                'si' => 'නිවැරදි වාර්තා සහ කාලෝචිත සේවාව සඳහා අපි වගකීම භාර ගනිමු.',
                'ta' => 'துல்லியமான பதிவுகளுக்கும் உரிய நேரத்திலான சேவைக்கும் நாம் பொறுப்பேற்கின்றோம்.',
            ],
        ],
        [
            'icon' => 'user',
            'title' => ['en' => 'Citizen-Centred Service', 'si' => 'පුරවැසි කේන්ද්‍රීය සේවාව', 'ta' => 'பிரஜைகளை மையப்படுத்திய சேவை'],
            'description' => [
                'en' => 'We treat every land owner with respect and make our services easy to reach.',
                'si' => 'සෑම ඉඩම් හිමියෙකුටම ගෞරවයෙන් සලකන අතර අපගේ සේවා පහසුවෙන් ලබා ගත හැකි ලෙස සකසමු.',
                'ta' => 'ஒவ்வொரு காணி உரிமையாளரையும் மரியாதையுடன் நடத்தி, எமது சேவைகளை எளிதில் பெறக்கூடியதாக ஆக்குகின்றோம்.',
            ],
        ],
        [
            'icon' => 'users',
            'title' => ['en' => 'Teamwork', 'si' => 'කණ්ඩායම් හැඟීම', 'ta' => 'குழுப்பணி'],
            'description' => [
                'en' => 'The head office and regional offices work together as one team.',
                'si' => 'ප්‍රධාන කාර්යාලය සහ ප්‍රාදේශීය කාර්යාල එක් කණ්ඩායමක් ලෙස එක්ව කටයුතු කරයි.',
                'ta' => 'தலைமை அலுவலகமும் பிராந்திய அலுவலகங்களும் ஒரே அணியாக இணைந்து செயற்படுகின்றன.',
            ],
        ],
        [
            'icon' => 'clock',
            'title' => ['en' => 'Efficiency', 'si' => 'කාර්යක්ෂමතාව', 'ta' => 'செயற்திறன்'],
            'description' => [
                'en' => 'We use modern methods and digital systems to settle titles without delay.',
                'si' => 'ප්‍රමාදයකින් තොරව හිමිකම් නිරවුල් කිරීමට නවීන ක්‍රම සහ ඩිජිටල් පද්ධති භාවිත කරමු.',
                'ta' => 'தாமதமின்றி உரித்துகளைத் தீர்க்க நவீன முறைகளையும் டிஜிட்டல் முறைமைகளையும் பயன்படுத்துகின்றோம்.',
            ],
        ],
    ];

    /** Starter Downloads categories, in display order (icon / colour from DownloadCategory::ICONS / COLORS); `children` = sub-categories. */
    public const DOWNLOAD_CATEGORIES = [
        [
            'icon' => 'speakerphone', 'color' => 'amber',
            'title' => ['en' => 'Circulars', 'si' => 'චක්‍රලේඛ', 'ta' => 'சுற்றறிக்கைகள்'],
            'subtitle' => ['en' => 'Circulars and instructions issued by the Department', 'si' => 'දෙපාර්තමේන්තුව නිකුත් කළ චක්‍රලේඛ සහ උපදෙස්', 'ta' => 'திணைக்களம் வெளியிட்ட சுற்றறிக்கைகளும் அறிவுறுத்தல்களும்'],
        ],
        [
            'icon' => 'clipboard-check', 'color' => 'teal',
            'title' => ['en' => 'Formats', 'si' => 'ආකෘති පත්‍ර', 'ta' => 'படிவங்கள்'],
            'subtitle' => ['en' => 'Forms and formats for applications and services', 'si' => 'අයදුම්පත් සහ සේවා සඳහා ආකෘති පත්‍ර', 'ta' => 'விண்ணப்பங்கள் மற்றும் சேவைகளுக்கான படிவங்கள்'],
        ],
        [
            'icon' => 'document-text', 'color' => 'plum',
            'title' => ['en' => 'Annual Reports', 'si' => 'වාර්ෂික වාර්තා', 'ta' => 'வருடாந்த அறிக்கைகள்'],
            'subtitle' => ['en' => 'Yearly reports of the Department', 'si' => 'දෙපාර්තමේන්තුවේ වාර්ෂික වාර්තා', 'ta' => 'திணைக்களத்தின் வருடாந்த அறிக்கைகள்'],
        ],
        [
            'icon' => 'chart-bar', 'color' => 'slate',
            'title' => ['en' => 'Progress Reports', 'si' => 'ප්‍රගති වාර්තා', 'ta' => 'முன்னேற்ற அறிக்கைகள்'],
            'subtitle' => ['en' => 'Progress of the Department’s work and projects', 'si' => 'දෙපාර්තමේන්තුවේ කටයුතු සහ ව්‍යාපෘතිවල ප්‍රගතිය', 'ta' => 'திணைக்களத்தின் பணிகள் மற்றும் செயற்திட்டங்களின் முன்னேற்றம்'],
        ],
        [
            'icon' => 'cash', 'color' => 'terracotta',
            'title' => ['en' => 'Procurement', 'si' => 'ප්‍රසම්පාදන', 'ta' => 'கொள்முதல்'],
            'subtitle' => ['en' => 'Procurement notices, bids and awards', 'si' => 'ප්‍රසම්පාදන දැන්වීම්, ලංසු සහ ප්‍රදාන', 'ta' => 'கொள்முதல் அறிவித்தல்கள், விலைமனுக்கள் மற்றும் வழங்கல்கள்'],
        ],
        [
            'icon' => 'users', 'color' => 'leaf',
            'title' => ['en' => 'HR Management', 'si' => 'මානව සම්පත් කළමනාකරණය', 'ta' => 'மனிதவள முகாமைத்துவம்'],
            'subtitle' => ['en' => 'Staff training, achievements and plans', 'si' => 'කාර්ය මණ්ඩල පුහුණුව, ජයග්‍රහණ සහ සැලසුම්', 'ta' => 'பணியாளர் பயிற்சி, சாதனைகள் மற்றும் திட்டங்கள்'],
            // sub-categories: headings inside this card's document list
            'children' => [
                ['icon' => 'academic-cap', 'title' => ['en' => 'Training Plans', 'si' => 'පුහුණු සැලසුම්', 'ta' => 'பயிற்சித் திட்டங்கள்']],
                ['icon' => 'star', 'title' => ['en' => 'Achievements', 'si' => 'ජයග්‍රහණ', 'ta' => 'சாதனைகள்']],
                ['icon' => 'chart-bar', 'title' => ['en' => 'Progress Plans', 'si' => 'ප්‍රගති සැලසුම්', 'ta' => 'முன்னேற்றத் திட்டங்கள்']],
                ['icon' => 'cash', 'title' => ['en' => 'Procurement Plans', 'si' => 'ප්‍රසම්පාදන සැලසුම්', 'ta' => 'கொள்முதல் திட்டங்கள்']],
            ],
        ],
    ];

    /** Footer "Related Government Organizations" (demo – check the addresses before going live). */
    public const RELATED_LINKS = [
        ['url' => 'https://www.survey.gov.lk', 'name' => ['en' => 'Survey Department of Sri Lanka', 'si' => 'ශ්‍රී ලංකා මිනින්දෝරු දෙපාර්තමේන්තුව', 'ta' => 'இலங்கை நில அளவைத் திணைக்களம்']],
        ['url' => 'https://www.landmin.gov.lk', 'name' => ['en' => 'Ministry of Land Development', 'si' => 'ඉඩම් සංවර්ධන අමාත්‍යාංශය', 'ta' => 'காணி அபிவிருத்தி அமைச்சு']],
        ['url' => 'https://www.agrimin.gov.lk', 'name' => ['en' => 'Ministry of Agriculture & Lands', 'si' => 'කෘෂිකර්ම හා ඉඩම් අමාත්‍යාංශය', 'ta' => 'விவசாய மற்றும் காணி அமைச்சு']],
    ];

    /** Demo document names ({d} district, {n} number). */
    public const DOWNLOAD_TITLES = [
        ['en' => 'Application for a Certificate of Title – {d}', 'si' => 'හිමිකම් සහතිකයක් සඳහා අයදුම්පත – {d}', 'ta' => 'உரித்துச் சான்றிதழுக்கான விண்ணப்பம் – {d}'],
        ['en' => 'Title claim form No. {n}', 'si' => 'හිමිකම් ඉල්ලීම් ආකෘති පත්‍රය අංක {n}', 'ta' => 'உரித்துக் கோரிக்கைப் படிவம் இல. {n}'],
        ['en' => 'Circular No. {n} – {d} regional office', 'si' => 'අංක {n} චක්‍රලේඛය – {d} ප්‍රාදේශීය කාර්යාලය', 'ta' => 'சுற்றறிக்கை இல. {n} – {d} பிராந்திய அலுவலகம்'],
        ['en' => 'Gazette notice – {d} district', 'si' => 'ගැසට් නිවේදනය – {d} දිස්ත්‍රික්කය', 'ta' => 'வர்த்தமானி அறிவித்தல் – {d} மாவட்டம்'],
        ['en' => 'Guide for land owners in {d}', 'si' => '{d} හි ඉඩම් හිමියන් සඳහා මාර්ගෝපදේශය', 'ta' => '{d} இலுள்ள காணி உரிமையாளர்களுக்கான வழிகாட்டி'],
    ];

    /** A tiny one-page PDF showing one line of (ASCII) text – placeholder files for demo downloads. */
    public static function pdf(string $text): string
    {
        $text = preg_replace('/[^\x20-\x7E]/', '', $text);
        $text = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
        $stream = "BT /F1 18 Tf 60 760 Td ({$text}) Tj ET\nBT /F1 11 Tf 60 730 Td (Demo document - Department of Land Title Settlement) Tj ET";

        $objects = [
            '<< /Type /Catalog /Pages 2 0 R >>',
            '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
            '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
            '<< /Length ' . strlen($stream) . " >>\nstream\n{$stream}\nendstream",
            '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [];
        foreach ($objects as $i => $body) {
            $offsets[] = strlen($pdf);
            $pdf .= ($i + 1) . " 0 obj\n{$body}\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= 'xref' . "\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        foreach ($offsets as $offset) {
            $pdf .= sprintf("%010d 00000 n \n", $offset);
        }

        return $pdf . 'trailer' . "\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF\n";
    }

    /**
     * Fill a template in all three languages: ['title_en' => ..., 'title_si' => ..., 'title_ta' => ...].
     */
    public static function fill(string $field, array $template, array $district, ?int $number = null): array
    {
        $out = [];
        foreach (['en', 'si', 'ta'] as $lang) {
            $out["{$field}_{$lang}"] = strtr($template[$lang], ['{d}' => $district[$lang], '{n}' => (string) $number]);
        }

        return $out;
    }

    /** Same text in all three languages for a field, e.g. the excerpt. */
    public static function each(string $field, array $text): array
    {
        return ["{$field}_en" => $text['en'], "{$field}_si" => $text['si'], "{$field}_ta" => $text['ta']];
    }
}
