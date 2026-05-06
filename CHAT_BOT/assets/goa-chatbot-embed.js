/**
 * GOA TERAWANG CHATBOT WIDGET
 * ================================
 * Self-contained chatbot widget untuk embed di website manapun
 * 
 * CARA PENGGUNAAN:
 * ================
 * Cukup tambahkan satu baris di website Anda (sebelum </body>):
 * 
 * <script src="https://yourserver.com/goa-chatbot-embed.js"></script>
 * 
 * Widget akan muncul otomatis di pojok kanan bawah halaman
 */

(function() {
    'use strict';
    
    // Konfigurasi API
    const CONFIG = {
        API_URL: 'https://goaterawang-xxxxxx.railway.app/chat',
        TIMEOUT: 30000
    };
    
    // Inject CSS
    const style = document.createElement('style');
    style.textContent = `
        /* Styling untuk Goa Terawang Chatbot Widget */
        .goa-chatbot-bubble {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 9999;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
        }
        
        .goa-chatbot-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2d8b57, #1e5a3a);
            color: white;
            border: none;
            font-size: 28px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        
        .goa-chatbot-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }
        
        .goa-chatbot-btn.active {
            background: linear-gradient(135deg, #1e5a3a, #2d8b57);
        }
        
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
            overflow: hidden;
            animation: goa-slideIn 0.3s ease;
        }
        
        .goa-chatbot-window.active {
            display: flex;
        }
        
        @keyframes goa-slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .goa-chatbot-header {
            background: linear-gradient(135deg, #2d8b57, #1e5a3a);
            color: white;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }
        
        .goa-chatbot-header-info {
            flex: 1;
        }
        
        .goa-chatbot-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .goa-chatbot-status {
            font-size: 12px;
            opacity: 0.9;
        }
        
        .goa-chatbot-close {
            background: none;
            border: none;
            color: white;
            font-size: 28px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        
        .goa-chatbot-messages {
            flex: 1;
            overflow-y: auto;
            padding: 12px;
            background: #f8fbf9;
        }
        
        .goa-msg-row {
            display: flex;
            align-items: flex-end;
            margin: 12px 0;
            gap: 8px;
        }
        
        .goa-msg-row.user {
            justify-content: flex-end;
        }
        
        .goa-msg-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8efe9;
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .goa-msg-bubble {
            max-width: 70%;
            padding: 10px 12px;
            border-radius: 12px;
            background: white;
            border: 1px solid #e5ece8;
            word-wrap: break-word;
            line-height: 1.4;
            font-size: 14px;
        }
        
        .goa-msg-row.user .goa-msg-bubble {
            background: #2d8b57;
            color: white;
            border: none;
        }
        
        .goa-msg-text {
            white-space: pre-wrap;
            word-break: break-word;
        }
        
        .goa-options-container {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            margin-top: 8px;
        }
        
        .goa-option-btn {
            background: #f0f0f0;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s;
            font-size: 13px;
        }
        
        .goa-option-btn:hover {
            background: #e8f5e9;
            border-color: #2d8b57;
        }
        
        .goa-option-name {
            font-weight: bold;
            color: #2d8b57;
            margin-bottom: 4px;
        }
        
        .goa-option-desc {
            font-size: 12px;
            color: #666;
            margin-bottom: 4px;
        }
        
        .goa-option-price {
            font-weight: bold;
            color: #d32f2f;
            font-size: 12px;
        }
        
        /* Styling khusus untuk Google Maps button */
        .goa-maps-btn {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%) !important;
            border: 2px solid #25D366 !important;
            color: #25D366 !important;
            padding: 16px !important;
            text-align: center;
            transition: all 0.3s ease;
        }
        
        .goa-maps-btn:hover {
            background: linear-gradient(135deg, #c8e6c9 0%, #a5d6a7 100%) !important;
            border-color: #1c7f3c !important;
            transform: scale(1.02);
        }
        
        .goa-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.6);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }
        
        .goa-modal.active {
            display: flex;
        }
        
        .goa-modal-content {
            background: white;
            border-radius: 12px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
            padding: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            position: relative;
        }
        
        .goa-modal-close {
            position: absolute;
            top: 10px;
            right: 10px;
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #999;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            line-height: 1;
        }
        
        .goa-modal-header {
            border-bottom: 2px solid #2d8b57;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        
        .goa-modal-title {
            font-size: 18px;
            font-weight: bold;
            color: #2d8b57;
            margin-bottom: 8px;
        }
        
        .goa-modal-meta {
            font-size: 12px;
            color: #666;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .goa-modal-meta-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        
        .goa-modal-meta-item strong {
            color: #333;
        }
        
        .goa-modal-price {
            font-size: 20px;
            font-weight: bold;
            color: #d32f2f;
            margin-top: 10px;
        }
        
        .goa-modal-included {
            margin-top: 15px;
        }
        
        .goa-modal-included-title {
            font-weight: bold;
            color: #2d8b57;
            margin-bottom: 10px;
            font-size: 14px;
        }
        
        .goa-modal-included-list {
            list-style: none;
            padding-left: 0;
            font-size: 13px;
            color: #555;
        }
        
        .goa-modal-included-list li {
            padding: 5px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .goa-modal-included-list li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: #2d8b57;
            font-weight: bold;
        }
        
        .goa-modal-action {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            flex-direction: column;
        }
        
        .goa-order-btn {
            background: #25D366;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.2s;
            width: 100%;
        }
        
        .goa-order-btn:hover {
            background: #20ba58;
        }
        
        .goa-close-modal-btn {
            background: #ddd;
            color: #333;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: all 0.2s;
            width: 100%;
        }
        
        .goa-close-modal-btn:hover {
            background: #ccc;
        }
        
        /* Typing Indicator */
        .goa-typing-bubble {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 12px 16px !important;
        }
        
        .goa-typing-bubble span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #999;
            animation: goa-typing 1.4s infinite;
        }
        
        .goa-typing-bubble span:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .goa-typing-bubble span:nth-child(3) {
            animation-delay: 0.4s;
        }
        
        @keyframes goa-typing {
            0%, 60%, 100% {
                opacity: 0.5;
                transform: translateY(0);
            }
            30% {
                opacity: 1;
                transform: translateY(-10px);
            }
        }
        
        .goa-chatbot-input-area {
            padding: 12px;
            border-top: 1px solid #eee;
            background: white;
            display: flex;
            gap: 8px;
            flex-shrink: 0;
        }
        
        .goa-chatbot-input {
            flex: 1;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
            font-size: 14px;
            font-family: inherit;
        }
        
        .goa-chatbot-input:focus {
            border-color: #2d8b57;
            box-shadow: 0 0 0 3px rgba(45, 139, 87, 0.1);
        }
        
        .goa-chatbot-send {
            background: #2d8b57;
            color: white;
            border: none;
            padding: 10px 16px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        
        .goa-chatbot-send:hover {
            background: #1e5a3a;
        }
        
        /* Scrollbar Styling */
        .goa-chatbot-messages::-webkit-scrollbar {
            width: 6px;
        }
        
        .goa-chatbot-messages::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        .goa-chatbot-messages::-webkit-scrollbar-thumb {
            background: #2d8b57;
            border-radius: 10px;
        }
        
        .goa-chatbot-messages::-webkit-scrollbar-thumb:hover {
            background: #1e5a3a;
        }
        
        /* Mobile Responsive */
        @media (max-width: 480px) {
            .goa-chatbot-window {
                width: calc(100vw - 20px);
                height: calc(100vh - 100px);
                bottom: 70px;
            }
        }
    `;
    document.head.appendChild(style);
    
    // HTML untuk widget
    const widgetHTML = `
        <div class="goa-chatbot-bubble">
            <button class="goa-chatbot-btn" id="goa-toggle-btn" title="Buka Chat">💬</button>
            <div class="goa-chatbot-window" id="goa-chatbot-window">
                <div class="goa-chatbot-header">
                    <div class="goa-chatbot-header-info">
                        <div class="goa-chatbot-title">Goa Terawang Asisten</div>
                        <div class="goa-chatbot-status">Online 24/7</div>
                    </div>
                    <button class="goa-chatbot-close" id="goa-close-btn" title="Tutup">×</button>
                </div>
                <div class="goa-chatbot-messages" id="goa-messages"></div>
                <div class="goa-chatbot-input-area">
                    <input type="text" class="goa-chatbot-input" id="goa-input" placeholder="Ketik pesan...">
                    <button class="goa-chatbot-send" id="goa-send-btn">Kirim</button>
                </div>
            </div>
        </div>
        
        <!-- Modal untuk detail paket -->
        <div class="goa-modal" id="goa-modal">
            <div class="goa-modal-content">
                <button class="goa-modal-close" id="goa-modal-close" title="Tutup">×</button>
                <div id="goa-modal-body"></div>
            </div>
        </div>
    `;
    
    // Tunggu DOM siap
    function start() {
        // Inject HTML
        const container = document.createElement('div');
        container.innerHTML = widgetHTML;
        document.body.appendChild(container);
        
        // Elements
        const toggleBtn = document.getElementById('goa-toggle-btn');
        const closeBtn = document.getElementById('goa-close-btn');
        const windowElem = document.getElementById('goa-chatbot-window');
        const messagesDiv = document.getElementById('goa-messages');
        const input = document.getElementById('goa-input');
        const sendBtn = document.getElementById('goa-send-btn');
        const modal = document.getElementById('goa-modal');
        const modalClose = document.getElementById('goa-modal-close');
        
        // Event listeners
        toggleBtn.addEventListener('click', () => {
            windowElem.classList.toggle('active');
            toggleBtn.classList.toggle('active');
            if (windowElem.classList.contains('active')) {
                input.focus();
                if (messagesDiv.children.length === 0) {
                    addMessage('Halo 👋 Selamat datang di Goa Terawang!\n\nSaya adalah chatbot yang siap membantu Anda. Saya dapat berkomunikasi dalam 2 bahasa:\n🇮🇩 Bahasa Indonesia\n🇯🇼 Bahasa Jawa\n\nAda yang bisa saya bantu? Silakan tanyakan tentang:\n Harga tiket dan tarif\n Fasilitas wisata\n Paket wisata tersedia\n Lokasi dan cara sampai\n Informasi parkir\n Kontak kami\n Jam buka', 'bot');
                }
            }
        });
        
        closeBtn.addEventListener('click', () => {
            windowElem.classList.remove('active');
            toggleBtn.classList.remove('active');
        });
        
        modalClose.addEventListener('click', () => {
            modal.classList.remove('active');
        });
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.classList.remove('active');
            }
        });
        
        sendBtn.addEventListener('click', sendMessage);
        input.addEventListener('keypress', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
        
        // Functions
        function addMessage(text, type = 'bot', options = []) {
            const row = document.createElement('div');
            row.className = `goa-msg-row ${type}`;
            
            if (type === 'bot') {
                const avatar = document.createElement('div');
                avatar.className = 'goa-msg-avatar';
                avatar.textContent = '🤖';
                row.appendChild(avatar);
            }
            
            const bubble = document.createElement('div');
            bubble.className = 'goa-msg-bubble';
            
            const textDiv = document.createElement('div');
            textDiv.className = 'goa-msg-text';
            textDiv.textContent = text;
            bubble.appendChild(textDiv);
            
            // Tambah options jika ada
            if (options && options.length > 0) {
                const optionsContainer = document.createElement('div');
                optionsContainer.className = 'goa-options-container';
                
                options.forEach(opt => {
                    const btn = document.createElement('button');
                    
                    // Styling khusus untuk Google Maps button
                    if (opt.is_maps) {
                        btn.className = 'goa-option-btn goa-maps-btn';
                        btn.innerHTML = `
                            <div style="font-size: 24px; margin-bottom: 8px;">🗺️</div>
                            <div class="goa-option-name" style="color: #d32f2f;">${escapeHtml(opt.name)}</div>
                            <div class="goa-option-desc">${escapeHtml(opt.deskripsi)}</div>
                            <div style="font-size: 12px; color: #25D366; font-weight: bold; margin-top: 5px;">Buka di Google Maps</div>
                        `;
                    } else {
                        btn.className = 'goa-option-btn';
                        let btnHTML = `<div class="goa-option-name">${escapeHtml(opt.name)}</div>`;
                        if (opt.deskripsi) {
                            btnHTML += `<div class="goa-option-desc">${escapeHtml(opt.deskripsi)}</div>`;
                        }
                        btnHTML += `<div class="goa-option-price">${escapeHtml(opt.harga)}</div>`;
                        btn.innerHTML = btnHTML;
                    }
                    
                    btn.addEventListener('click', () => {
                        // Jika Maps button
                        if (opt.is_maps) {
                            window.open(opt.wa_link, '_blank');
                            addMessage(`📍 Membuka lokasi di Google Maps...`, 'user');
                        }
                        // Jika ada detail (untuk paket), tampilkan modal
                        else if (opt.detail && opt.detail.included) {
                            showPackageDetail(opt);
                        } else if (opt.wa_link) {
                            // Untuk paket sederhana - buka WA
                            window.open(opt.wa_link, '_blank');
                            addMessage(`Pesan ${opt.name}`, 'user');
                        } else {
                            // Untuk wahana - kirim pertanyaan
                            input.value = `Saya tertarik dengan ${opt.name}`;
                            sendMessage();
                        }
                    });
                    
                    optionsContainer.appendChild(btn);
                });
                
                bubble.appendChild(optionsContainer);
            }
            
            row.appendChild(bubble);
            
            if (type === 'user') {
                const avatar = document.createElement('div');
                avatar.className = 'goa-msg-avatar';
                avatar.textContent = '👤';
                row.appendChild(avatar);
            }
            
            messagesDiv.appendChild(row);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
        
        function showGOATyping() {
            const row = document.createElement('div');
            row.id = 'goa-typing-indicator';
            row.className = 'goa-msg-row bot';
            
            const avatar = document.createElement('div');
            avatar.className = 'goa-msg-avatar';
            avatar.textContent = '🤖';
            
            const bubble = document.createElement('div');
            bubble.className = 'goa-msg-bubble goa-typing-bubble';
            bubble.innerHTML = '<span></span><span></span><span></span>';
            
            row.appendChild(avatar);
            row.appendChild(bubble);
            messagesDiv.appendChild(row);
            messagesDiv.scrollTop = messagesDiv.scrollHeight;
        }
        
        function hideGOATyping() {
            const typingDiv = document.getElementById('goa-typing-indicator');
            if (typingDiv) {
                typingDiv.remove();
            }
        }
        
        function showPackageDetail(opt) {
            const modalBody = document.getElementById('goa-modal-body');
            
            let includedHTML = '';
            if (opt.detail && opt.detail.included && Array.isArray(opt.detail.included)) {
                const listItems = opt.detail.included.map(item => `<li>${escapeHtml(item)}</li>`).join('');
                includedHTML = `
                    <div class="goa-modal-included">
                        <div class="goa-modal-included-title">Yang Termasuk:</div>
                        <ul class="goa-modal-included-list">
                            ${listItems}
                        </ul>
                    </div>
                `;
            }
            
            modalBody.innerHTML = `
                <div class="goa-modal-header">
                    <div class="goa-modal-title">${escapeHtml(opt.name)}</div>
                    <div class="goa-modal-meta">
                        <div class="goa-modal-meta-item">
                            <strong>Durasi</strong>
                            <span>${escapeHtml(opt.detail?.durasi || '-')}</span>
                        </div>
                        <div class="goa-modal-meta-item">
                            <strong>Minimum</strong>
                            <span>${escapeHtml(String(opt.detail?.min || '-'))}</span>
                        </div>
                        <div class="goa-modal-meta-item">
                            <strong>Tipe</strong>
                            <span>${escapeHtml(opt.detail?.qty || '-')}</span>
                        </div>
                    </div>
                    <div class="goa-modal-price">${escapeHtml(opt.harga)}</div>
                </div>
                
                ${includedHTML}
                
                <div class="goa-modal-action">
                    <a href="${escapeHtml(opt.wa_link)}" target="_blank" style="text-decoration: none;">
                        <button class="goa-order-btn">💬 Pesan via WhatsApp</button>
                    </a>
                    <button class="goa-close-modal-btn" onclick="document.getElementById('goa-modal').classList.remove('active')">
                        Tutup
                    </button>
                </div>
            `;
            
            modal.classList.add('active');
        }
        
        async function sendMessage() {
            const msg = input.value.trim();
            if (!msg) return;
            
            addMessage(msg, 'user');
            input.value = '';
            
            // Show typing indicator
            showGOATyping();
            
            try {
                const response = await fetch(CONFIG.API_URL, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: msg })
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                
                const data = await response.json();
                
                // Hide typing indicator
                hideGOATyping();
                
                addMessage(data.reply || 'Server error', 'bot', data.options || []);
            } catch (error) {
                console.error('Chatbot error:', error);
                hideGOATyping();
                addMessage('Maaf, terjadi kesalahan koneksi ke server. Coba lagi nanti.', 'bot');
            }
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }
    }
    
    // Start widget setelah DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', start);
    } else {
        start();
    }
})();
