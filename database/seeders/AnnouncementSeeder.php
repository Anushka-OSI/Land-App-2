<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Four sample Announcements (Admin → News & Announcements, type "Announcement"):
     * the important notices shown in the homepage banner and the Media Centre.
     * Safe to run again: existing items (matched by English title) are updated.
     */
    public function run(): void
    {
        $announcements = [
            [
                'published_at' => '2026-11-28',
                'title_en' => 'Notice of Public Inquiry – Colombo District',
                'title_si' => 'මහජන විමර්ශනය පිළිබඳ නිවේදනය – කොළඹ දිස්ත්‍රික්කය',
                'title_ta' => 'பொது விசாரணை பற்றிய அறிவித்தல் – கொழும்பு மாவட்டம்',
                'excerpt_en' => 'Notice of Public Investigation under Section 13 of the Registration of Title Act No. 21 of 1998.',
                'excerpt_si' => 'හිමිකම් ලියාපදිංචි කිරීමේ පනතේ (1998 අංක 21) 13 වන වගන්තිය යටතේ මහජන විමර්ශනයක් පිළිබඳ නිවේදනය.',
                'excerpt_ta' => 'உரித்துப் பதிவுச் சட்டம் இல. 21 இன் 1998 இன் பிரிவு 13 இன் கீழ் பொது விசாரணை பற்றிய அறிவித்தல்.',
                'body_en' => '<p>Notice is hereby given that a public inquiry will be held under Section 13 of the Registration of Title Act No. 21 of 1998 for the Grama Niladhari divisions listed below in the Colombo District.</p><p>Land owners in the affected area are requested to be present with their title deeds and relevant documents on the dates stated in the timetable.</p>',
                'body_si' => '<p>කොළඹ දිස්ත්‍රික්කයේ පහත සඳහන් ග්‍රාම නිලධාරී වසම් සඳහා 1998 අංක 21 දරන හිමිකම් ලියාපදිංචි කිරීමේ පනතේ 13 වන වගන්තිය යටතේ මහජන විමර්ශනයක් පැවැත්වෙන බව මෙිතින් දැනුම් දෙනු ලැබේ.</p><p>අදාළ ප්‍රදේශයේ ඉඩම් හිමියන් නියමිත කාලසටහනට අනුව තම ඔප්පු සහ අදාළ ලේඛන සමඟ පැමිණෙන ලෙස ඉල්ලා සිටිමු.</p>',
                'body_ta' => '<p>கொழும்பு மாவட்டத்தில் கீழே பட்டியலிடப்பட்ட கிராம உத்தியோகத்தர் பிரிவுகளுக்கு, உரித்துப் பதிவுச் சட்டம் இல. 21 இன் 1998 இன் பிரிவு 13 இன் கீழ் பொது விசாரணை நடைபெறும் என இதனால் அறிவிக்கப்படுகிறது.</p><p>தொடர்புடைய பிரதேசத்திலுள்ள காணி உரிமையாளர்கள் நிர்ணயிக்கப்பட்ட கால அட்டவணையின்படி தமது உறுதிகளுடனும் தொடர்புடைய ஆவணங்களுடனும் சமுகமளிக்குமாறு கேட்டுக்கொள்ளப்படுகின்றனர்.</p>',
            ],
            [
                'published_at' => '2026-11-25',
                'title_en' => 'Calling for Title Claims – Galle District (Section 12)',
                'title_si' => 'හිමිකම් ඉල්ලීම් කැඳවීම – ගාල්ල දිස්ත්‍රික්කය (12 වන වගන්තිය)',
                'title_ta' => 'உரித்துக் கோரிக்கைகள் கோரல் – காலி மாவட்டம் (பிரிவு 12)',
                'excerpt_en' => 'The public is invited to submit any claims to title for the lands included in the current settlement area.',
                'excerpt_si' => 'වත්මන් නිරවුල් කිරීමේ ප්‍රදේශයට ඇතුළත් ඉඩම් සම්බන්ධයෙන් ඇති හිමිකම් ඉල්ලීම් ඉදිරිපත් කරන ලෙස මහජනතාවට ඇරයුම් කෙරේ.',
                'excerpt_ta' => 'தற்போதைய நிர்ணயப் பிரதேசத்தில் அடங்கிய காணிகளுக்கான உரித்துக் கோரிக்கைகளைச் சமர்ப்பிக்குமாறு பொதுமக்கள் கேட்டுக்கொள்ளப்படுகின்றனர்.',
                'body_en' => '<p>Under Section 12 of the Registration of Title Act No. 21 of 1998, all persons claiming an interest in the lands within the Galle District settlement area are invited to submit their claims in writing.</p><p>Claims must be accompanied by documentary evidence and submitted to the nearest Divisional Land Office before the closing date.</p>',
                'body_si' => '<p>1998 අංක 21 දරන හිමිකම් ලියාපදිංචි කිරීමේ පනතේ 12 වන වගන්තිය යටතේ, ගාල්ල දිස්ත්‍රික්කයේ නිරවුල් කිරීමේ ප්‍රදේශයේ ඉඩම් සම්බන්ධයෙන් අවශ්‍යතාවක් ඇති සියලුම පුද්ගලයන් තම හිමිකම් ඉල්ලීම් ලිඛිතව ඉදිරිපත් කරන ලෙස ඇරයුම් කෙරේ.</p><p>ඉල්ලීම් සමඟ ලේඛනාධාර සපයා අවසන් දිනට පෙර ආසන්නම ප්‍රාදේශීය ඉඩම් කාර්යාලයට භාර දිය යුතුය.</p>',
                'body_ta' => '<p>உரித்துப் பதிவுச் சட்டம் இல. 21 இன் 1998 இன் பிரிவு 12 இன் கீழ், காலி மாவட்ட நிர்ணயப் பிரதேசத்திற்குள் உள்ள காணிகளில் ஆர்வம் கோரும் அனைவரும் தமது கோரிக்கைகளை எழுத்துப்பூர்வமாகச் சமர்ப்பிக்குமாறு கேட்டுக்கொள்ளப்படுகின்றனர்.</p><p>கோரிக்கைகள் ஆவணச் சான்றுகளுடன் இணைக்கப்பட்டு, முடிவுத் திகதிக்கு முன்னர் அருகிலுள்ள பிரதேச காணி அலுவலகத்தில் சமர்ப்பிக்கப்பட வேண்டும்.</p>',
            ],
            [
                'published_at' => '2026-11-20',
                'title_en' => 'Gazette Notice of Title Determinations – Kandy District',
                'title_si' => 'හිමිකම් නිර්ණය පිළිබඳ ගැසට් නිවේදනය – මහනුවර දිස්ත්‍රික්කය',
                'title_ta' => 'உரித்துத் தீர்மானங்கள் தொடர்பான வர்த்தமானி அறிவித்தல் – கண்டி மாவட்டம்',
                'excerpt_en' => 'The title determinations for the listed parcels have been published in the Government Gazette.',
                'excerpt_si' => 'ලැයිස්තුගත කොටස් සඳහා හිමිකම් නිර්ණය රජයේ ගැසට් පත්‍රයේ පළ කර ඇත.',
                'excerpt_ta' => 'பட்டியலிடப்பட்ட பிரிவுகளுக்கான உரித்துத் தீர்மானங்கள் அரச வர்த்தமானியில் வெளியிடப்பட்டுள்ளன.',
                'body_en' => '<p>The Commissioner General of Title Settlement announces that the title determinations for the parcels of land listed in the Kandy District have been published in the Government Gazette.</p><p>Any person aggrieved by a determination may appeal to the Board of Review within the period specified by law.</p>',
                'body_si' => '<p>මහනුවර දිස්ත්‍රික්කයේ ලැයිස්තුගත කර ඇති ඉඩම් කොටස් සඳහා හිමිකම් නිර්ණය රජයේ ගැසට් පත්‍රයේ පළ කර ඇති බව හිමිකම් නිරවුල් කිරීමේ කොමසාරිස් ජනරාල්වරයා දැනුම් දෙයි.</p><p>නිර්ණයකින් අතෘප්තියට පත් ඕනෑම අයෙකුට නීතියෙන් නියම කර ඇති කාල සීමාව තුළ සමාලෝචන මණ්ඩලයට අභියාචනා කළ හැකිය.</p>',
                'body_ta' => '<p>கண்டி மாவட்டத்தில் பட்டியலிடப்பட்ட காணி பிரிவுகளுக்கான உரித்துத் தீர்மானங்கள் அரச வர்த்தமானியில் வெளியிடப்பட்டுள்ளதாக உரித்து நிர்ணய ஆணையாளர் நாயகம் அறிவிக்கிறார்.</p><p>ஒரு தீர்மானத்தால் பாதிக்கப்பட்ட எவரும் சட்டத்தால் நிர்ணயிக்கப்பட்ட காலத்திற்குள் மீளாய்வுச் சபைக்கு மேல்முறையீடு செய்யலாம்.</p>',
            ],
            [
                'published_at' => '2026-11-15',
                'title_en' => 'Notice to Land Owners – Settlement Operations in Matara District',
                'title_si' => 'ඉඩම් හිමියන් සඳහා නිවේදනය – මාතර දිස්ත්‍රික්කයේ නිරවුල් කිරීමේ කටයුතු',
                'title_ta' => 'காணி உரிமையாளர்களுக்கான அறிவித்தல் – மாத்தறை மாவட்டத்தில் நிர்ணய நடவடிக்கைகள்',
                'excerpt_en' => 'Land settlement operations will commence in the Matara District. Land owners are requested to cooperate with the survey teams.',
                'excerpt_si' => 'මාතර දිස්ත්‍රික්කයේ ඉඩම් නිරවුල් කිරීමේ කටයුතු ආරම්භ වේ. ඉඩම් හිමියන් මිනින්දෝරු කණ්ඩායම් සමඟ සහයෝගයෙන් කටයුතු කරන ලෙස ඉල්ලා සිටිමු.',
                'excerpt_ta' => 'மாத்தறை மாவட்டத்தில் காணி நிர்ணய நடவடிக்கைகள் ஆரம்பமாகும். காணி உரிமையாளர்கள் நில அளவைக் குழுக்களுடன் ஒத்துழைக்குமாறு கேட்டுக்கொள்ளப்படுகின்றனர்.',
                'body_en' => '<p>The Department of Land Title Settlement will commence settlement operations in the Matara District as scheduled.</p><p>Land owners are kindly requested to allow the survey teams access to their lands and to provide the necessary documents when requested.</p>',
                'body_si' => '<p>ඉඩම් හිමිකම් නිරවුල් කිරීමේ දෙපාර්තමේන්තුව නියමිත පරිදි මාතර දිස්ත්‍රික්කයේ නිරවුල් කිරීමේ කටයුතු ආරම්භ කරනු ඇත.</p><p>ඉඩම් හිමියන් මිනින්දෝරු කණ්ඩායම්වලට තම ඉඩම්වලට පිවිසීමට ඉඩ දෙන ලෙසත්, අවශ්‍ය විටදී අදාළ ලේඛන සපයන ලෙසත් කාරුණිකව ඉල්ලා සිටිමු.</p>',
                'body_ta' => '<p>காணி உரித்து நிர்ணய திணைக்களம் திட்டமிட்டபடி மாத்தறை மாவட்டத்தில் நிர்ணய நடவடிக்கைகளை ஆரம்பிக்கும்.</p><p>காணி உரிமையாளர்கள் நில அளவைக் குழுக்கள் தமது காணிகளுக்குச் செல்ல அனுமதி வழங்கவும், கோரப்படும் போது தேவையான ஆவணங்களை வழங்கவும் அன்புடன் கேட்டுக்கொள்ளப்படுகின்றனர்.</p>',
            ],
        ];

        foreach ($announcements as $item) {
            News::updateOrCreate(
                ['title_en' => $item['title_en']],
                $item + ['category' => News::ANNOUNCEMENT, 'is_published' => true],
            );
        }

        $this->command?->info('Seeded ' . count($announcements) . ' sample announcements.');
    }
}
