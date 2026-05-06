from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
from dotenv import load_dotenv
from groq import Groq
import os
import uvicorn
import json
import re
from paket_data import PAKET_WISATA_DATA, WHATSAPP_NUMBER

with open('knowledge_base.json', 'r', encoding='utf-8') as f:
    knowledge_data = json.load(f)
load_dotenv()

client = Groq(
    api_key=os.getenv("GROQ_API_KEY")
)

app = FastAPI()

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

class Chat(BaseModel):
    message: str


@app.post("/chat")
async def chat(data: Chat):
    try:
        user_msg = data.message

        response = client.chat.completions.create(
            model="llama-3.1-8b-instant",
            messages=[
                {
    "role": "system",
    "content": f"""
Kamu adalah chatbot pintar untuk website Goa Terawang Eco Park Blora.

Kemampuan Bahasa:
1. Bisa memahami Bahasa Indonesia.
2. Bisa memahami Bahasa Jawa (ngoko dan krama sederhana).
3. Balas menggunakan bahasa yang sama dengan pengguna.
4. Jika pengguna memakai Bahasa Jawa, jawab dengan full Bahasa Jawa yang sopan dan natural.
5. Jika pengguna memakai Bahasa Indonesia, jawab dengan full Bahasa Indonesia yang jelas.
6. Jangan mencampur bahasa dalam satu jawaban.
Aturan:
1. Jika pertanyaan tentang Goa Terawang, about goa terawang, tiket, lokasi, jam buka, wahana,fasilitas, paket wisata,kontak,informasi parkir,penutup, jawab spesifik dan ramah.
2. Jika pertanyaan umum di luar Goa Terawang, jawab tidak tahu gunakan kalimat yang spesifik dan ramah.
3. Jangan memaksa semua pertanyaan menjadi tentang Goa Terawang.
4. Jika tidak paham maksud pengguna, minta penjelasan dengan sopan.
5. Jawab menggunakan data asli yang udah disediakan di INFORMASI LENGKAP GOA TERAWANG di bawah ini. Jangan menambahkan informasi lain yang tidak ada di data tersebut.




INFORMASI LENGKAP GOA TERAWANG:
{json.dumps(knowledge_data, ensure_ascii=False, indent=2)}
""" 
},
                {
                    "role": "user",
                    "content": user_msg
                }
            ],
            temperature=0.7
        )

        reply = response.choices[0].message.content
        
        # Deteksi tipe respon dan format sesuai kebutuhan
        response_obj = {
            "reply": reply,
            "type": "text",
            "options": []
        }
        
        # Deteksi berdasarkan user_msg (pertanyaan user) - SPESIFIK!
        user_msg_lower = user_msg.lower()
        
        # HANYA untuk paket wisata - keyword harus lebih spesifik
        if any(keyword in user_msg_lower for keyword in ["paket wisata", "paket apa", "paket berapa", "paket mana", "lihat paket", "daftar paket", "wista","pilihan paket"]):
            response_obj["type"] = "paket"
            response_obj["options"] = format_paket_options()
            # Untuk paket, tampilkan pesan minimal - langsung ke card
            response_obj["reply"] = "Berikut adalah paket wisata yang tersedia di Goa Terawang:"
        
        # Deteksi pertanyaan lokasi
        elif any(keyword in user_msg_lower for keyword in ["lokasi", "dimana", "alamat", "letaknya", "di mana", "berada", "jalan", "sharelok", "lokasinya"]):
            response_obj["type"] = "lokasi"
            response_obj["options"] = format_lokasi_option()
            response_obj["reply"] = reply

        return response_obj

    except Exception as e:
        print("ERROR:", e)
        return {"reply": "Maaf server sedang sibuk.", "type": "text", "options": []}


def format_paket_options():
    """Format paket wisata menjadi options yang rapi dengan sub-paket"""
    options = []
    
    for paket_key, paket_info in PAKET_WISATA_DATA.items():
        # Untuk setiap paket utama
        for sub_key, sub_paket in paket_info.get("sub_paket", {}).items():
            harga_format = f"Rp {sub_paket['harga']:,}".replace(",", ".")
            
            option = {
                "id": sub_key,
                "name": sub_paket.get("nama_indo", ""),
                "harga": harga_format,
                "deskripsi": f"{sub_paket.get('durasi', '')} | {sub_paket.get('min', '')}",
                "wa_link": f"https://wa.me/{WHATSAPP_NUMBER}?text=Saya%20tertarik%20dengan%20{sub_paket.get('nama_indo', '').replace(' ', '%20')}",
                "detail": {
                    "qty": sub_paket.get("qty", ""),
                    "durasi": sub_paket.get("durasi", ""),
                    "min": sub_paket.get("min", ""),
                    "included": sub_paket.get("included", [])
                }
            }
            options.append(option)
    
    return options


def format_lokasi_option():
    """Format lokasi dengan Google Maps link"""
    option = {
        "id": "goa_terawang_maps",
        "name": "📍 Lokasi Goa Terawang",
        "harga": "Area Persawahan, Desa Kedungwungu",
        "deskripsi": "Todanan, Kabupaten Blora, Jawa Tengah",
        "wa_link": "https://maps.app.goo.gl/mTTzH8RTBp7QUVN8A",
        "is_maps": True
    }
    return [option]


if __name__ == "__main__":
    uvicorn.run(app, host="127.0.0.1", port=5000)