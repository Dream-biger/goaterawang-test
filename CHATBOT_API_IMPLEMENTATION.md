# 🔧 CHATBOT API & IMPLEMENTATION GUIDE

## 1. FASTAPI APPLICATION STRUCTURE

### 1.1 File Organization

```
CHAT_BOT/chatbot_api/
│
├── app.py                    ← Main FastAPI application
├── paket_data.py            ← Database query functions
├── knowledge_base.json      ← Intent & pattern definitions
├── requirements.txt         ← Python dependencies
├── .env                     ← Environment variables
├── .env.example             ← Template for .env
├── venv/                    ← Virtual environment
│   └── Lib/site-packages/   ← Installed packages
│
├── tests/                   ← Unit tests (optional)
│   ├── test_intents.py
│   └── test_api.py
│
├── logs/                    ← Application logs
│   └── chatbot.log
│
└── README.md               ← API documentation
```

### 1.2 Directory Setup

```bash
# Create project structure
mkdir -p CHAT_BOT/chatbot_api/tests
mkdir -p CHAT_BOT/chatbot_api/logs

# Create .env.example
cat > .env.example <<EOF
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=db_goatrawang
API_PORT=5000
API_HOST=127.0.0.1
LOG_LEVEL=INFO
CORS_ORIGINS=http://localhost,http://localhost:8000
EOF
```

---

## 2. APP.PY - MAIN APPLICATION

### 2.1 Basic Structure

```python
# CHAT_BOT/chatbot_api/app.py

from fastapi import FastAPI, HTTPException, Request
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from datetime import datetime
import json
import logging
import os
from typing import Optional, List, Dict, Any
from dotenv import load_dotenv

import paket_data  # Custom module untuk database queries

# Load environment variables
load_dotenv()

# Initialize FastAPI app
app = FastAPI(
    title="Goa Terawang Chatbot API",
    description="API untuk chatbot Goa Terawang EcoPark",
    version="1.0.0"
)

# Configure CORS
origins = os.getenv("CORS_ORIGINS", "http://localhost").split(",")
app.add_middleware(
    CORSMiddleware,
    allow_origins=origins,
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Setup logging
logging.basicConfig(
    filename='logs/chatbot.log',
    level=logging.INFO,
    format='%(asctime)s - %(levelname)s - %(message)s'
)
logger = logging.getLogger(__name__)

# Load knowledge base
with open('knowledge_base.json', 'r', encoding='utf-8') as f:
    KNOWLEDGE_BASE = json.load(f)

# Session storage (in-memory, can upgrade to Redis)
SESSIONS = {}
```

### 2.2 Data Models (Pydantic)

```python
# Request/Response Models
class MessageRequest(BaseModel):
    message: str
    session_id: Optional[str] = None
    context: Optional[Dict[str, Any]] = None
    user_id: Optional[str] = None
    
    class Config:
        example = {
            "message": "Berapa harga paket meeting?",
            "session_id": "abc123xyz",
            "context": {}
        }

class MessageResponse(BaseModel):
    status: str
    response: str
    suggestions: List[str]
    intent: str
    confidence: float
    timestamp: str
    session_id: str
    
    class Config:
        example = {
            "status": "success",
            "response": "Paket meeting kami mulai dari Rp. 107.250...",
            "suggestions": ["Lihat detail", "Booking sekarang"],
            "intent": "harga_paket",
            "confidence": 0.95,
            "timestamp": "2026-05-02T10:30:45Z",
            "session_id": "abc123xyz"
        }

class ErrorResponse(BaseModel):
    status: str
    message: str
    code: str
    timestamp: str

class HealthResponse(BaseModel):
    status: str
    api_version: str
    database: str
    timestamp: str
```

### 2.3 Utility Functions

```python
import uuid
from difflib import SequenceMatcher
import string

def generate_session_id():
    """Generate unique session ID"""
    return str(uuid.uuid4())

def normalize_text(text: str) -> str:
    """Normalize text: lowercase, remove punctuation"""
    text = text.lower().strip()
    text = text.translate(str.maketrans('', '', string.punctuation))
    return text

def calculate_similarity(text1: str, text2: str) -> float:
    """Calculate string similarity using SequenceMatcher"""
    return SequenceMatcher(None, text1, text2).ratio()

def detect_intent(user_message: str) -> Dict[str, Any]:
    """
    Detect intent from user message
    
    Steps:
    1. Normalize message
    2. Match against patterns in knowledge base
    3. Return best matching intent with confidence
    """
    normalized_msg = normalize_text(user_message)
    
    best_match = {
        "tag": "not_understood",
        "confidence": 0.0,
        "entities": []
    }
    
    # Search through intents
    for intent in KNOWLEDGE_BASE['intents']:
        for pattern in intent.get('patterns', []):
            normalized_pattern = normalize_text(pattern)
            
            # Keyword matching (if pattern appears in message)
            if normalized_pattern in normalized_msg:
                best_match = {
                    "tag": intent['tag'],
                    "confidence": 0.9,
                    "entities": extract_entities(user_message, intent['tag'])
                }
                return best_match
            
            # String similarity matching
            similarity = calculate_similarity(normalized_msg, normalized_pattern)
            if similarity > best_match['confidence']:
                best_match = {
                    "tag": intent['tag'],
                    "confidence": similarity,
                    "entities": extract_entities(user_message, intent['tag'])
                }
    
    return best_match

def extract_entities(message: str, intent_tag: str) -> List[str]:
    """Extract entities from message based on intent"""
    entities = []
    
    # Check for known entities
    if intent_tag in ['harga_paket', 'detail_paket', 'booking_paket']:
        for package in KNOWLEDGE_BASE['entities']['package_names']:
            if package.lower() in message.lower():
                entities.append(package)
    
    if intent_tag in ['list_fasilitas', 'detail_fasilitas']:
        for facility in KNOWLEDGE_BASE['entities']['facilities']:
            if facility.lower() in message.lower():
                entities.append(facility)
    
    return entities

def get_response_template(intent_tag: str) -> str:
    """Get response template for intent"""
    for intent in KNOWLEDGE_BASE['intents']:
        if intent['tag'] == intent_tag:
            responses = intent.get('responses', [])
            if responses:
                import random
                return random.choice(responses)
    
    return "Maaf, saya tidak mengerti pertanyaan Anda."

def get_suggestions(intent_tag: str) -> List[str]:
    """Get suggestion buttons for next action"""
    suggestions_map = {
        'harga_paket': ['Lihat detail paket', 'Booking sekarang', 'Lihat fasilitas'],
        'detail_paket': ['Booking sekarang', 'Lihat harga', 'Hubungi kami'],
        'greeting': ['Lihat paket wisata', 'Info fasilitas', 'Chat dengan admin'],
        'not_understood': ['Lihat paket', 'Info fasilitas', 'Hubungi kami']
    }
    return suggestions_map.get(intent_tag, ['Bantuan lebih lanjut', 'Hubungi admin'])
```

---

## 3. API ENDPOINTS

### 3.1 POST /chat - Send Message

```python
@app.post("/chat", response_model=MessageResponse)
async def chat(request: MessageRequest):
    """
    Process user message and return bot response
    
    Flow:
    1. Validate input
    2. Create/get session
    3. Detect intent
    4. Query database if needed
    5. Generate response
    6. Store in session history
    7. Return response
    """
    
    try:
        # 1. Validate input
        if not request.message or len(request.message.strip()) == 0:
            raise HTTPException(
                status_code=400,
                detail={"error": "Message is required"}
            )
        
        if len(request.message) > 1000:
            raise HTTPException(
                status_code=400,
                detail={"error": "Message too long (max 1000 chars)"}
            )
        
        # 2. Create/get session
        session_id = request.session_id or generate_session_id()
        if session_id not in SESSIONS:
            SESSIONS[session_id] = {
                "messages": [],
                "created_at": datetime.now(),
                "user_id": request.user_id
            }
        
        # 3. Detect intent
        intent_data = detect_intent(request.message)
        
        # 4. Query database if needed
        intent_config = next(
            (i for i in KNOWLEDGE_BASE['intents'] if i['tag'] == intent_data['tag']),
            None
        )
        
        db_data = None
        if intent_config and intent_config.get('requires_db_query'):
            try:
                query_type = intent_config.get('query_table')
                if query_type == 'tb_paketwisata':
                    db_data = paket_data.get_packages(
                        filters=intent_data.get('entities')
                    )
                elif query_type == 'tb_fasilitas':
                    db_data = paket_data.get_facilities()
                elif query_type == 'tb_saran':
                    db_data = paket_data.get_reviews(limit=5)
            except Exception as e:
                logger.error(f"Database query error: {str(e)}")
                # Use fallback response
                intent_data['tag'] = 'not_understood'
        
        # 5. Generate response
        response_template = get_response_template(intent_data['tag'])
        
        if db_data:
            bot_response = format_response(response_template, db_data)
        else:
            bot_response = response_template
        
        # 6. Store in session
        SESSIONS[session_id]['messages'].append({
            "type": "user",
            "content": request.message,
            "timestamp": datetime.now().isoformat()
        })
        SESSIONS[session_id]['messages'].append({
            "type": "bot",
            "content": bot_response,
            "intent": intent_data['tag'],
            "timestamp": datetime.now().isoformat()
        })
        
        # 7. Return response
        logger.info(f"[Session {session_id}] Intent: {intent_data['tag']}, Confidence: {intent_data['confidence']}")
        
        return MessageResponse(
            status="success",
            response=bot_response,
            suggestions=get_suggestions(intent_data['tag']),
            intent=intent_data['tag'],
            confidence=intent_data['confidence'],
            timestamp=datetime.now().isoformat(),
            session_id=session_id
        )
    
    except HTTPException:
        raise
    except Exception as e:
        logger.error(f"Unexpected error: {str(e)}")
        raise HTTPException(
            status_code=500,
            detail={
                "error": "Internal server error",
                "message": str(e) if os.getenv("DEBUG") == "True" else "Unknown error"
            }
        )
```

### 3.2 GET /packages - List All Packages

```python
@app.get("/packages")
async def get_all_packages():
    """Get list of all packages from database"""
    try:
        packages = paket_data.get_packages()
        return {
            "status": "success",
            "data": packages,
            "total": len(packages),
            "timestamp": datetime.now().isoformat()
        }
    except Exception as e:
        logger.error(f"Error fetching packages: {str(e)}")
        raise HTTPException(status_code=500, detail="Failed to fetch packages")
```

### 3.3 GET /facilities - List All Facilities

```python
@app.get("/facilities")
async def get_all_facilities():
    """Get list of all facilities"""
    try:
        facilities = paket_data.get_facilities()
        return {
            "status": "success",
            "data": facilities,
            "total": len(facilities),
            "timestamp": datetime.now().isoformat()
        }
    except Exception as e:
        logger.error(f"Error fetching facilities: {str(e)}")
        raise HTTPException(status_code=500, detail="Failed to fetch facilities")
```

### 3.4 GET /reviews - Get Recent Reviews

```python
@app.get("/reviews")
async def get_reviews(limit: int = 5):
    """Get recent customer reviews for recommendations"""
    try:
        reviews = paket_data.get_reviews(limit=limit)
        return {
            "status": "success",
            "reviews": reviews,
            "total": len(reviews),
            "timestamp": datetime.now().isoformat()
        }
    except Exception as e:
        logger.error(f"Error fetching reviews: {str(e)}")
        raise HTTPException(status_code=500, detail="Failed to fetch reviews")
```

### 3.5 GET /health - Health Check

```python
@app.get("/health")
async def health_check():
    """Health check endpoint"""
    db_status = "ok"
    try:
        # Test database connection
        paket_data.test_connection()
    except Exception as e:
        db_status = f"error: {str(e)}"
        logger.warning(f"Database connection issue: {str(e)}")
    
    return {
        "status": "ok",
        "api_version": "1.0.0",
        "database": db_status,
        "timestamp": datetime.now().isoformat()
    }
```

### 3.6 GET /session/{session_id} - Get Session History

```python
@app.get("/session/{session_id}")
async def get_session(session_id: str):
    """Get conversation history for a session"""
    if session_id not in SESSIONS:
        raise HTTPException(status_code=404, detail="Session not found")
    
    session = SESSIONS[session_id]
    return {
        "status": "success",
        "session_id": session_id,
        "messages": session['messages'],
        "created_at": session['created_at'].isoformat(),
        "message_count": len(session['messages'])
    }
```

---

## 4. PAKET_DATA.PY - DATABASE FUNCTIONS

### 4.1 Database Connection

```python
# CHAT_BOT/chatbot_api/paket_data.py

import mysql.connector
import logging
import os
from dotenv import load_dotenv

load_dotenv()

logger = logging.getLogger(__name__)

# Database configuration
DB_CONFIG = {
    'host': os.getenv('DB_HOST', 'localhost'),
    'user': os.getenv('DB_USER', 'root'),
    'password': os.getenv('DB_PASS', ''),
    'database': os.getenv('DB_NAME', 'db_goatrawang'),
    'auth_plugin': 'mysql_native_password'
}

def get_connection():
    """Get database connection"""
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        return conn
    except mysql.connector.Error as err:
        logger.error(f"Database connection error: {err}")
        raise

def test_connection():
    """Test database connection"""
    try:
        conn = get_connection()
        conn.close()
        return True
    except Exception as e:
        logger.error(f"Connection test failed: {str(e)}")
        raise
```

### 4.2 Query Functions

```python
def get_packages(filters=None):
    """
    Get packages from database
    
    Args:
        filters: list of entity names to filter
    
    Returns:
        list of package dictionaries
    """
    try:
        conn = get_connection()
        cursor = conn.cursor(dictionary=True)
        
        query = "SELECT id_paket, nama_paket, harga_paket, deskripsi_paket, fasilitas FROM tb_paketwisata"
        
        # Optional: filter by name
        if filters and len(filters) > 0:
            package_names = "', '".join(filters)
            query += f" WHERE nama_paket LIKE '%{package_names}%'"
        
        cursor.execute(query)
        result = cursor.fetchall()
        
        cursor.close()
        conn.close()
        
        return result
    
    except mysql.connector.Error as err:
        logger.error(f"Error fetching packages: {err}")
        raise

def get_facilities():
    """Get all facilities"""
    try:
        conn = get_connection()
        cursor = conn.cursor(dictionary=True)
        
        query = "SELECT id_fas, nama_fas, deskripsi FROM tb_fasilitas"
        cursor.execute(query)
        result = cursor.fetchall()
        
        cursor.close()
        conn.close()
        
        return result
    
    except mysql.connector.Error as err:
        logger.error(f"Error fetching facilities: {err}")
        raise

def get_reviews(limit=5):
    """Get recent reviews"""
    try:
        conn = get_connection()
        cursor = conn.cursor(dictionary=True)
        
        query = f"""
            SELECT id_saran, nama, pesan, tanggal, email 
            FROM tb_saran 
            ORDER BY tanggal DESC 
            LIMIT {limit}
        """
        cursor.execute(query)
        result = cursor.fetchall()
        
        cursor.close()
        conn.close()
        
        return result
    
    except mysql.connector.Error as err:
        logger.error(f"Error fetching reviews: {err}")
        raise

def search_packages(keyword):
    """Search packages by keyword"""
    try:
        conn = get_connection()
        cursor = conn.cursor(dictionary=True)
        
        query = """
            SELECT * FROM tb_paketwisata 
            WHERE nama_paket LIKE %s OR deskripsi_paket LIKE %s
        """
        pattern = f"%{keyword}%"
        cursor.execute(query, (pattern, pattern))
        result = cursor.fetchall()
        
        cursor.close()
        conn.close()
        
        return result
    
    except mysql.connector.Error as err:
        logger.error(f"Error searching packages: {err}")
        raise
```

---

## 5. RUNNING THE APPLICATION

### 5.1 Installation Steps

```bash
# 1. Navigate to chatbot_api directory
cd d:\laragon\www\goaterawang\CHAT_BOT\chatbot_api

# 2. Create virtual environment
python -m venv venv

# 3. Activate virtual environment (Windows)
venv\Scripts\activate

# 4. Install dependencies
pip install -r requirements.txt

# 5. Create .env file (from .env.example)
copy .env.example .env

# 6. Edit .env with your database credentials
# (Optional - defaults should work for local dev)
```

### 5.2 Requirements.txt

```
fastapi==0.104.1
uvicorn[standard]==0.24.0
pydantic==2.5.0
python-dotenv==1.0.0
mysql-connector-python==8.2.0
requests==2.31.0
```

### 5.3 Running the Server

```bash
# Development mode (with auto-reload)
uvicorn app:app --reload --host 127.0.0.1 --port 5000

# Production mode
uvicorn app:app --host 0.0.0.0 --port 5000 --workers 4

# Output should show:
# INFO:     Uvicorn running on http://127.0.0.1:5000
# INFO:     Application startup complete
```

### 5.4 Testing Endpoints

```bash
# Test health check
curl http://127.0.0.1:5000/health

# Test chat endpoint
curl -X POST http://127.0.0.1:5000/chat \
  -H "Content-Type: application/json" \
  -d '{"message": "Berapa harga paket meeting?"}'

# Test get packages
curl http://127.0.0.1:5000/packages

# Or use Python requests
python -c "
import requests
r = requests.post('http://127.0.0.1:5000/chat', 
  json={'message': 'Halo'})
print(r.json())
"
```

---

## 6. ERROR HANDLING & LOGGING

### 6.1 Error Codes

```
200 OK              - Request successful
400 Bad Request     - Invalid input (missing/malformed)
404 Not Found       - Resource not found
500 Server Error    - Unexpected error
503 Unavailable     - Database connection failed
```

### 6.2 Logging Configuration

```python
import logging
import logging.handlers

# Create logger
logger = logging.getLogger(__name__)
logger.setLevel(logging.INFO)

# File handler
fh = logging.FileHandler('logs/chatbot.log')
fh.setLevel(logging.INFO)

# Console handler
ch = logging.StreamHandler()
ch.setLevel(logging.DEBUG)

# Formatter
formatter = logging.Formatter('%(asctime)s - %(name)s - %(levelname)s - %(message)s')
fh.setFormatter(formatter)
ch.setFormatter(formatter)

# Add handlers
logger.addHandler(fh)
logger.addHandler(ch)

# Log levels
logger.debug("Debug message")
logger.info("Info message")
logger.warning("Warning message")
logger.error("Error message")
```

---

## 7. DEPLOYMENT

### 7.1 Production Deployment

```
Option 1: Gunicorn + Nginx (Recommended)
```bash
# Install gunicorn
pip install gunicorn

# Run with gunicorn
gunicorn -w 4 -b 0.0.0.0:5000 app:app
```

```
Option 2: Docker (Advanced)
```dockerfile
FROM python:3.9-slim

WORKDIR /app

COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY . .

CMD ["uvicorn", "app:app", "--host", "0.0.0.0", "--port", "5000"]
```

### 7.2 Environment Variables

```bash
# Production .env
DB_HOST=prod-db-server.com
DB_USER=prod_user
DB_PASS=secure_password
DB_NAME=db_goatrawang
API_PORT=5000
API_HOST=0.0.0.0
LOG_LEVEL=WARNING
DEBUG=False
CORS_ORIGINS=https://goaterawang.com,https://www.goaterawang.com
```

---

## 8. MONITORING & DEBUGGING

### 8.1 Logs Location

```
logs/chatbot.log

Format:
2026-05-02 10:30:45,123 - app - INFO - [Session abc123] Intent: harga_paket, Confidence: 0.95
```

### 8.2 Common Issues & Solutions

```
Issue 1: "ModuleNotFoundError: No module named 'mysql'"
Solution: pip install mysql-connector-python

Issue 2: "Database connection failed"
Solution: 
  - Check MySQL is running
  - Verify credentials in .env
  - Check firewall settings

Issue 3: "CORS error in browser"
Solution: Update CORS_ORIGINS in .env

Issue 4: "Response timeout"
Solution:
  - Increase TIMEOUT in frontend config
  - Optimize database queries
  - Add caching for frequently accessed data
```

---

**Version**: 1.0  
**Last Updated**: May 2, 2026
