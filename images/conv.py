from PIL import Image
import pillow_avif
import os

image_extensions = (".png", ".jpg", ".jpeg", ".bmp", ".tiff", ".avif")

MAX_DIM = 2600  # Optional: resize biggest images for extra compression

def resize_if_large(img):
    w, h = img.size
    if max(w, h) > MAX_DIM:
        scale = MAX_DIM / max(w, h)
        return img.resize((int(w * scale), int(h * scale)), Image.LANCZOS)
    return img

for file in os.listdir("."):
    if file.lower().endswith(image_extensions):
        img = Image.open(file)
        img = img.convert("RGB")  # Ensures compatibility

        img = resize_if_large(img)

        output_file = os.path.splitext(file)[0] + ".webp"

        img.save(
            output_file,
            "WEBP",
            quality=60,      # Balance quality & size
            method=6,        # Max compression effort
            optimize=True,   # Better entropy coding
            lossless=False
        )

        print(f"✅ Optimized: {file} → {output_file}")

print("🚀 All done! Images now look good & weigh less.")
