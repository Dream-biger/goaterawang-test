# 🤖 CHATBOT SYSTEM DESIGN - GOA TERAWANG ECOPARK

## 1. CHATBOT OVERVIEW

### 1.1 Vision
Chatbot AI yang dapat membantu pengunjung website Goa Terawang EcoPark dengan:
- Memberikan informasi paket wisata
- Merekomendasikan wahana/fasilitas
- Menjawab pertanyaan umum
- Membantu booking/pemesanan
- Memberikan panduan lokasi

### 1.2 Current Status
```
✅ DONE: Frontend Widget (goa-chatbot-embed.js)
✅ DONE: Backend API (FastAPI)
✅ DONE: Knowledge Base (knowledge_base.json)
⏳ TODO: NLP Enhancement
⏳ TODO: Multi-language support
⏳ TODO: Advanced analytics
```

---

## 2. CHATBOT ARCHITECTURE

### 2.1 High-Level Architecture

```
┌─────────────────────────────────────────────────────────┐
│                    USER LAYER                            │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Website Visitor                                 │   │
│  │  Browser: Chrome, Firefox, Safari, Edge         │   │
│  │  Devices: Desktop, Tablet, Mobile                │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                          ↓↑ AJAX
┌─────────────────────────────────────────────────────────┐
│                  FRONTEND LAYER                          │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Chatbot Widget (goa-chatbot-embed.js)          │   │
│  │  - Bubble indicator at bottom-right              │   │
│  │  - Chat window with message history             │   │
│  │  - Input box with send button                   │   │
│  │  - Suggestion buttons                           │   │
│  │  - File: CHAT_BOT/assets/                       │   │
│  │  - Styling: CSS inline + chatbot-styles.css     │   │
│  │  - Framework: Vanilla JavaScript (No jQuery)    │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                          ↓↑ HTTP POST/GET
┌─────────────────────────────────────────────────────────┐
│                  APPLICATION LAYER                       │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Chatbot Backend (FastAPI - Python)             │   │
│  │  - Server: Uvicorn ASGI                          │   │
│  │  - Host: 127.0.0.1                              │   │
│  │  - Port: 5000                                    │   │
│  │  - File: CHAT_BOT/chatbot_api/app.py            │   │
│  │                                                   │   │
│  │  Main Components:                                │   │
│  │  ├─ Message Router                              │   │
│  │  ├─ Intent Classifier                           │   │
│  │  ├─ Response Generator                          │   │
│  │  ├─ Data Fetcher (MySQL)                        │   │
│  │  └─ Session Manager                             │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
                          ↓↑ SQL/Queries
┌─────────────────────────────────────────────────────────┐
│                   DATA LAYER                             │
│  ┌──────────────────────────────────────────────────┐   │
│  │  Knowledge Base (JSON)                           │   │
│  │  - File: knowledge_base.json                     │   │
│  │  - Format: Intent-based Q&A                      │   │
│  │  - Contains: FAQ, intents, responses             │   │
│  └──────────────────────────────────────────────────┘   │
│                                                           │
│  ┌──────────────────────────────────────────────────┐   │
│  │  MySQL Database                                  │   │
│  │  - Database: db_goatrawang                       │   │
│  │  - Tables: tb_paketwisata, tb_fasilitas, etc     │   │
│  │  - Real-time data access                        │   │
│  └──────────────────────────────────────────────────┘   │
│                                                           │
│  ┌──────────────────────────────────────────────────┐   │
│  │  External APIs (Optional)                        │   │
│  │  - Google Maps API (location)                    │   │
│  │  - Weather API (local conditions)                │   │
│  │  - Email API (booking confirmation)              │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

### 2.2 Component Breakdown

```
CHATBOT SYSTEM
│
├─ FRONTEND LAYER
│  ├─ Widget Container
│  │  ├─ Bubble Button (fixed position)
│  │  ├─ Chat Window
│  │  │  ├─ Header (greeting, close button)
│  │  │  ├─ Messages Area (bot & user messages)
│  │  │  ├─ Input Box
│  │  │  └─ Send Button
│  │  └─ Suggestion Buttons
│  │
│  ├─ Event Handlers
│  │  ├─ onClick: Open/Close widget
│  │  ├─ onSend: Send message via AJAX
│  │  └─ onReceive: Display bot response
│  │
│  └─ Styling
│     ├─ Green theme (#2d8b57, #1e5a3a)
│     ├─ Responsive (mobile-friendly)
│     └─ Animations (slide-in effect)
│
├─ BACKEND LAYER (Python FastAPI)
│  ├─ Request Receiver
│  │  └─ Validate input, check rate limits
│  │
│  ├─ NLP Engine
│  │  ├─ Tokenization
│  │  ├─ Intent Detection
│  │  ├─ Entity Extraction
│  │  └─ Similarity Matching
│  │
│  ├─ Knowledge Base Lookup
│  │  ├─ FAQ Matching
│  │  └─ Pattern Matching
│  │
│  ├─ Data Fetcher
│  │  ├─ Query MySQL (paket, fasilitas, etc)
│  │  ├─ Format Response
│  │  └─ Add Context
│  │
│  ├─ Response Generator
│  │  ├─ Generate text response
│  │  ├─ Add suggestions
│  │  └─ Format as JSON
│  │
│  └─ Session Manager
│     ├─ Store conversation history
│     ├─ User context
│     └─ Preferences
│
└─ DATA LAYER
   ├─ Static Knowledge Base (JSON)
   │  ├─ Intents
   │  ├─ Patterns
   │  ├─ Responses
   │  └─ Entities
   │
   └─ Dynamic Database (MySQL)
      ├─ Packages (real-time pricing)
      ├─ Facilities
      ├─ Reviews/Ratings
      ├─ Availability
      └─ User Sessions
```

---

## 3. CHATBOT USER FLOWS

### 3.1 User Journey - Basic Interaction

```
START
  ↓
[User akses website]
  ↓
[Chatbot Widget muncul di bottom-right]
  ├─ Bubble menunjukkan "💬"
  └─ Hover text: "Chat dengan kami"
  ↓
[User klik bubble]
  ↓
[Chat window membuka dengan animasi]
  ├─ Header: "Goa Terawang EcoPark"
  ├─ Greeting: "Halo! Ada yang bisa kami bantu?"
  └─ Suggestion buttons: ["Lihat paket", "Info fasilitas", "Hubungi kami"]
  ↓
[User melihat input box & mengetik pertanyaan]
  ├─ Contoh: "Berapa harga paket meeting?"
  └─ Character counter (optional)
  ↓
[User tekan Enter atau klik Send]
  ↓
[Frontend AJAX POST]
  ├─ URL: http://127.0.0.1:5000/chat
  ├─ Payload: {"message": "Berapa harga paket meeting?"}
  └─ Timeout: 30 detik
  ↓
[Backend process message]
  ├─ Analyze intent: "price_inquiry"
  ├─ Extract entities: ["paket meeting"]
  ├─ Query database untuk harga
  └─ Generate response
  ↓
[Backend return response JSON]
  ├─ response: "Paket meeting kami mulai dari..."
  ├─ suggestions: ["Lihat detail", "Booking sekarang"]
  └─ confidence: 0.95
  ↓
[Frontend display bot message]
  ├─ Message dengan timestamp
  ├─ Avatar bot
  └─ Suggestion buttons di bawah
  ↓
[User lihat response & bisa:
  ├─ Klik suggestion → baru pertanyaan
  ├─ Ketik pertanyaan baru
  ├─ Close widget
  └─ Share chat history (optional)]
  ↓
END
```

### 3.2 Advanced Flow - Multi-turn Conversation

```
User: "Berapa harga paket meeting?"
  ↓ Bot: "Paket meeting mulai dari Rp. 107.250/pax. Berapa jumlah peserta Anda?"
  ↓ User: "50 orang"
  ↓ Bot: "Untuk 50 orang = Rp. 5.362.500. Fasilitas apa saja yang Anda butuhkan?"
  ↓ User: "Mau dengan catering dan dokumentasi"
  ↓ Bot: "Baik, paket meeting 50 orang + catering + dokumentasi. Total estimasi Rp. 6-7 juta. Mau booking atau lihat detail?"
  ↓ User: "Mau lihat detail dulu"
  ↓ Bot: [Display detail paket + link ke halaman detail]
```

---

## 4. INTENT CLASSIFICATION SYSTEM

### 4.1 Intent Categories

```
ROOT INTENTS
│
├─ GREETING_INTENT
│  ├─ "Halo", "Hi", "Assalamualaikum"
│  └─ Response: "Halo! Selamat datang di Goa Terawang..."
│
├─ PACKAGE_INTENT
│  ├─ harga_paket: "berapa harga", "price"
│  ├─ detail_paket: "info paket", "describe package"
│  ├─ list_paket: "paket apa saja", "show all packages"
│  └─ booking_paket: "mau booking", "reserved"
│
├─ FACILITY_INTENT
│  ├─ list_fasilitas: "fasilitas apa saja"
│  ├─ detail_fasilitas: "info wahana ATV"
│  └─ foto_fasilitas: "foto fasilitas"
│
├─ REVIEW_INTENT
│  ├─ lihat_review: "review pengunjung"
│  ├─ rating_lokasi: "rating berapa"
│  └─ testimoni: "cerita pengunjung"
│
├─ LOCATION_INTENT
│  ├─ alamat_lokasi: "di mana lokasinya"
│  ├─ jarak_lokasi: "jarak dari kota"
│  └─ rute_lokasi: "rute perjalanan"
│
├─ BOOKING_INTENT
│  ├─ booking_online: "booking online"
│  ├─ booking_via_wa: "booking WhatsApp"
│  └─ booking_call: "booking via telepon"
│
├─ CONTACT_INTENT
│  ├─ hubungi_via_wa: "hubungi WhatsApp"
│  ├─ hubungi_phone: "nomor telepon"
│  └─ hubungi_email: "email contact"
│
├─ OPERATION_INTENT
│  ├─ jam_operasional: "jam berapa buka"
│  ├─ hari_libur: "buka hari apa saja"
│  └─ musim_ramai: "kapan paling ramai"
│
└─ GENERAL_INTENT
   ├─ thank_you: "terima kasih", "thanks"
   ├─ not_understood: "tidak paham", "???", random text
   ├─ help: "bantuan", "help"
   └─ goodbye: "bye", "sampai jumpa"
```

### 4.2 Intent Detection Algorithm

```python
def detect_intent(user_message):
    """
    1. Normalize input (lowercase, remove punctuation)
    2. Tokenize message
    3. Calculate similarity dengan setiap intent
    4. Return intent dengan similarity tertinggi
    """
    
    # Example pseudo-code
    message = normalize(user_message)  # "Berapa harga paket meeting?"
    
    # Calculate similarity scores
    scores = {}
    for intent in knowledge_base.intents:
        for pattern in intent.patterns:
            score = calculate_similarity(message, pattern)
            scores[intent.tag] = max(score, scores.get(intent.tag, 0))
    
    # Find best match
    best_intent = max(scores, key=scores.get)
    confidence = scores[best_intent]
    
    return {
        "intent": best_intent,
        "confidence": confidence,
        "entities": extract_entities(message, best_intent)
    }
```

### 4.3 Similarity Matching Methods

```
METHOD 1: Keyword Matching (Simple)
- Cek apakah user input mengandung keywords
- Contoh: "harga" → intent "harga_paket"
- Pros: Cepat, akurat untuk kalimat simple
- Cons: Tidak fleksibel untuk variasi bahasa

METHOD 2: String Similarity (Levenshtein Distance)
- Hitung edit distance antara input dan patterns
- Contoh: "brapaa harga" vs "berapa harga" → 85% match
- Pros: Tolerant dengan typo
- Cons: Slow untuk banyak patterns

METHOD 3: Semantic Similarity (Recommended Future)
- Gunakan word embeddings (Word2Vec, FastText)
- Map user input & patterns ke vector space
- Hitung cosine similarity
- Pros: Paham konteks & variasi bahasa
- Cons: Butuh training data & computational power

METHOD 4: Hybrid Approach (Current Implementation)
- Kombinasi keyword matching + string similarity
- Weighted scoring
- Fallback untuk ambiguous cases
```

---

## 5. DATABASE DESIGN FOR CHATBOT

### 5.1 Tables Used by Chatbot

#### Table 1: tb_paketwisata (Existing)
```sql
id_paket | nama_paket | fasilitas | deskripsi_paket | harga_paket | foto_paket
---------|-----------|-----------|-----------------|-------------|----------
1        | Meeting   | ...       | ...             | Rp.107.250 | foto.jpg
```
**Chatbot Access**: Get package info, pricing, facilities

#### Table 2: tb_fasilitas (Existing)
```sql
id_fas | nama_fas | deskripsi | logo_fas | gambar_fas
-------|---------|-----------|----------|----------
11     | Mushola | ...       | ...      | foto.jpg
```
**Chatbot Access**: Facility info & descriptions

#### Table 3: tb_saran (Existing)
```sql
id_saran | nama | pesan | tanggal | email | gambar
---------|------|-------|---------|-------|------
```
**Chatbot Access**: Recent reviews for recommendation

#### Table 4: tb_chatbot_sessions (NEW - Recommended)
```sql
CREATE TABLE tb_chatbot_sessions (
  session_id VARCHAR(255) PRIMARY KEY,
  user_id VARCHAR(255),
  start_time DATETIME,
  end_time DATETIME,
  message_count INT,
  user_agent VARCHAR(500),
  ip_address VARCHAR(45),
  device_type VARCHAR(50)  -- mobile, tablet, desktop
);

Example:
session_id | user_id | start_time | end_time | msg_count
-----------|---------|-----------|----------|----------
abc123xyz  | NULL    | 2026-05-02| ...      | 5
```

#### Table 5: tb_chatbot_messages (NEW - Recommended)
```sql
CREATE TABLE tb_chatbot_messages (
  message_id INT PRIMARY KEY AUTO_INCREMENT,
  session_id VARCHAR(255) FOREIGN KEY,
  message_type ENUM('user', 'bot'),
  message_text TEXT,
  intent VARCHAR(100),
  confidence FLOAT,
  timestamp DATETIME,
  response_time_ms INT
);

Example:
msg_id | session_id | type | message | intent | confidence | time
-------|-----------|------|---------|--------|-----------|------
1      | abc123xyz | user | Berapa harga? | harga_paket | 0.95 | ...
2      | abc123xyz | bot  | Paket meeting... | - | - | ...
```

#### Table 6: tb_chatbot_intents (NEW - Optional)
```sql
CREATE TABLE tb_chatbot_intents (
  intent_id INT PRIMARY KEY AUTO_INCREMENT,
  intent_name VARCHAR(100) UNIQUE,
  description TEXT,
  sample_patterns TEXT,  -- JSON array
  hit_count INT,
  last_used DATETIME
);
```

### 5.2 Recommended Database Updates

```sql
-- Add indexes for performance
ALTER TABLE tb_chatbot_sessions ADD INDEX idx_session_id (session_id);
ALTER TABLE tb_chatbot_sessions ADD INDEX idx_start_time (start_time);
ALTER TABLE tb_chatbot_messages ADD INDEX idx_session_id (session_id);
ALTER TABLE tb_chatbot_messages ADD INDEX idx_timestamp (timestamp);

-- Add foreign key
ALTER TABLE tb_chatbot_messages 
ADD CONSTRAINT fk_session 
FOREIGN KEY (session_id) REFERENCES tb_chatbot_sessions(session_id);

-- Create view untuk analytics
CREATE VIEW chatbot_analytics AS
SELECT 
  DATE(s.start_time) as date,
  COUNT(DISTINCT s.session_id) as total_sessions,
  SUM(s.message_count) as total_messages,
  AVG(s.message_count) as avg_messages_per_session
FROM tb_chatbot_sessions s
GROUP BY DATE(s.start_time);
```

---

## 6. KNOWLEDGE BASE STRUCTURE

### 6.1 knowledge_base.json Format

```json
{
  "metadata": {
    "version": "1.0",
    "last_updated": "2026-05-02",
    "language": "id",
    "total_intents": 25,
    "total_patterns": 150
  },
  
  "intents": [
    {
      "tag": "harga_paket",
      "patterns": [
        "berapa harga paket",
        "price paket",
        "biaya paket berapa",
        "paket berapa harganya",
        "harga paket meeting",
        "paket paling murah",
        "paket termahal",
        "harga mulai dari"
      ],
      "responses": [
        "Paket wisata kami memiliki berbagai pilihan harga. Untuk informasi terlengkap, silakan hubungi kami di WhatsApp.",
        "Kami menawarkan beberapa paket dengan harga yang kompetitif. Paket meeting mulai dari Rp. 107.250 per pax."
      ],
      "confidence_threshold": 0.7,
      "requires_db_query": true,
      "query_table": "tb_paketwisata",
      "response_format": "list"
    },
    
    {
      "tag": "detail_paket",
      "patterns": [
        "detail paket apa saja",
        "fasilitas paket meeting",
        "apa saja yang termasuk",
        "paket apa yang tersedia",
        "jelaskan paket"
      ],
      "responses": [
        "Paket kami dilengkapi dengan berbagai fasilitas menarik. Berikut detailnya:",
        "Setiap paket sudah termasuk fasilitas lengkap..."
      ],
      "requires_db_query": true,
      "query_table": "tb_paketwisata",
      "response_format": "detailed"
    },
    
    {
      "tag": "greeting",
      "patterns": [
        "halo",
        "hi",
        "assalamualaikum",
        "pagi",
        "siang",
        "malam"
      ],
      "responses": [
        "Halo! Selamat datang di Goa Terawang EcoPark. Ada yang bisa kami bantu?",
        "Halo! 👋 Apa yang bisa saya bantu untuk Anda hari ini?"
      ],
      "requires_db_query": false,
      "response_format": "simple"
    },
    
    {
      "tag": "not_understood",
      "patterns": [],
      "responses": [
        "Maaf, saya tidak begitu mengerti. Bisa jelaskan lebih detail?",
        "Pertanyaan Anda kurang jelas. Apakah Anda ingin tahu tentang: Paket Wisata? Fasilitas? Atau Booking?"
      ],
      "confidence_threshold": 0.5,
      "requires_db_query": false,
      "response_format": "simple",
      "is_fallback": true
    }
  ],
  
  "entities": {
    "package_names": [
      "paket meeting",
      "paket fun games",
      "paket senam",
      "paket piknik"
    ],
    "facilities": [
      "mushola",
      "toiletparkir",
      "wahana atv",
      "cafe dago"
    ],
    "contact_methods": [
      "whatsapp",
      "telepon",
      "email"
    ]
  },
  
  "constants": {
    "business_hours": "09:00 - 17:00",
    "phone": "+62 82339505511",
    "whatsapp": "+62 82339505511",
    "email": "goaterawangecopark@gmail.com",
    "address": "Goa Terawang, Blora, Jawa Tengah",
    "google_maps_url": "https://maps.app.goo.gl/..."
  }
}
```

### 6.2 Knowledge Base Maintenance

```yaml
Update Frequency:
  - Prices: Monthly (atau saat ada promo)
  - Facilities: Quarterly
  - Contact Info: As needed
  - Patterns: Bi-weekly (based on user queries)

Version Control:
  - Keep backup: knowledge_base.v1.0.json
  - Test before deploy to production
  - Document changes in changelog

Performance:
  - Load into memory on app startup
  - Cache frequently accessed intents
  - Lazy load for large knowledge bases
```

---

## 7. RESPONSE GENERATION STRATEGY

### 7.1 Response Types

#### Type 1: Static Response
```
Intent: greeting
Query: "Halo"
Response: "Halo! Selamat datang di Goa Terawang EcoPark"
Processing: Simple lookup, no database
```

#### Type 2: Template-based Response with Data
```
Intent: harga_paket
Query: "Berapa harga paket meeting?"
Template: "Paket {package_name} kami mulai dari {price} per pax dengan fasilitas {facilities}"
Processing: 
  1. Extract entity: package_name = "meeting"
  2. Query: SELECT * FROM tb_paketwisata WHERE nama_paket LIKE '%meeting%'
  3. Fill template dengan data dari DB
  4. Return formatted response
```

#### Type 3: List-based Response
```
Intent: list_fasilitas
Query: "Fasilitas apa saja?"
Processing:
  1. Query: SELECT * FROM tb_fasilitas
  2. Format as readable list
  3. Add emoji/icons
  4. Include "Learn More" links
  
Response Format:
"Fasilitas kami yang tersedia:
✅ Mushola - Tempat beribadah untuk umat muslim
🚗 Parkir - Tempat parkir motor, mobil, dan bus
🏄 Wahana ATV - Sewa ATV dengan harga Rp. 25.000
☕ Cafe Dago - Cafe di dalam goa dengan menu lengkap
dan lainnya...

Ingin tahu detail fasilitas tertentu?"
```

#### Type 4: Context-aware Response
```
Intent: booking_paket
Previous Query: User baru saja tanya harga paket meeting
Context: {
  last_intent: "harga_paket",
  mentioned_package: "paket meeting",
  user_count: null
}

Response: "Baik, Anda tertarik dengan paket meeting. 
Berapa jumlah peserta Anda?"

Processing:
  1. Maintain conversation context/state
  2. Reference previous messages
  3. Ask follow-up questions
  4. Build conversation memory
```

### 7.2 Response Selection Algorithm

```python
def generate_response(intent_data):
    """
    1. Check if intent requires database query
    2. Query database if needed
    3. Select appropriate response template
    4. Format response with data
    5. Add suggestions/next steps
    6. Return formatted JSON
    """
    
    response_obj = {
        "response": "",
        "suggestions": [],
        "confidence": intent_data["confidence"],
        "timestamp": datetime.now(),
        "next_actions": []
    }
    
    # Step 1: Get response template
    templates = knowledge_base.get_responses(intent_data["tag"])
    selected_template = random.choice(templates)
    
    # Step 2: Query database if needed
    if intent_data["requires_db_query"]:
        db_data = query_database(
            table=intent_data["query_table"],
            filters=intent_data["entities"]
        )
        response_obj["response"] = format_template(selected_template, db_data)
    else:
        response_obj["response"] = selected_template
    
    # Step 3: Add suggestions based on intent
    response_obj["suggestions"] = get_suggestions(intent_data["tag"])
    
    # Step 4: Log for analytics
    log_interaction(intent_data, response_obj)
    
    return response_obj
```

---

## 8. FRONTEND WIDGET ARCHITECTURE

### 8.1 Widget File Structure

File: `CHAT_BOT/assets/goa-chatbot-embed.js`

```javascript
// IIFE (Immediately Invoked Function Expression) untuk scope isolation
(function() {
  'use strict';
  
  // Configuration
  const CONFIG = {
    API_URL: 'http://127.0.0.1:5000/chat',
    TIMEOUT: 30000,
    THEME: 'green',  // brand color
    POSITION: 'bottom-right',
    COLLAPSED_INITIALLY: true
  };
  
  // Main Widget Class
  class ChatbotWidget {
    constructor(config) {
      this.config = { ...CONFIG, ...config };
      this.sessionId = this.generateSessionId();
      this.messages = [];
      this.isOpen = !config.COLLAPSED_INITIALLY;
      this.init();
    }
    
    // Initialize widget
    init() {
      this.createStyles();
      this.createElements();
      this.attachEventListeners();
      this.showGreeting();
    }
    
    // Create CSS styles
    createStyles() { /* ... */ }
    
    // Create HTML elements
    createElements() { /* ... */ }
    
    // Attach event listeners
    attachEventListeners() { /* ... */ }
    
    // Send message to backend
    async sendMessage(userMessage) { /* ... */ }
    
    // Display bot response
    displayBotMessage(botResponse) { /* ... */ }
    
    // Handle errors
    handleError(error) { /* ... */ }
  }
  
  // Initialize on page load
  document.addEventListener('DOMContentLoaded', function() {
    new ChatbotWidget();
  });
})();
```

### 8.2 Widget Life Cycle

```
1. Page Load
   ↓
2. Script Executed
   ↓
3. IIFE Triggered
   ↓
4. DOM Content Loaded Event
   ↓
5. Widget Constructor Called
   ↓
6. Styles Injected
   ↓
7. HTML Elements Created
   ↓
8. Event Listeners Attached
   ↓
9. Greeting Message Shown
   ↓
10. Widget Ready for Interaction
```

### 8.3 Widget Styling

```css
/* Main Container */
.goa-chatbot-bubble {
  position: fixed;
  bottom: 20px;
  right: 20px;
  z-index: 9999;
  font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto;
}

/* Bubble Button */
.goa-chatbot-btn {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: linear-gradient(135deg, #2d8b57, #1e5a3a);  /* Green theme */
  color: white;
  border: none;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
  transition: all 0.3s ease;
}

.goa-chatbot-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 16px rgba(0,0,0,0.2);
}

/* Chat Window */
.goa-chatbot-window {
  position: absolute;
  bottom: 80px;
  right: 0;
  width: 420px;
  height: 600px;
  background: white;
  border-radius: 12px;
  box-shadow: 0 10px 40px rgba(0,0,0,0.2);
  display: none;
  flex-direction: column;
  animation: goa-slideIn 0.3s ease;
}

/* Messages Area */
.goa-chatbot-messages {
  flex: 1;
  overflow-y: auto;
  padding: 12px;
  background: #f8fbf9;
}

.goa-msg-bot {
  background: #e8f5e9;
  border-left: 4px solid #2d8b57;
  margin: 12px 0;
}

.goa-msg-user {
  background: #2d8b57;
  color: white;
  text-align: right;
}

/* Responsive */
@media (max-width: 768px) {
  .goa-chatbot-window {
    width: 90vw;
    height: 80vh;
    bottom: 60px;
    right: 10px;
  }
}
```

---

## 9. IMPLEMENTATION CHECKLIST

### Phase 1: Foundation (Week 1)
- [x] Frontend widget (goa-chatbot-embed.js)
- [x] Backend API (FastAPI)
- [x] Knowledge base (JSON)
- [ ] Database schema for sessions & messages
- [ ] Basic intent detection

### Phase 2: Enhancement (Week 2)
- [ ] Multi-turn conversation support
- [ ] Entity extraction
- [ ] Context management
- [ ] Error handling & fallbacks
- [ ] Analytics dashboard

### Phase 3: Advanced (Week 3+)
- [ ] NLP improvements (similarity matching)
- [ ] Machine learning model training
- [ ] Sentiment analysis
- [ ] A/B testing
- [ ] Multi-language support

---

## 10. TESTING STRATEGY

### Test Cases

```gherkin
Feature: Chatbot Package Information

Scenario: User asks for package price
  Given chatbot is open
  When user sends message "Berapa harga paket meeting?"
  Then bot responds with price information
  And suggestions are shown

Scenario: User asks unknown question
  Given chatbot is open
  When user sends message "Berapa berat planet Jupiter?"
  Then bot responds with fallback message
  And suggests related topics

Scenario: Widget opens/closes correctly
  Given user is on website
  When user clicks chatbot bubble
  Then chat window opens with animation
  When user clicks close button
  Then window closes smoothly
```

### Performance Testing

```
Metrics:
- Response time: < 2 seconds
- Widget load time: < 500ms
- Database query time: < 1 second
- API availability: > 99%

Load Testing:
- 100 concurrent users
- 10 messages per user
- Monitor CPU, memory, response times
```

---

## 11. DEPLOYMENT & MONITORING

### Deployment Steps

```bash
# 1. Prepare Python environment
cd CHAT_BOT/chatbot_api
python -m venv venv
venv\Scripts\activate
pip install -r requirements.txt

# 2. Update knowledge base
# Edit knowledge_base.json with latest info

# 3. Run FastAPI server
python app.py

# 4. Verify widget on website
# Test on: http://localhost/goaterawang/

# 5. Check browser console (F12)
# Should see no JavaScript errors
```

### Monitoring

```
Key Metrics:
1. API Response Time
2. Error Rate (4xx, 5xx)
3. User Engagement (sessions, messages)
4. Intent Classification Accuracy
5. Server Resource Usage (CPU, Memory, Disk)

Tools:
- Python logging module
- FastAPI middleware for metrics
- Google Analytics (optional)
- Custom dashboard (tb_chatbot_analytics view)
```

---

**Document Version**: 1.0  
**Last Updated**: May 2, 2026  
**Status**: In Development
