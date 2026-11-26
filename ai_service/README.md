# TechSoePair AI Vision & Inference Service

Microservice mandiri berbasis Python & FastAPI untuk menangani inferensi deteksi kerusakan smartphone (Computer Vision) dan pelatihan model YOLOv8.

---

## 📌 Fitur Layanan
1. **Endpoint REST API FastAPI**:
   - `GET /api/v1/health`: Pengecekan status server dan bobot model.
   - `POST /api/v1/diagnose`: Menerima ID diagnosis, merek, model smartphone, foto kondisi fisik, dan mengembalikan bounding box, confidence score, akar masalah, serta rekomendasi penanganan.
2. **Kesesuaian Arsitektur**:
   - Mengikuti spesifikasi PRD TechSoePair Section 9.1 & 9.2.
   - Terintegrasi langsung dengan class `App\Services\AiDiagnosisService` pada backend Laravel.
3. **Pipeline Pelatihan YOLOv8**:
   - Menggunakan dataset hasil kurasi bebas kebocoran: `dataset/processed/detection/data.yaml`.
   - Mengevaluasi otomatis pada test set (mAP50, mAP50-95).
   - Menyimpan bobot terbaik ke `ai_service/models/best.pt`.

---

## 🚀 Menjalankan FastAPI Microservice

Jalankan perintah berikut di terminal:

```bash
uvicorn ai_service.main:app --host 127.0.0.1 --port 8001 --reload
```

Server akan aktif di `http://127.0.0.1:8001`.  
Dokumentasi interaktif Swagger UI tersedia di `http://127.0.0.1:8001/docs`.

---

## 🏋️ Melatih Model YOLOv8 Baseline

Pastikan paket `ultralytics` dan `torch` terpasang:

```bash
pip install ultralytics torch torchvision
```

Latih model menggunakan skrip otomasi:

```bash
python ai_service/train_yolo.py --epochs 50 --batch 16 --imgsz 640 --model yolov8n.pt
```

Bobot model terbaik (`best.pt`) akan otomatis disalin ke folder `ai_service/models/best.pt` dan langsung dimuat oleh FastAPI saat service dijalankan ulang.

---

## 🔗 Integrasi dengan Laravel

Pada file `.env` Laravel:

```env
AI_DIAGNOSIS_DRIVER=python_fastapi
AI_DIAGNOSIS_FASTAPI_URL=http://127.0.0.1:8001/api/v1/diagnose
```
