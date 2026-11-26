"""
TechSoePair YOLOv8 Training Script
Trains a baseline object detection model on TechSoePair's curated dataset.
Dataset: dataset/processed/detection/data.yaml
"""

import os
import sys
import argparse
from pathlib import Path

def train(
    data_yaml: str = None,
    model_name: str = "yolov8n.pt",
    epochs: int = 50,
    imgsz: int = 640,
    batch: int = 16,
    device: str = "",
    project: str = "ai_service/runs",
    name: str = "exp"
):
    try:
        import importlib
        ultralytics_mod = importlib.import_module("ultralytics")
        YOLO = getattr(ultralytics_mod, "YOLO")
    except (ImportError, ModuleNotFoundError):
        print("\n" + "=" * 60)
        print("[PERINGATAN] Modul 'ultralytics' belum terpasang di Python environment ini.")
        print("Untuk melatih model YOLOv8 secara lokal, silakan jalankan:")
        print("    pip install ultralytics torch torchvision")
        print("=" * 60 + "\n")
        sys.exit(1)

    base_dir = Path(__file__).resolve().parent.parent
    if data_yaml is None:
        data_yaml = str(base_dir / "dataset" / "processed" / "detection" / "data.yaml")

    if not os.path.exists(data_yaml):
        print(f"[ERROR] data.yaml not found at {data_yaml}")
        sys.exit(1)

    print("=" * 60)
    print("STARTING TECHSOEPAIR YOLOV8 MODEL TRAINING")
    print("=" * 60)
    print(f"Data config: {data_yaml}")
    print(f"Base model:  {model_name}")
    print(f"Epochs:      {epochs}")
    print(f"Image size:  {imgsz}")
    print(f"Batch size:  {batch}")
    print("=" * 60)

    # Initialize YOLO model
    model = YOLO(model_name)

    # Train
    results = model.train(
        data=data_yaml,
        epochs=epochs,
        imgsz=imgsz,
        batch=batch,
        device=device if device else None,
        project=project,
        name=name,
        save=True,
        plots=True,
        verbose=True
    )

    # Validate against leak-free test split
    print("\nRunning evaluation on test split...")
    metrics = model.val(split="test")
    print(f"Test mAP50: {metrics.box.map50:.4f}")
    print(f"Test mAP50-95: {metrics.box.map:.4f}")

    # Copy best weights to ai_service/models/best.pt
    best_weight_src = Path(project) / name / "weights" / "best.pt"
    target_weight = Path(__file__).resolve().parent / "models" / "best.pt"
    if best_weight_src.exists():
        target_weight.parent.mkdir(parents=True, exist_ok=True)
        import shutil
        shutil.copy2(best_weight_src, target_weight)
        print(f"\n[SUCCESS] Best model weights exported to {target_weight}")
    else:
        print(f"\nTraining completed. Weights saved in {best_weight_src}")

if __name__ == "__main__":
    parser = argparse.ArgumentParser(description="Train TechSoePair YOLOv8 Model")
    parser.add_argument("--data", type=str, default=None, help="Path to data.yaml")
    parser.add_argument("--model", type=str, default="yolov8n.pt", help="Base model weights (yolov8n.pt, yolov8s.pt, yolov8m.pt)")
    parser.add_argument("--epochs", type=int, default=50, help="Number of epochs")
    parser.add_argument("--imgsz", type=int, default=640, help="Image resolution")
    parser.add_argument("--batch", type=int, default=16, help="Batch size")
    parser.add_argument("--device", type=str, default="", help="Device to use (e.g. 0, cpu)")
    parser.add_argument("--project", type=str, default="ai_service/runs", help="Project output directory")
    parser.add_argument("--name", type=str, default="techsoepair_baseline", help="Run experiment name")

    args = parser.parse_args()
    train(
        data_yaml=args.data,
        model_name=args.model,
        epochs=args.epochs,
        imgsz=args.imgsz,
        batch=args.batch,
        device=args.device,
        project=args.project,
        name=args.name
    )
