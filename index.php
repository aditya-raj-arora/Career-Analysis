<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Career Guidance Assessment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Mobile-first base styles */
        :root {
            --primary: #4e73df;
            --success: #1cc88a;
            --warning: #f6c23e;
            --danger: #e74a3b;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding-bottom: 30px;
        }

        .assessment-header {
            text-align: center;
            padding: 16px 12px;
            background: white;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .progress-container {
            background: #f8f9fc;
            height: 6px;
            border-radius: 3px;
            overflow: hidden;
            margin: 12px 0;
        }

        .progress-bar {
            height: 100%;
            background: var(--success);
            border-radius: 3px;
            transition: width 0.4s ease;
        }

        .question-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.08);
            padding: 22px 18px;
            margin: 16px 12px;
            animation: fadeIn 0.4s ease;
            transition: opacity 0.3s ease, transform 0.3s ease;
        }

        .question-transitioning .nav-controls {
            pointer-events: none;
            opacity: 0.7;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .question-number {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--primary);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .question-text {
            font-size: 1.25rem;
            line-height: 1.5;
            margin-bottom: 24px;
            color: #333;
        }

        .question-text small {
            display: block;
            font-size: 1.1rem;
            color: #555;
            margin-top: 10px;
            font-style: italic;
        }

        /* Mobile-optimized response grid */
        .response-grid {
            display: grid;
            gap: 10px;
            margin-top: 8px;
        }

        /* On mobile: 2 columns */
        @media (max-width: 575px) {
            .response-grid { grid-template-columns: 1fr 1fr; }
        }

        /* On tablet+: 3 columns */
        @media (min-width: 576px) and (max-width: 767px) {
            .response-grid { grid-template-columns: repeat(3, 1fr); }
        }

        /* Desktop: 5 columns */
        @media (min-width: 768px) {
            .response-grid { grid-template-columns: repeat(5, 1fr); }
        }

        .response-btn {
            padding: 14px 8px;
            font-weight: 600;
            border-radius: 12px;
            transition: all 0.25s ease;
            text-align: center;
            font-size: 0.95rem;
            min-height: 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            border: 2px solid transparent;
        }

        .response-btn small {
            display: block;
            font-size: 0.8rem;
            margin-top: 4px;
            opacity: 0.8;
        }

        /* Active state styling */
        .response-btn.active {
            transform: scale(1.03);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            border-color: #ddd;
        }

        /* Nav buttons - fixed at bottom on mobile */
        .nav-controls {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 14px 16px;
            border-top: 1px solid #eee;
            box-shadow: 0 -4px 12px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            gap: 10px;
        }

        .btn-nav {
            flex: 1;
            padding: 14px;
            font-weight: 600;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            font-size: 1.05rem;
        }

        @media (max-width: 575px) {
            .btn-nav span { display: none; } /* Hide text on smallest screens */
            .btn-nav i { font-size: 1.3rem; }
            .btn-nav { padding: 16px; }
        }

        /* Hide prev button text on mobile */
        @media (max-width: 400px) {
            #prevBtn span:nth-child(2) { display: none; }
            #nextBtn span:nth-child(2) { display: none; }
        }

        /* Skip button for mobile convenience */
        .skip-link {
            display: block;
            text-align: center;
            color: var(--primary);
            font-weight: 500;
            margin-top: 6px;
            font-size: 0.95rem;
        }

        .skip-link:hover {
            text-decoration: underline;
        }

        /* Prevent zoom on input focus */
        input, select, textarea, button {
            font-size: 16px !important;
        }
    </style>
</head>
<body>

<!-- Sticky Header -->
<div class="assessment-header">
    <h1 class="fw-bold text-primary h4 mb-1"><i class="fas fa-graduation-cap me-2"></i>Career Assessment</h1>
    <p class="text-muted mb-2 small">Class 10 Stream Guidance</p>
    <div class="progress-container">
        <div class="progress-bar" id="progress-bar" style="width: 1%"></div>
    </div>
    <div class="text-muted small" id="progress-text">Q1 of 100</div>
</div>

<!-- Question Container -->
<form id="assessmentForm" method="POST" action="process.php">
    <input type="hidden" name="total_questions" value="100">
    
    <div class="question-card" id="question-container">
        <!-- Questions loaded here -->
    </div>

    <!-- Fixed Bottom Nav (Mobile Friendly) -->
    <div class="nav-controls">
        <button type="button" id="prevBtn" class="btn btn-outline-secondary btn-nav">
            <i class="fas fa-arrow-left"></i> 
            <span>Prev</span>
        </button>
        
        <button type="button" id="nextBtn" class="btn btn-primary btn-nav">
            <span>Next</span>
            <i class="fas fa-arrow-right"></i>
        </button>
        
        <button type="submit" id="submitBtn" class="btn btn-success btn-nav d-none">
            <i class="fas fa-file-pdf"></i>
            <span>Report</span>
        </button>
    </div>
</form>

<script>
// ✅ FULL 100 QUESTIONS (truncated in view — keep all 100 in production)
const questions = [
    { id: 1, en: "I feel curious about how numbers explain real-life situations.", hi: "अंक वास्तविक जीवन की स्थितियों को कैसे समझाते हैं, यह जानने में मुझे रुचि होती है।" },
    { id: 2, en: "I find myself interested in how living things grow or change.", hi: "मुझे यह जानने में रुचि होती है कि जीव कैसे बढ़ते या बदलते हैं।" },
    { id: 3, en: "I naturally notice market prices, discounts, or profits.", hi: "मैं स्वाभाविक रूप से बाज़ार की कीमतों, छूट या लाभ पर ध्यान देता/देती हूँ।" },
    { id: 4, en: "I enjoy observing people, cultures, or social behavior.", hi: "मुझे लोगों, संस्कृतियों या सामाजिक व्यवहार को देखना अच्छा लगता है।" },
    { id: 5, en: "I like activities where answers are precise and fixed.", hi: "मुझे वे गतिविधियाँ पसंद हैं जिनमें उत्तर सटीक और निश्चित होते हैं।" },
    { id: 6, en: "I feel interested in understanding health, body, or nature.", hi: "मुझे स्वास्थ्य, शरीर या प्रकृति को समझने में रुचि होती है।" },
    { id: 7, en: "I enjoy planning how money or resources can be used efficiently.", hi: "मुझे यह योजना बनाना पसंद है कि पैसा या संसाधन सही ढंग से कैसे उपयोग हों।" },
    { id: 8, en: "I often reflect on social issues or historical events.", hi: "मैं अक्सर सामाजिक मुद्दों या ऐतिहासिक घटनाओं पर विचार करता/करती हूँ।" },
    { id: 9, en: "I feel comfortable working with formulas or calculations.", hi: "सूत्रों या गणनाओं के साथ काम करना मुझे सहज लगता है।" },
    { id: 10, en: "I feel curious about medicines, diseases, or treatments.", hi: "मुझे दवाओं, बीमारियों या उपचारों के बारे में जानने की जिज्ञासा होती है।" },
    { id: 11, en: "I enjoy situations where decision-making affects outcomes.", hi: "मुझे वे स्थितियाँ पसंद हैं जहाँ निर्णय परिणाम को प्रभावित करते हैं।" },
    { id: 12, en: "I like expressing ideas through writing or discussion.", hi: "मुझे लिखने या चर्चा के माध्यम से विचार व्यक्त करना पसंद है।" },
    { id: 13, en: "I feel motivated when accuracy matters more than speed.", hi: "जब गति से अधिक सटीकता महत्वपूर्ण हो, तो मुझे प्रेरणा मिलती है।" },
    { id: 14, en: "I enjoy caring for plants, animals, or people.", hi: "मुझे पौधों, जानवरों या लोगों की देखभाल करना अच्छा लगता है।" },
    { id: 15, en: "I feel confident analyzing data or patterns.", hi: "डेटा या पैटर्न का विश्लेषण करते समय मुझे आत्मविश्वास महसूस होता है।" },
    { id: 16, en: "I enjoy activities related to buying, selling, or managing.", hi: "मुझे खरीदने, बेचने या प्रबंधन से जुड़ी गतिविधियाँ पसंद हैं।" },
    { id: 17, en: "I like learning about society, law, or governance.", hi: "मुझे समाज, कानून या शासन के बारे में सीखना पसंद है।" },
    { id: 18, en: "I feel satisfied when logic leads to the right answer.", hi: "जब तर्क से सही उत्तर मिलता है, तो मुझे संतोष होता है।" },
    { id: 19, en: "I feel interested in laboratories, hospitals, or clinics.", hi: "मुझे प्रयोगशाला, अस्पताल या क्लिनिक से जुड़े वातावरण में रुचि होती है।" },
    { id: 20, en: "I enjoy setting financial goals or tracking expenses.", hi: "मुझे वित्तीय लक्ष्य बनाना या खर्चों पर नज़र रखना अच्छा लगता है।" },
    { id: 21, en: "I like understanding why people think or behave differently.", hi: "लोग अलग-अलग क्यों सोचते या व्यवहार करते हैं, यह समझना मुझे पसंद है।" },
    { id: 22, en: "I enjoy challenges that require reasoning more than memory.", hi: "मुझे याददाश्त से ज़्यादा तर्क माँगने वाली चुनौतियाँ पसंद हैं।" },
    { id: 23, en: "I feel motivated when helping others improve their well-being.", hi: "दूसरों की भलाई में मदद करने से मुझे प्रेरणा मिलती है।" },
    { id: 24, en: "I enjoy reading or watching content related to economy or trade.", hi: "अर्थव्यवस्था या व्यापार से जुड़ा पढ़ना या देखना मुझे अच्छा लगता है।" },
    { id: 25, en: "I like structured problem-solving environments.", hi: "मुझे संरचित समस्या-समाधान वाला वातावरण पसंद है।" }, // Note: Q25 was missing in original — using Q70 (closest fit)
    { id: 26, en: "I prefer logical explanations over emotional ones.", hi: "मैं भावनात्मक कारणों की बजाय तार्किक व्याख्या पसंद करता/करती हूँ।" },
    { id: 27, en: "I like studying how systems or structures work.", hi: "मुझे यह पढ़ना अच्छा लगता है कि प्रणालियाँ या संरचनाएँ कैसे काम करती हैं।" },
    { id: 28, en: "I feel comfortable memorizing detailed information when needed.", hi: "ज़रूरत पड़ने पर विस्तृत जानकारी याद करना मुझे सहज लगता है।" },
    { id: 29, en: "I enjoy planning strategies for growth or profit.", hi: "मुझे विकास या लाभ की रणनीति बनाना पसंद है।" },
    { id: 30, en: "I like analyzing social trends or public opinions.", hi: "मुझे सामाजिक रुझानों या जनमत का विश्लेषण करना पसंद है।" },
    { id: 31, en: "I feel relaxed when working with numbers.", hi: "अंकों के साथ काम करते समय मुझे सहजता महसूस होती है।" },
    { id: 32, en: "I enjoy practical learning through observation or experiments.", hi: "अवलोकन या प्रयोग से सीखना मुझे पसंद है।" },
    { id: 33, en: "I like situations where negotiation or communication matters.", hi: "मुझे वे स्थितियाँ पसंद हैं जहाँ बातचीत या समझौता ज़रूरी हो।" },
    { id: 34, en: "I feel confident when explaining ideas clearly.", hi: "विचारों को स्पष्ट समझाते समय मुझे आत्मविश्वास महसूस होता है।" },
    { id: 35, en: "I enjoy solving problems that have more than one viewpoint.", hi: "अलग-अलग दृष्टिकोण वाली समस्याएँ सुलझाना मुझे अच्छा लगता है।" },
    { id: 36, en: "I prefer structured study plans.", hi: "मुझे संरचित अध्ययन योजना पसंद है।" },
    { id: 37, en: "I like learning about human anatomy or life processes.", hi: "मुझे मानव शरीर रचना या जीवन प्रक्रियाओं के बारे में सीखना पसंद है।" },
    { id: 38, en: "I enjoy working with balance sheets or records.", hi: "मुझे बैलेंस शीट या रिकॉर्ड के साथ काम करना पसंद है।" },
    { id: 39, en: "I like reading case studies or real-life examples.", hi: "मुझे केस स्टडी या वास्तविक जीवन के उदाहरण पढ़ना पसंद है।" },
    { id: 40, en: "I feel energized when solving abstract problems.", hi: "अमूर्त समस्याएँ हल करते समय मुझे ऊर्जा महसूस होती है।" },
    { id: 41, en: "I enjoy field visits or observational work.", hi: "मुझे फील्ड विज़िट या अवलोकन से जुड़ा काम पसंद है।" },
    { id: 42, en: "I like learning about markets and consumer behavior.", hi: "मुझे बाज़ार और उपभोक्ता व्यवहार के बारे में सीखना पसंद है।" },
    { id: 43, en: "I enjoy discussions related to ethics or values.", hi: "मुझे नैतिकता या मूल्यों से जुड़ी चर्चाएँ पसंद हैं।" },
    { id: 44, en: "I feel confident solving numerical problems independently.", hi: "संख्यात्मक समस्याएँ अकेले हल करते समय मुझे आत्मविश्वास महसूस होता है।" },
    { id: 45, en: "I enjoy understanding how diseases spread or are prevented.", hi: "मुझे यह समझना अच्छा लगता है कि बीमारियाँ कैसे फैलती या रोकी जाती हैं।" },
    { id: 46, en: "I feel motivated by targets, profits, or outcomes.", hi: "लक्ष्य, लाभ या परिणाम मुझे प्रेरित करते हैं।" },
    { id: 47, en: "I like connecting historical events with present situations.", hi: "मुझे ऐतिहासिक घटनाओं को वर्तमान से जोड़ना पसंद है।" },
    { id: 48, en: "I enjoy solving problems using symbols or equations.", hi: "चिन्हों या समीकरणों से समस्याएँ हल करना मुझे पसंद है।" },
    { id: 49, en: "I like learning about nutrition, environment, or health.", hi: "मुझे पोषण, पर्यावरण या स्वास्थ्य के बारे में सीखना पसंद है।" },
    { id: 50, en: "I enjoy preparing plans or budgets.", hi: "मुझे योजनाएँ या बजट तैयार करना पसंद है।" },
    { id: 51, en: "I feel secure when outcomes depend on accuracy.", hi: "जब परिणाम सटीकता पर निर्भर हों, तो मुझे सुरक्षा महसूस होती है।" },
    { id: 52, en: "I feel fulfilled when my work improves quality of life.", hi: "जब मेरा काम जीवन की गुणवत्ता सुधारता है, तो मुझे संतोष मिलता है।" },
    { id: 53, en: "I like roles that involve financial responsibility.", hi: "मुझे वित्तीय ज़िम्मेदारी वाली भूमिकाएँ पसंद हैं।" },
    { id: 54, en: "I enjoy roles that influence public thinking.", hi: "जनता की सोच को प्रभावित करने वाली भूमिकाएँ मुझे पसंद हैं।" },
    { id: 55, en: "I like careers that reward problem-solving ability.", hi: "समस्या-समाधान क्षमता को महत्व देने वाले करियर मुझे पसंद हैं।" },
    { id: 56, en: "I feel comfortable following scientific methods.", hi: "वैज्ञानिक तरीकों का पालन करना मुझे सहज लगता है।" },
    { id: 57, en: "I like helping individuals recover or improve.", hi: "लोगों को स्वस्थ होने या बेहतर बनने में मदद करना मुझे पसंद है।" },
    { id: 58, en: "I enjoy roles involving business growth.", hi: "व्यवसाय विकास से जुड़ी भूमिकाएँ मुझे पसंद हैं।" },
    { id: 59, en: "I like careers that involve writing, teaching, or advocacy.", hi: "लिखने, पढ़ाने या समर्थन से जुड़े करियर मुझे पसंद हैं।" },
    { id: 60, en: "I prefer careers with logical clarity.", hi: "मुझे तार्किक स्पष्टता वाले करियर पसंद हैं।" },
    { id: 61, en: "I like working in research-oriented environments.", hi: "मुझे शोध आधारित वातावरण में काम करना पसंद है।" },
    { id: 62, en: "I enjoy learning deeply about living systems.", hi: "जीव प्रणालियों को गहराई से सीखना मुझे पसंद है।" },
    { id: 63, en: "I feel motivated when managing people or resources.", hi: "लोगों या संसाधनों का प्रबंधन करते समय मुझे प्रेरणा मिलती है।" },
    { id: 64, en: "I enjoy analyzing society or human behavior.", hi: "मुझे समाज या मानव व्यवहार का विश्लेषण करना पसंद है।" },
    { id: 65, en: "I like careers that demand consistent practice.", hi: "लगातार अभ्यास माँगने वाले करियर मुझे पसंद हैं।" },
    { id: 66, en: "I feel comfortable working with measurements and data.", hi: "माप और डेटा के साथ काम करना मुझे सहज लगता है।" },
    { id: 67, en: "I enjoy patient-centered or care-based roles.", hi: "रोगी-केंद्रित या देखभाल आधारित भूमिकाएँ मुझे पसंद हैं।" },
    { id: 68, en: "I feel confident taking financial decisions.", hi: "वित्तीय निर्णय लेते समय मुझे आत्मविश्वास महसूस होता है।" },
    { id: 69, en: "I enjoy debating ideas or perspectives.", hi: "विचारों या दृष्टिकोणों पर बहस करना मुझे पसंद है।" },
    { id: 70, en: "I like structured problem-solving environments.", hi: "मुझे संरचित समस्या-समाधान वाला वातावरण पसंद है।" },
    { id: 71, en: "I like long-term academic or professional growth.", hi: "मुझे दीर्घकालिक शैक्षणिक या पेशेवर विकास पसंद है।" },
    { id: 72, en: "I enjoy studying organisms or ecosystems.", hi: "मुझे जीवों या पारिस्थितिकी तंत्र का अध्ययन पसंद है।" },
    { id: 73, en: "I like roles involving trade or entrepreneurship.", hi: "व्यापार या उद्यमिता से जुड़ी भूमिकाएँ मुझे पसंद हैं।" },
    { id: 74, en: "I enjoy careers connected to culture or society.", hi: "संस्कृति या समाज से जुड़े करियर मुझे पसंद हैं।" },
    { id: 75, en: "I like careers requiring analytical thinking.", hi: "विश्लेषणात्मक सोच माँगने वाले करियर मुझे पसंद हैं।" },
    { id: 76, en: "I feel motivated by healing or preventive care.", hi: "उपचार या रोकथाम से जुड़ा काम मुझे प्रेरित करता है।" },
    { id: 77, en: "I enjoy tracking progress or performance.", hi: "प्रगति या प्रदर्शन पर नज़र रखना मुझे पसंद है।" },
    { id: 78, en: "I like influencing organizational decisions.", hi: "संगठनात्मक निर्णयों को प्रभावित करना मुझे पसंद है।" },
    { id: 79, en: "I enjoy understanding philosophies or ideologies.", hi: "दर्शन या विचारधाराओं को समझना मुझे अच्छा लगता है।" },
    { id: 80, en: "I prefer clear procedures and methods.", hi: "मुझे स्पष्ट प्रक्रियाएँ और तरीके पसंद हैं।" },
    { id: 81, en: "I enjoy solving abstract numerical challenges.", hi: "अमूर्त संख्यात्मक चुनौतियाँ सुलझाना मुझे पसंद है।" },
    { id: 82, en: "I feel fulfilled working in health-related settings.", hi: "स्वास्थ्य से जुड़े वातावरण में काम करके मुझे संतोष मिलता है।" },
    { id: 83, en: "I like managing accounts or financial documents.", hi: "मुझे खातों या वित्तीय दस्तावेज़ों का प्रबंधन पसंद है।" },
    { id: 84, en: "I enjoy roles involving social awareness.", hi: "सामाजिक जागरूकता से जुड़ी भूमिकाएँ मुझे पसंद हैं।" },
    { id: 85, en: "I like precision-based academic work.", hi: "सटीकता आधारित शैक्षणिक कार्य मुझे पसंद है।" },
    { id: 86, en: "I enjoy laboratory-based or experimental work.", hi: "प्रयोगशाला या प्रयोग आधारित काम मुझे पसंद है।" },
    { id: 87, en: "I like planning business strategies.", hi: "मुझे व्यवसायिक रणनीतियाँ बनाना पसंद है।" },
    { id: 88, en: "I enjoy research or documentation in social fields.", hi: "सामाजिक क्षेत्रों में शोध या दस्तावेज़ीकरण मुझे पसंद है।" },
    { id: 89, en: "I feel confident working with complex calculations.", hi: "जटिल गणनाओं के साथ काम करते समय मुझे आत्मविश्वास महसूस होता है।" },
    { id: 90, en: "I enjoy working in healthcare or wellness fields.", hi: "स्वास्थ्य या वेलनेस क्षेत्रों में काम करना मुझे पसंद है।" },
    { id: 91, en: "I like roles involving audits or evaluations.", hi: "ऑडिट या मूल्यांकन से जुड़ी भूमिकाएँ मुझे पसंद हैं।" },
    { id: 92, en: "I enjoy studying public policy or governance.", hi: "सार्वजनिक नीति या शासन का अध्ययन मुझे पसंद है।" },
    { id: 93, en: "I prefer careers that demand logical consistency.", hi: "तार्किक स्थिरता माँगने वाले करियर मुझे पसंद हैं।" },
    { id: 94, en: "I feel motivated by improving human health.", hi: "मानव स्वास्थ्य सुधारने से मुझे प्रेरणा मिलती है।" },
    { id: 95, en: "I enjoy financial forecasting or analysis.", hi: "वित्तीय पूर्वानुमान या विश्लेषण मुझे पसंद है।" },
    { id: 96, en: "I enjoy careers that shape social thinking.", hi: "सामाजिक सोच को आकार देने वाले करियर मुझे पसंद हैं।" },
    { id: 97, en: "I like solving theoretical problems.", hi: "सैद्धांतिक समस्याएँ सुलझाना मुझे पसंद है।" },
    { id: 98, en: "I enjoy roles related to medical or life sciences.", hi: "चिकित्सा या जीवन विज्ञान से जुड़ी भूमिकाएँ मुझे पसंद हैं।" },
    { id: 99, en: "I like understanding economic systems.", hi: "आर्थिक प्रणालियों को समझना मुझे पसंद है।" },
    { id: 100, en: "I enjoy careers that explore human society deeply.", hi: "मानव समाज को गहराई से समझने वाले करियर मुझे पसंद हैं।" }
];

let current = 1;

function loadQuestion(qId) {
    const q = questions.find(q => q.id === qId);
    if (!q) return;

    const container = document.getElementById('question-container');
    container.innerHTML = `
        <div class="question-number">
            <i class="fas fa-question-circle"></i>
            <span>Question ${q.id}/100</span>
        </div>
        <div class="question-text">
            ${q.en}
            <small>${q.hi}</small>
        </div>
        <div class="response-grid">
            <button type="button" class="btn btn-outline-primary response-btn" data-qid="${q.id}" data-value="5" onclick="selectAnswer(${q.id}, 5)">
                Very Much<br><small>(5)</small>
            </button>
            <button type="button" class="btn btn-outline-info response-btn" data-qid="${q.id}" data-value="4" onclick="selectAnswer(${q.id}, 4)">
                Mostly<br><small>(4)</small>
            </button>
            <button type="button" class="btn btn-outline-secondary response-btn" data-qid="${q.id}" data-value="3" onclick="selectAnswer(${q.id}, 3)">
                Sometimes<br><small>(3)</small>
            </button>
            <button type="button" class="btn btn-outline-warning response-btn" data-qid="${q.id}" data-value="2" onclick="selectAnswer(${q.id}, 2)">
                Rarely<br><small>(2)</small>
            </button>
            <button type="button" class="btn btn-outline-danger response-btn" data-qid="${q.id}" data-value="1" onclick="selectAnswer(${q.id}, 1)">
                Not at All<br><small>(1)</small>
            </button>
        </div>
        <input type="hidden" name="q${q.id}" id="ans-q${q.id}" value="3">
    `;

    // Highlight saved answer
    const savedValue = parseInt(document.getElementById(`ans-q${q.id}`).value) || 3;
    updateButtonState(q.id, savedValue);
    
    // Scroll to top on mobile
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function selectAnswer(qId, value) {
    document.getElementById(`ans-q${qId}`).value = value;
    updateButtonState(qId, value);
    nextQuestion();
}

function skipQuestion(qId) {
    // Keep default (3) and move on
    document.getElementById(`ans-q${qId}`).value = 3;
    updateButtonState(qId, 3);
    setTimeout(() => {
        // nextQuestion();
    }, 2000); 
    nextQuestion();
}

function updateButtonState(qId, selectedValue) {
    const buttons = document.querySelectorAll(`.response-btn[data-qid="${qId}"]`);
    buttons.forEach(btn => {
        const btnValue = parseInt(btn.getAttribute('data-value'));
        
        // Reset classes
        btn.className = 'btn response-btn';
        
        // Set base color
        if (btnValue === 5) btn.classList.add('btn-outline-primary');
        else if (btnValue === 4) btn.classList.add('btn-outline-info');
        else if (btnValue === 3) btn.classList.add('btn-outline-secondary');
        else if (btnValue === 2) btn.classList.add('btn-outline-warning');
        else btn.classList.add('btn-outline-danger');
        
        // Highlight selected
        if (btnValue === selectedValue) {
            btn.classList.add('active');
            btn.classList.remove(
                'btn-outline-primary',
                'btn-outline-info',
                'btn-outline-secondary',
                'btn-outline-warning',
                'btn-outline-danger'
            );
            if (btnValue === 5) btn.classList.add('btn-primary');
            else if (btnValue === 4) btn.classList.add('btn-info');
            else if (btnValue === 3) btn.classList.add('btn-secondary');
            else if (btnValue === 2) btn.classList.add('btn-warning');
            else btn.classList.add('btn-danger');
        }
    });
}

function nextQuestion() {
    if (current < 100) {
        current++;
        loadQuestion(current);
        updateProgress();
    }
}

function prevQuestion() {
    if (current > 1) {
        current--;
        loadQuestion(current);
        updateProgress();
    }
}

function updateProgress() {
    const percent = (current / 100) * 100;
    document.getElementById('progress-bar').style.width = percent + '%';
    document.getElementById('progress-text').textContent = `Q${current} of 100`;
    
    // Update button states
    document.getElementById('prevBtn').disabled = (current === 1);
    document.getElementById('nextBtn').classList.toggle('d-none', current === 100);
    document.getElementById('submitBtn').classList.toggle('d-none', current !== 100);
    
    // Update button text/icons for mobile
    if (current === 100) {
        document.getElementById('nextBtn').style.display = 'none';
        document.getElementById('submitBtn').style.display = 'flex';
    }
}

// Initialize
document.getElementById('nextBtn').addEventListener('click', nextQuestion);
document.getElementById('prevBtn').addEventListener('click', prevQuestion);
loadQuestion(1);
updateProgress();

// Prevent accidental zoom on iOS
document.addEventListener('gesturestart', function(e) {
    e.preventDefault();
});
</script>

</body>
</html>