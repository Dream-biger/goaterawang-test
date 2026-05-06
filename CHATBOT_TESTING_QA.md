# ✅ CHATBOT TESTING & QUALITY ASSURANCE GUIDE

## 1. TEST STRATEGY OVERVIEW

### 1.1 Testing Pyramid

```
              ▲
             /│\
            / │ \        E2E Tests (5%)
           /__│_\       UI Testing
          /  │   \
         /───┼───\     Integration Tests (25%)
        /    │    \    API Testing
       /─────┼─────\   Database Testing
      /      │      \ Unit Tests (70%)
     /───────┼───────\Code Testing
    ╱────────┼────────╲
    ─────────┼─────────
     ───────┼────────
      ─────┼────────
```

### 1.2 Test Coverage Plan

| Test Type | Coverage | Tools | Priority |
|-----------|----------|-------|----------|
| **Unit Tests** | Utility functions, intent detection | pytest, unittest | HIGH |
| **Integration Tests** | API endpoints, database | pytest, requests | HIGH |
| **API Tests** | REST endpoints, responses | Postman, pytest | HIGH |
| **UI Tests** | Widget rendering, interactions | Selenium, Playwright | MEDIUM |
| **Performance Tests** | Response time, load | locust, Apache JMeter | MEDIUM |
| **Security Tests** | Input validation, SQL injection | OWASP ZAP | MEDIUM |

---

## 2. UNIT TESTS

### 2.1 Test Intent Detection

File: `tests/test_intents.py`

```python
import pytest
from app import detect_intent, normalize_text, calculate_similarity

class TestIntentDetection:
    """Test intent detection functionality"""
    
    def test_greeting_intent(self):
        """Test greeting intent detection"""
        result = detect_intent("Halo")
        assert result['tag'] == 'greeting'
        assert result['confidence'] > 0.7
    
    def test_price_inquiry(self):
        """Test price inquiry intent"""
        result = detect_intent("Berapa harga paket meeting?")
        assert result['tag'] == 'harga_paket'
        assert result['confidence'] > 0.7
        assert 'meeting' in [e.lower() for e in result['entities']]
    
    def test_facility_inquiry(self):
        """Test facility inquiry intent"""
        result = detect_intent("Fasilitas apa saja?")
        assert result['tag'] == 'list_fasilitas'
    
    def test_unknown_query(self):
        """Test unknown/fallback intent"""
        result = detect_intent("Berapa berat gajah?")
        # Should return low confidence intent or fallback
        assert result['confidence'] < 0.5 or result['tag'] == 'not_understood'
    
    def test_case_insensitive(self):
        """Test that intent detection is case insensitive"""
        result1 = detect_intent("HALO")
        result2 = detect_intent("halo")
        assert result1['tag'] == result2['tag']
    
    def test_typo_tolerance(self):
        """Test that system tolerates typos"""
        result = detect_intent("brapa harga")  # typo: brapa instead of berapa
        # Should still match with reasonable confidence
        assert result['confidence'] > 0.6

class TestNormalizeText:
    """Test text normalization"""
    
    def test_lowercase_conversion(self):
        """Test text is converted to lowercase"""
        assert normalize_text("HELLO") == "hello"
        assert normalize_text("HeLLo") == "hello"
    
    def test_punctuation_removal(self):
        """Test punctuation is removed"""
        assert normalize_text("Hello!") == "hello"
        assert normalize_text("What?") == "what"
        assert normalize_text("Hi...") == "hi"
    
    def test_whitespace_stripping(self):
        """Test whitespace is stripped"""
        assert normalize_text("  hello  ") == "hello"
        assert normalize_text("\n hello \n") == "hello"

class TestSimilarity:
    """Test string similarity calculation"""
    
    def test_identical_strings(self):
        """Test identical strings return 1.0"""
        score = calculate_similarity("hello", "hello")
        assert score == 1.0
    
    def test_completely_different_strings(self):
        """Test completely different strings return low score"""
        score = calculate_similarity("hello", "world")
        assert score < 0.5
    
    def test_similar_strings(self):
        """Test similar strings return high score"""
        score = calculate_similarity("berapa harga", "berapa harga paket")
        assert score > 0.7
```

### 2.2 Run Unit Tests

```bash
# Install pytest
pip install pytest pytest-cov

# Run all tests
pytest tests/

# Run specific test file
pytest tests/test_intents.py

# Run with coverage report
pytest tests/ --cov=. --cov-report=html

# Run with verbose output
pytest tests/ -v

# Run and stop on first failure
pytest tests/ -x
```

---

## 3. INTEGRATION TESTS

### 3.1 API Endpoint Tests

File: `tests/test_api.py`

```python
import pytest
import json
from fastapi.testclient import TestClient
from app import app, MessageRequest

client = TestClient(app)

class TestChatEndpoint:
    """Test /chat endpoint"""
    
    def test_send_message_success(self):
        """Test successful message send"""
        response = client.post("/chat", json={
            "message": "Halo"
        })
        assert response.status_code == 200
        data = response.json()
        assert data['status'] == 'success'
        assert 'response' in data
        assert 'session_id' in data
        assert 'intent' in data
        assert 'confidence' in data
    
    def test_send_message_with_session(self):
        """Test message with existing session"""
        session_id = "test-session-123"
        response = client.post("/chat", json={
            "message": "Halo",
            "session_id": session_id
        })
        assert response.status_code == 200
        data = response.json()
        assert data['session_id'] == session_id
    
    def test_empty_message(self):
        """Test empty message returns 400"""
        response = client.post("/chat", json={
            "message": ""
        })
        assert response.status_code == 400
    
    def test_message_too_long(self):
        """Test too long message returns 400"""
        long_message = "a" * 1001
        response = client.post("/chat", json={
            "message": long_message
        })
        assert response.status_code == 400
    
    def test_missing_message_field(self):
        """Test missing message field returns 422"""
        response = client.post("/chat", json={})
        assert response.status_code == 422
    
    def test_response_format(self):
        """Test response format matches schema"""
        response = client.post("/chat", json={
            "message": "Berapa harga?"
        })
        assert response.status_code == 200
        data = response.json()
        
        # Check required fields
        assert 'status' in data
        assert 'response' in data
        assert 'suggestions' in data
        assert isinstance(data['suggestions'], list)
        assert 'intent' in data
        assert 'confidence' in data
        assert isinstance(data['confidence'], float)
        assert 0 <= data['confidence'] <= 1
    
    def test_suggestions_based_on_intent(self):
        """Test suggestions vary based on intent"""
        # Test greeting intent
        response1 = client.post("/chat", json={"message": "Halo"})
        suggestions1 = response1.json()['suggestions']
        
        # Test price inquiry
        response2 = client.post("/chat", json={"message": "Berapa harga?"})
        suggestions2 = response2.json()['suggestions']
        
        # Suggestions should be different
        assert suggestions1 != suggestions2

class TestPackagesEndpoint:
    """Test /packages endpoint"""
    
    def test_get_packages_success(self):
        """Test get all packages"""
        response = client.get("/packages")
        assert response.status_code == 200
        data = response.json()
        assert data['status'] == 'success'
        assert 'data' in data
        assert 'total' in data
        assert isinstance(data['data'], list)
    
    def test_packages_have_required_fields(self):
        """Test packages have required fields"""
        response = client.get("/packages")
        data = response.json()
        
        if len(data['data']) > 0:
            package = data['data'][0]
            assert 'nama_paket' in package
            assert 'harga_paket' in package
            assert 'deskripsi_paket' in package

class TestFacilitiesEndpoint:
    """Test /facilities endpoint"""
    
    def test_get_facilities_success(self):
        """Test get all facilities"""
        response = client.get("/facilities")
        assert response.status_code == 200
        data = response.json()
        assert data['status'] == 'success'
        assert 'data' in data

class TestReviewsEndpoint:
    """Test /reviews endpoint"""
    
    def test_get_reviews_success(self):
        """Test get reviews"""
        response = client.get("/reviews")
        assert response.status_code == 200
        data = response.json()
        assert data['status'] == 'success'
        assert 'reviews' in data
    
    def test_reviews_limit_parameter(self):
        """Test limit parameter"""
        response = client.get("/reviews?limit=3")
        data = response.json()
        assert len(data['reviews']) <= 3

class TestHealthEndpoint:
    """Test /health endpoint"""
    
    def test_health_check(self):
        """Test health check endpoint"""
        response = client.get("/health")
        assert response.status_code == 200
        data = response.json()
        assert data['status'] == 'ok'
        assert 'api_version' in data
        assert 'database' in data
```

---

## 4. API TESTING WITH POSTMAN

### 4.1 Postman Collection

```json
{
  "info": {
    "name": "Goa Terawang Chatbot API",
    "description": "Collection for testing chatbot API",
    "schema": "https://schema.getpostman.com/json/collection/v2.1.0/collection.json"
  },
  "item": [
    {
      "name": "Chat",
      "request": {
        "method": "POST",
        "url": {
          "raw": "http://127.0.0.1:5000/chat",
          "protocol": "http",
          "host": ["127", "0", "0", "1"],
          "port": "5000",
          "path": ["chat"]
        },
        "header": [
          {
            "key": "Content-Type",
            "value": "application/json"
          }
        ],
        "body": {
          "mode": "raw",
          "raw": "{\n  \"message\": \"Berapa harga paket meeting?\",\n  \"session_id\": \"test-session-123\"\n}"
        }
      },
      "tests": "pm.test('Status is 200', function() {\n  pm.response.to.have.status(200);\n});\npm.test('Response has session_id', function() {\n  pm.expect(pm.response.json().session_id).to.exist;\n});"
    },
    {
      "name": "Get Packages",
      "request": {
        "method": "GET",
        "url": {
          "raw": "http://127.0.0.1:5000/packages",
          "protocol": "http",
          "host": ["127", "0", "0", "1"],
          "port": "5000",
          "path": ["packages"]
        }
      }
    },
    {
      "name": "Health Check",
      "request": {
        "method": "GET",
        "url": {
          "raw": "http://127.0.0.1:5000/health",
          "protocol": "http",
          "host": ["127", "0", "0", "1"],
          "port": "5000",
          "path": ["health"]
        }
      }
    }
  ]
}
```

### 4.2 Manual Testing Checklist

```
[ ] 1. Send greeting message
    URL: POST http://127.0.0.1:5000/chat
    Body: {"message": "Halo"}
    Expected: Status 200, greeting response

[ ] 2. Send price inquiry
    Body: {"message": "Berapa harga paket meeting?"}
    Expected: Package pricing information

[ ] 3. Send facility inquiry
    Body: {"message": "Fasilitas apa saja?"}
    Expected: List of facilities

[ ] 4. Send unknown message
    Body: {"message": "Berapa diameter bumi?"}
    Expected: Fallback response

[ ] 5. Send empty message
    Body: {"message": ""}
    Expected: Status 400

[ ] 6. Test with different sessions
    Body: {"message": "Halo", "session_id": "session-1"}
    Body: {"message": "Halo", "session_id": "session-2"}
    Expected: Different session IDs maintained

[ ] 7. Get all packages
    URL: GET http://127.0.0.1:5000/packages
    Expected: Status 200, array of packages

[ ] 8. Health check
    URL: GET http://127.0.0.1:5000/health
    Expected: Status 200, OK status

[ ] 9. Test CORS headers
    Expected: CORS headers present in response

[ ] 10. Test response time
    Expected: < 2 seconds for all requests
```

---

## 5. FRONTEND WIDGET TESTING

### 5.1 Widget UI Test Cases

```
Test Suite: Widget Rendering & Interaction

[ ] Widget loads on page
    - Open website
    - Should see bubble in bottom-right
    - Bubble should be green (#2d8b57)

[ ] Widget opens/closes
    - Click bubble → window opens
    - Should see chat header
    - Should see input box
    - Click X button → window closes

[ ] Message sending
    - Type message in input
    - Click send or press Enter
    - Message appears in chat
    - Loading indicator shows

[ ] Bot response display
    - Response appears with bot avatar
    - Timestamp shown
    - Suggestion buttons displayed

[ ] Mobile responsiveness
    - On tablet (768px): Window scales appropriately
    - On mobile (375px): Window fills most screen
    - Touch friendly input

[ ] Suggestion buttons
    - Buttons clickable
    - Click suggestion → sends as message
    - Correct follow-up appears

[ ] Conversation history
    - Multiple messages shown
    - Scroll to bottom auto
    - Text not cut off
```

### 5.2 Browser Compatibility Testing

```
Browsers to test:
[x] Chrome (latest 2 versions)
[ ] Firefox (latest 2 versions)
[ ] Safari (latest 2 versions)
[ ] Edge (latest 2 versions)
[ ] Mobile Safari (iOS)
[ ] Chrome Mobile (Android)

Test procedure:
1. Open website
2. Open browser console (F12)
3. Check for JavaScript errors
4. Test widget functionality
5. Check responsiveness
6. Document any issues
```

---

## 6. PERFORMANCE TESTING

### 6.1 Load Testing with Locust

File: `tests/load_test.py`

```python
from locust import HttpUser, task, between
import json

class ChatbotUser(HttpUser):
    wait_time = between(1, 3)
    
    @task(3)
    def send_chat_message(self):
        """Send chat message"""
        messages = [
            "Berapa harga paket meeting?",
            "Fasilitas apa saja?",
            "Halo",
            "Bagaimana cara booking?"
        ]
        import random
        msg = random.choice(messages)
        
        self.client.post(
            "/chat",
            json={"message": msg},
            name="/chat"
        )
    
    @task(1)
    def get_packages(self):
        """Get packages"""
        self.client.get("/packages", name="/packages")
    
    @task(1)
    def health_check(self):
        """Health check"""
        self.client.get("/health", name="/health")
```

Run load test:
```bash
# Install locust
pip install locust

# Run with 100 users, spawn rate 5
locust -f tests/load_test.py -u 100 -r 5 --headless -t 5m
```

### 6.2 Performance Benchmarks

```
Acceptable Response Times:
- Chat endpoint: < 2 seconds
- Get packages: < 1 second
- Health check: < 500ms
- Widget load: < 500ms

CPU Usage:
- Normal operation: < 10%
- 50 concurrent users: < 30%
- 100 concurrent users: < 60%

Memory:
- Idle: < 100MB
- Normal operation: < 200MB
- With 100 sessions: < 300MB
```

---

## 7. SECURITY TESTING

### 7.1 Input Validation Tests

```python
def test_sql_injection():
    """Test SQL injection protection"""
    payload = "'; DROP TABLE tb_paketwisata; --"
    response = client.post("/chat", json={"message": payload})
    assert response.status_code == 200
    # Should be treated as normal message, not executed

def test_xss_injection():
    """Test XSS protection"""
    payload = "<script>alert('XSS')</script>"
    response = client.post("/chat", json={"message": payload})
    assert response.status_code == 200
    # Response should escape HTML

def test_command_injection():
    """Test command injection protection"""
    payload = "; ls -la; #"
    response = client.post("/chat", json={"message": payload})
    assert response.status_code == 200
```

### 7.2 CORS & Authentication

```
[ ] CORS headers verified
[ ] Origin validation working
[ ] No sensitive data in logs
[ ] Rate limiting implemented
[ ] Session timeout working
[ ] HTTPS enforced (production)
```

---

## 8. REGRESSION TESTING

### 8.1 Regression Test Suite

Run after each update:

```bash
# Run full test suite
pytest tests/ --tb=short

# Run only critical tests
pytest tests/test_api.py::TestChatEndpoint -v

# Generate report
pytest tests/ --html=report.html
```

### 8.2 Test Matrix

| Test | v0.9 | v1.0 | v1.1 | Status |
|------|------|------|------|--------|
| Greeting intent | ✅ | ✅ | ✅ | PASS |
| Price inquiry | ✅ | ✅ | ✅ | PASS |
| Unknown message | ✅ | ✅ | ✅ | PASS |
| Package query | ✅ | ✅ | ✅ | PASS |
| Session management | ⏳ | ✅ | ✅ | PASS |
| Multi-turn conversation | ❌ | ⏳ | ✅ | IN PROGRESS |

---

## 9. USER ACCEPTANCE TESTING (UAT)

### 9.1 UAT Checklist

```
Scenario 1: New Visitor
[ ] Chatbot visible on homepage
[ ] Can open widget
[ ] Can send greeting
[ ] Receives friendly response
[ ] Can ask about packages

Scenario 2: Information Seeker
[ ] Can ask about pricing
[ ] Receives accurate prices
[ ] Can ask about facilities
[ ] Can view package details
[ ] Can request booking info

Scenario 3: Mobile User
[ ] Widget responsive on mobile
[ ] Can type on mobile keyboard
[ ] Messages visible
[ ] Can scroll conversation
[ ] No layout issues

Scenario 4: Error Cases
[ ] Typos handled gracefully
[ ] Unclear questions get clarification
[ ] Can restart conversation
[ ] Can close and reopen widget
[ ] No error messages shown to user
```

---

## 10. TEST EXECUTION WORKFLOW

```
1. Developer commits code
   ↓
2. Trigger CI/CD pipeline
   ↓
3. Run unit tests (pytest)
   ↓
4. Run integration tests
   ↓
5. Run performance tests (< 2s)
   ↓
6. Security scanning
   ↓
7. Code coverage check (> 80%)
   ↓
8. If all pass → Deploy to staging
   ↓
9. Manual UAT on staging
   ↓
10. If approved → Deploy to production
```

---

## 11. BUG REPORTING TEMPLATE

```
Title: [Component] Brief description

Environment:
- OS: Windows 10 / macOS / Linux
- Browser: Chrome 120
- Widget Version: 1.0

Steps to Reproduce:
1. Open website
2. Click chatbot
3. Type "..."
4. Expected behavior: ...
5. Actual behavior: ...

Severity:
- [ ] Critical (App down)
- [ ] High (Feature broken)
- [ ] Medium (Workaround exists)
- [ ] Low (Minor issue)

Logs/Screenshots:
[Attach logs, screenshots, or videos]
```

---

**Document Version**: 1.0  
**Last Updated**: May 2, 2026
