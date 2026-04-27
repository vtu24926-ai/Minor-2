<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}

$current_lang = $_SESSION['lang'] ?? 'en';

$translations = [
    'en' => [
        // Sidebar
        'Telemed' => 'Telemed',
        'Dashboard' => 'Dashboard',
        'Appointments' => 'Appointments',
        'Book Slot' => 'Book Slot',
        'Doctors' => 'Doctors',
        'Prescriptions' => 'Prescriptions',
        'Favorites' => 'Favorites',
        'History' => 'History',
        'Reports' => 'Reports',
        'Logout' => 'Logout',
        
        // General
        'Welcome' => 'Welcome',
        'Pending' => 'Pending',
        'Scheduled' => 'Scheduled',
        'Completed' => 'Completed',
        'Cancelled' => 'Cancelled',
        'Cancel' => 'Cancel',
        'Call' => 'Call',
        'Doctor' => 'Doctor',
        'Date' => 'Date',
        'Online' => 'Online',
        'Offline' => 'Offline',
        'Not specified' => 'Not specified',
        'DIAGNOSIS' => 'DIAGNOSIS',
        'For' => 'For:',
        
        // Dashboard Widgets
        'Total Appointments' => 'Total Appointments',
        'Active / Upcoming' => 'Active / Upcoming',
        'Upcoming Appointment' => 'Upcoming Appointment',
        'Scheduled with Dr.' => 'Scheduled with Dr.',
        'on' => 'on',
        'Join Video Call' => 'Join Video Call',
        'No upcoming appointments.' => 'No upcoming appointments.',
        'Book one now!' => 'Book one now!',
        'Find Nearby Hospitals' => 'Find Nearby Hospitals',
        'Enter city or area' => 'Enter city or area',
        'Search Hospitals' => 'Search Hospitals',

        // Appointments Page
        'You have no appointments yet.' => 'You have no appointments yet.',
        
        // Book Page
        'Choose Slot' => 'Choose Slot',
        'Select Doctor' => 'Select Doctor',
        'Choose Doctor' => '-- Choose Doctor --',
        'Select Date' => 'Select Date',
        'Select Time' => 'Select Time',
        'Book Appointment Now' => 'Book Appointment Now',

        // Doctors Page
        'Available Now' => 'Available Now',
        'Currently Offline' => 'Currently Offline',
        'Book Appt' => 'Book Appt',
        
        // Prescriptions Page
        'No prescriptions found.' => 'No prescriptions found.',
        'View Prescription' => 'View Prescription',

        // Favorites Page
        'No favorite doctors added.' => 'No favorite doctors added.',
        
        // History Page
        'No completed appointments in history.' => 'No completed appointments in history.',
        
        // Reports Page
        'My Medical Reports' => 'My Medical Reports',
        'No medical reports available.' => 'No medical reports available.',
        'Download Report' => 'Download Report',

        // Alerts
        'Appointment request sent to Dr.' => 'Appointment request sent to Dr.',
        'Appointment cancelled.' => 'Appointment cancelled.',
        'removed from favorites.' => 'removed from favorites.',
        'added to favorites.' => 'added to favorites.'
    ],
    'te' => [ // Telugu
        'Telemed' => 'టెలిమెడ్',
        'Dashboard' => 'డ్యాష్‌బోర్డ్',
        'Appointments' => 'అపాయింట్‌మెంట్‌లు',
        'Book Slot' => 'స్లాట్ బుక్ చేయండి',
        'Doctors' => 'వైద్యులు',
        'Prescriptions' => 'ప్రిస్క్రిప్షన్లు',
        'Favorites' => 'ఇష్టమైనవి',
        'History' => 'చరిత్ర',
        'Reports' => 'నివేదికలు',
        'Logout' => 'లాగ్అవుట్',
        
        'Welcome' => 'స్వాగతం',
        'Pending' => 'పెండింగ్‌లో ఉంది',
        'Scheduled' => 'షెడ్యూల్ చేయబడింది',
        'Completed' => 'పూర్తయింది',
        'Cancelled' => 'రద్దు చేయబడింది',
        'Cancel' => 'రద్దు చేయి',
        'Call' => 'కాల్ చేయి',
        'Doctor' => 'డాక్టర్',
        'Date' => 'తేదీ',
        'Online' => 'ఆన్‌లైన్',
        'Offline' => 'ఆఫ్‌లైన్',
        'Not specified' => 'పేర్కొనబడలేదు',
        'DIAGNOSIS' => 'రోగ నిర్ధారణ',
        'For' => 'కోసం:',

        'Total Appointments' => 'మొత్తం అపాయింట్‌మెంట్‌లు',
        'Active / Upcoming' => 'యాక్టివ్ / రాబోయేవి',
        'Upcoming Appointment' => 'రాబోయే అపాయింట్‌మెంట్',
        'Scheduled with Dr.' => 'డాక్టర్‌తో షెడ్యూల్ చేయబడింది',
        'on' => 'తేదీన',
        'Join Video Call' => 'వీడియో కాల్లో చేరండి',
        'No upcoming appointments.' => 'రాబోయే అపాయింట్‌మెంట్‌లు లేవు.',
        'Book one now!' => 'ఇప్పుడే బుక్ చేయండి!',
        'Find Nearby Hospitals' => 'సమీపంలోని ఆసుపత్రులను కనుగొనండి',
        'Enter city or area' => 'నగరం లేదా ప్రాంతాన్ని నమోదు చేయండి',
        'Search Hospitals' => 'ఆసుపత్రుల కోసం శోధించండి',

        'You have no appointments yet.' => 'మీకు ఇంకా ఎలాంటి అపాయింట్‌మెంట్‌లు లేవు.',
        
        'Choose Slot' => 'స్లాట్‌ని ఎంచుకోండి',
        'Select Doctor' => 'డాక్టర్‌ని ఎంచుకోండి',
        'Choose Doctor' => '-- డాక్టర్‌ని ఎంచుకోండి --',
        'Select Date' => 'తేదీని ఎంచుకోండి',
        'Select Time' => 'సమయాన్ని ఎంచుకోండి',
        'Book Appointment Now' => 'ఇప్పుడే అపాయింట్‌మెంట్ బుక్ చేయండి',

        'Available Now' => 'ఇప్పుడు అందుబాటులో ఉంది',
        'Currently Offline' => 'ప్రస్తుతం ఆఫ్‌లైన్‌లో ఉన్నారు',
        'Book Appt' => 'అపాయింట్‌మెంట్ బుక్ చేయి',

        'No prescriptions found.' => 'ఎలాంటి ప్రిస్క్రిప్షన్లు కనుగొనబడలేదు.',
        'View Prescription' => 'ప్రిస్క్రిప్షన్ చూడండి',

        'No favorite doctors added.' => 'ఇష్టమైన డాక్టర్లు ఎవరూ జోడించబడలేదు.',

        'No completed appointments in history.' => 'చరిత్రలో పూర్తయిన అపాయింట్‌మెంట్‌లు లేవు.',

        'My Medical Reports' => 'నా వైద్య నివేదికలు',
        'No medical reports available.' => 'వైద్య నివేదికలు అందుబాటులో లేవు.',
        'Download Report' => 'రిపోర్టు డౌన్‌లోడ్ చేయండి',

        'Appointment request sent to Dr.' => 'డాక్టర్‌కి అపాయింట్‌మెంట్ అభ్యర్థన పంపబడింది',
        'Appointment cancelled.' => 'అపాయింట్‌మెంట్ రద్దు చేయబడింది.',
        'removed from favorites.' => 'ఇష్టమైన వారి నుండి తీసివేయబడింది.',
        'added to favorites.' => 'ఇష్టమైన వారికి జోడించబడింది.'
    ],
    'ta' => [ // Tamil
        'Telemed' => 'டெலிமெட்',
        'Dashboard' => 'முகப்பு',
        'Appointments' => 'நியமனங்கள்',
        'Book Slot' => 'பதிவு செய்',
        'Doctors' => 'மருத்துவர்கள்',
        'Prescriptions' => 'மருந்துச் சீட்டுகள்',
        'Favorites' => 'விருப்பமானவை',
        'History' => 'வரலாறு',
        'Reports' => 'அறிக்கைகள்',
        'Logout' => 'வெளியேறு',
        
        'Welcome' => 'வரவேற்கிறோம்',
        'Pending' => 'நிலுவையில்',
        'Scheduled' => 'திட்டமிடப்பட்டது',
        'Completed' => 'முடிந்தது',
        'Cancelled' => 'ரத்து செய்யப்பட்டது',
        'Cancel' => 'ரத்து செய்',
        'Call' => 'அழை',
        'Doctor' => 'மருத்துவர்',
        'Date' => 'தேதி',
        'Online' => 'ஆன்லைன்',
        'Offline' => 'ஆஃப்லைன்',
        'Not specified' => 'குறிப்பிடப்படவில்லை',
        'DIAGNOSIS' => 'நோயறிதல்',
        'For' => 'யாருக்கு:',

        'Total Appointments' => 'மொத்த நியமனங்கள்',
        'Active / Upcoming' => 'செயலில் / வரவிருக்கும்',
        'Upcoming Appointment' => 'வரவிருக்கும் நியமனம்',
        'Scheduled with Dr.' => 'மருத்துவர்',
        'on' => 'அன்று',
        'Join Video Call' => 'வீடியோ அழைப்பில் இணையவும்',
        'No upcoming appointments.' => 'வரவிருக்கும் நியமனங்கள் எதுவும் இல்லை.',
        'Book one now!' => 'இப்போதே பதிவு செய்யவும்!',
        'Find Nearby Hospitals' => 'அருகிலுள்ள மருத்துவமனைகளை தேடு',
        'Enter city or area' => 'நகரம் அல்லது பகுதியை உள்ளிடவும்',
        'Search Hospitals' => 'மருத்துவமனைகளைத் தேடு',

        'You have no appointments yet.' => 'உங்களுக்கு இன்னும் நியமனங்கள் இல்லை.',
        
        'Choose Slot' => 'நேரத்தைத் தேர்ந்தெடுக்கவும்',
        'Select Doctor' => 'மருத்துவரைத் தேர்ந்தெடுக்கவும்',
        'Choose Doctor' => '-- மருத்துவரைத் தேர்ந்தெடுக்கவும் --',
        'Select Date' => 'தேதியைத் தேர்ந்தெடுக்கவும்',
        'Select Time' => 'நேரத்தைத் தேர்ந்தெடுக்கவும்',
        'Book Appointment Now' => 'இப்போது நியமனம் பதிவு செய்',

        'Available Now' => 'இப்போது கிடைக்கும்',
        'Currently Offline' => 'தற்போது ஆஃப்லைனில்',
        'Book Appt' => 'பதிவு செய்',

        'No prescriptions found.' => 'மருந்துச் சீட்டுகள் எதுவும் காணப்படவில்லை.',
        'View Prescription' => 'மருந்துச் சீட்டைப் பார்க்கவும்',

        'No favorite doctors added.' => 'விருப்பமான மருத்துவர்கள் சேர்க்கப்படவில்லை.',

        'No completed appointments in history.' => 'வரலாற்றில் முடிந்த நியமனங்கள் எதுவும் இல்லை.',

        'My Medical Reports' => 'என் மருத்துவ அறிக்கைகள்',
        'No medical reports available.' => 'மருத்துவ அறிக்கைகள் எதுவும் இல்லை.',
        'Download Report' => 'அறிக்கையை பதிவிறக்க',

        'Appointment request sent to Dr.' => 'அனுப்பப்பட்ட நியமன கோரிக்கை மருத்துவர்',
        'Appointment cancelled.' => 'நியமனம் ரத்து செய்யப்பட்டது.',
        'removed from favorites.' => 'விருப்பமானவற்றிலிருந்து நீக்கப்பட்டது.',
        'added to favorites.' => 'விருப்பமானவற்றில் சேர்க்கப்பட்டது.'
    ],
    'kn' => [ // Kannada
        'Telemed' => 'ಟೆಲಿಮೆಡ್',
        'Dashboard' => 'ಡ್ಯಾಶ್ಬೋರ್ಡ್',
        'Appointments' => 'ನೇಮಕಾತಿಗಳು',
        'Book Slot' => 'ಸ್ಲಾಟ್ ಬುಕ್ ಮಾಡಿ',
        'Doctors' => 'ವೈದ್ಯರು',
        'Prescriptions' => 'ಪ್ರಿಸ್ಕ್ರಿಪ್ಷನ್ಗಳು',
        'Favorites' => 'ಮೆಚ್ಚಿನವುಗಳು',
        'History' => 'ಇತಿಹಾಸ',
        'Reports' => 'ವರದಿಗಳು',
        'Logout' => 'ಲಾಗ್ ಔಟ್',
        
        'Welcome' => 'ಸ್ವಾಗತ',
        'Pending' => 'ಬಾಕಿ ಉಳಿದಿದೆ',
        'Scheduled' => 'ನಿಗದಿಯಾಗಿದೆ',
        'Completed' => 'ಪೂರ್ಣಗೊಂಡಿದೆ',
        'Cancelled' => 'ರದ್ದುಗೊಂಡಿದೆ',
        'Cancel' => 'ರದ್ದುಮಾಡು',
        'Call' => 'ಕರೆ ಮಾಡಿ',
        'Doctor' => 'ವೈದ್ಯರು',
        'Date' => 'ದಿನಾಂಕ',
        'Online' => 'ಆನ್‌ಲೈನ್',
        'Offline' => 'ಆಫ್‌ಲೈನ್',
        'Not specified' => 'ತಿಳಿಸಿಲ್ಲ',
        'DIAGNOSIS' => 'ರೋಗನಿರ್ಣಯ',
        'For' => 'ಗಾಗಿ:',

        'Total Appointments' => 'ಒಟ್ಟು ನೇಮಕಾತಿಗಳು',
        'Active / Upcoming' => 'ಸಕ್ರಿಯ / ಮುಂಬರುವ',
        'Upcoming Appointment' => 'ಮುಂಬರುವ ನೇಮಕಾತಿ',
        'Scheduled with Dr.' => 'ವೈದ್ಯರೊಂದಿಗೆ ನಿಗದಿಯಾಗಿದೆ',
        'on' => 'ದಿನಾಂಕ',
        'Join Video Call' => 'ವೀಡಿಯೊ ಕರೆಯಲ್ಲಿ ಸೇರಿ',
        'No upcoming appointments.' => 'ಮುಂಬರುವ ನೇಮಕಾತಿಗಳಿಲ್ಲ.',
        'Book one now!' => 'ಈಗಲೇ ಬುಕ್ ಮಾಡಿ!',
        'Find Nearby Hospitals' => 'ಹತ್ತಿರದ ಆಸ್ಪತ್ರೆಗಳನ್ನು ಹುಡುಕಿ',
        'Enter city or area' => 'ನಗರ ಅಥವಾ ಪ್ರದೇಶವನ್ನು ನಮೂದಿಸಿ',
        'Search Hospitals' => 'ಆಸ್ಪತ್ರೆಗಳನ್ನು ಹುಡುಕಿ',

        'You have no appointments yet.' => 'ನಿಮಗೆ ಇನ್ನೂ ಯಾವುದೇ ನೇಮಕಾತಿಗಳಿಲ್ಲ.',
        
        'Choose Slot' => 'ಸ್ಲಾಟ್ ಆಯ್ಕೆಮಾಡಿ',
        'Select Doctor' => 'ವೈದ್ಯರನ್ನು ಆಯ್ಕೆಮಾಡಿ',
        'Choose Doctor' => '-- ವೈದ್ಯರನ್ನು ಆಯ್ಕೆಮಾಡಿ --',
        'Select Date' => 'ದಿನಾಂಕ ಆಯ್ಕೆಮಾಡಿ',
        'Select Time' => 'ಸಮಯ ಆಯ್ಕೆಮಾಡಿ',
        'Book Appointment Now' => 'ಈಗ ನೇಮಕಾತಿಯನ್ನು ಬುಕ್ ಮಾಡಿ',

        'Available Now' => 'ಈಗ ಲಭ್ಯವಿದೆ',
        'Currently Offline' => 'ಪ್ರಸ್ತುತ ಆಫ್‌ಲೈನ್',
        'Book Appt' => 'ಬುಕ್ ಮಾಡಿ',

        'No prescriptions found.' => 'ಯಾವುದೇ ಪ್ರಿಸ್ಕ್ರಿಪ್ಷನ್ಗಳು ಕಂಡುಬಂದಿಲ್ಲ.',
        'View Prescription' => 'ಪ್ರಿಸ್ಕ್ರಿಪ್ಷನ್ ವೀಕ್ಷಿಸಿ',

        'No favorite doctors added.' => 'ಯಾವುದೇ ನೆಚ್ಚಿನ ವೈದ್ಯರನ್ನು ಸೇರಿಸಲಾಗಿಲ್ಲ.',

        'No completed appointments in history.' => 'ಇತಿಹಾಸದಲ್ಲಿ ಯಾವುದೇ ಪೂರ್ಣಗೊಂಡ ನೇಮಕಾತಿಗಳಿಲ್ಲ.',

        'My Medical Reports' => 'ನನ್ನ ವೈದ್ಯಕೀಯ ವರದಿಗಳು',
        'No medical reports available.' => 'ಯಾವುದೇ ವೈದ್ಯಕೀಯ ವರದಿಗಳು ಲಭ್ಯವಿಲ್ಲ.',
        'Download Report' => 'ವರದಿಯನ್ನು ಡೌನ್‌ಲೋಡ್ ಮಾಡಿ',

        'Appointment request sent to Dr.' => 'ವೈದ್ಯರಿಗೆ ನೇಮಕಾತಿ ವಿನಂತಿಯನ್ನು ಕಳುಹಿಸಲಾಗಿದೆ',
        'Appointment cancelled.' => 'ನೇಮಕಾತಿಯನ್ನು ರದ್ದುಗೊಳಿಸಲಾಗಿದೆ.',
        'removed from favorites.' => 'ಮೆಚ್ಚಿನವುಗಳಿಂದ ತೆಗೆದುಹಾಕಲಾಗಿದೆ.',
        'added to favorites.' => 'ಮೆಚ್ಚಿನವುಗಳಿಗೆ ಸೇರಿಸಲಾಗಿದೆ.'
    ]
];

function __($key) {
    global $translations, $current_lang;
    return $translations[$current_lang][$key] ?? $key;
}
?>
