function add(text, type = 'bot', options = []) {
    let m = document.getElementById('msgs');
    let d = document.createElement('div');
    d.className = 'row ' + type;
    let icon = type === 'bot' ? '🤖' : '👤';
    
    // Buat bubble
    let bubbleHTML = '<div class="bubble">';
    
    // Tambahkan avatar untuk bot
    if (type === 'bot') {
        d.innerHTML = '<div class="avatar">' + icon + '</div>';
    }
    
    // Tambahkan text
    bubbleHTML += '<div class="bubble-text">' + escapeHtml(text) + '</div>';
    
    // Tambahkan options jika ada
    if (options && options.length > 0) {
        bubbleHTML += '<div class="options-container">';
        options.forEach((opt, idx) => {
            // Styling khusus untuk Google Maps button
            if (opt.is_maps) {
                bubbleHTML += `
                    <button class="option-btn maps-btn" data-id="${opt.id}" data-index="${idx}" data-wa="${opt.wa_link || ''}">
                        <div style="font-size: 32px; margin-bottom: 8px;">🗺️</div>
                        <div class="option-name" style="color: #d32f2f;">${opt.name}</div>
                        <div class="option-desc">${opt.deskripsi || ''}</div>
                        <div style="font-size: 12px; color: #25D366; font-weight: bold; margin-top: 5px;">Buka di Google Maps</div>
                    </button>
                `;
            } else {
                bubbleHTML += `
                    <button class="option-btn" data-id="${opt.id}" data-index="${idx}" data-wa="${opt.wa_link || ''}">
                        <div class="option-name">${opt.name}</div>
                        <div class="option-desc">${opt.deskripsi || ''}</div>
                        <div class="option-price">${opt.harga}</div>
                    </button>
                `;
            }
        });
        bubbleHTML += '</div>';
    }
    
    bubbleHTML += '</div>';
    d.innerHTML += bubbleHTML;
    
    // Tambahkan avatar untuk user
    if (type === 'user') {
        d.innerHTML += '<div class="avatar">' + icon + '</div>';
    }
    
    m.appendChild(d);
    m.scrollTop = m.scrollHeight;
    
    // Event listener untuk options
    if (options.length > 0) {
        setTimeout(() => {
            d.querySelectorAll('.option-btn').forEach((btn, idx) => {
                btn.addEventListener('click', function() {
                    const wa = this.getAttribute('data-wa');
                    const index = parseInt(this.getAttribute('data-index'));
                    const opt = options[index];
                    const name = this.querySelector('.option-name').textContent;
                    
                    // Jika Maps button
                    if (opt.is_maps) {
                        window.open(wa, '_blank');
                        add(`📍 Membuka lokasi di Google Maps...`, 'user');
                    }
                    // Jika paket dengan detail - tampilkan modal
                    else if (opt.detail && opt.detail.included) {
                        showPackageDetailModal(opt);
                    } else if (wa) {
                        // Untuk paket sederhana - buka WA
                        window.open(wa, '_blank');
                        add(`Pesan: ${name}`, 'user');
                    } else {
                        // Untuk wahana - kirim pertanyaan
                        const msg = `Saya tertarik dengan ${name}`;
                        add(msg, 'user');
                        sendMsg(msg);
                    }
                });
            });
        }, 0);
    }
}

function showPackageDetailModal(opt) {
    // Buat modal jika belum ada
    if (!document.getElementById('paket-modal')) {
        const modal = document.createElement('div');
        modal.id = 'paket-modal';
        modal.className = 'paket-modal';
        modal.innerHTML = `
            <div class="paket-modal-content">
                <button class="paket-modal-close">&times;</button>
                <div id="paket-modal-body"></div>
            </div>
        `;
        document.body.appendChild(modal);
        
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
        
        modal.querySelector('.paket-modal-close').addEventListener('click', () => {
            modal.style.display = 'none';
        });
    }
    
    const modal = document.getElementById('paket-modal');
    const modalBody = document.getElementById('paket-modal-body');
    
    let includedHTML = '';
    if (opt.detail.included && opt.detail.included.length > 0) {
        includedHTML = `
            <div class="paket-modal-included">
                <div class="paket-modal-included-title">Fasilitas yang Termasuk:</div>
                <ul class="paket-modal-included-list">
                    ${opt.detail.included.map(item => `<li>${item}</li>`).join('')}
                </ul>
            </div>
        `;
    }
    
    modalBody.innerHTML = `
        <div class="paket-modal-header">
            <div class="paket-modal-title">${opt.name}</div>
            <div class="paket-modal-meta">
                <span class="paket-modal-meta-item"><strong>Durasi:</strong> ${opt.detail.durasi}</span>
                <span class="paket-modal-meta-item"><strong>Min:</strong> ${opt.detail.min}</span>
            </div>
            <div class="paket-modal-meta">
                <span class="paket-modal-meta-item"><strong>Qty:</strong> ${opt.detail.qty}</span>
            </div>
            <div class="paket-modal-price">${opt.harga}</div>
        </div>
        
        ${includedHTML}
        
        <div class="paket-modal-action">
            <button class="paket-order-btn" onclick="window.open('${opt.wa_link}', '_blank')">
                💬 Pesan via WhatsApp
            </button>
        </div>
    `;
    
    modal.style.display = 'flex';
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

async function sendMsg(text = null) {
    let input = document.getElementById('msg');
    let msg = text || input.value.trim();
    if (!msg) return;
    
    add(msg, 'user');
    input.value = '';
    
    // Tampilkan typing indicator
    showTyping();
    
    try {
        let r = await fetch('http://127.0.0.1:5000/chat', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: msg })
        });
        
        let data = await r.json();
        
        // Hapus typing indicator
        hideTyping();
        
        add(data.reply || 'Server error', 'bot', data.options || []);
    } catch (error) {
        console.error('Error:', error);
        hideTyping();
        add('Maaf, terjadi kesalahan koneksi ke server.', 'bot');
    }
}

function showTyping() {
    let m = document.getElementById('msgs');
    let typingDiv = document.createElement('div');
    typingDiv.id = 'typing-indicator';
    typingDiv.className = 'row bot';
    
    let avatar = document.createElement('div');
    avatar.className = 'avatar';
    avatar.textContent = '🤖';
    
    let bubble = document.createElement('div');
    bubble.className = 'bubble typing-bubble';
    bubble.innerHTML = '<span></span><span></span><span></span>';
    
    typingDiv.appendChild(avatar);
    typingDiv.appendChild(bubble);
    m.appendChild(typingDiv);
    m.scrollTop = m.scrollHeight;
}

function hideTyping() {
    let typingDiv = document.getElementById('typing-indicator');
    if (typingDiv) {
        typingDiv.remove();
    }
}

function quickAsk(v) {
    sendMsg(v);
}

function showPackages() {
    // Trigger fetch paket dari server
    sendMsg('Saya ingin melihat paket wisata');
}

window.onload = () => {
    add('Halo 👋 Selamat datang di Goa Terawang! Saya adalah chatbot yang siap membantu Anda. Saya dapat berkomunikasi dalam 2 bahasa:\n🇮🇩 Bahasa Indonesia 🇯🇼 Bahasa Jawa\n\nAda yang bisa saya bantu? Silakan tanyakan tentang:\n✓ Harga tiket dan tarif\n✓ Fasilitas wisata\n✓ Paket wisata tersedia\n✓ Lokasi dan cara sampai\n✓ Informasi parkir\n✓ Kontak kami', 'bot');
};
