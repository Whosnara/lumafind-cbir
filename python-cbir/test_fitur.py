import cv2
import numpy as np

# Baca gambar sample.jpg dari folder yang sama dengan file ini
gambar = cv2.imread("kng3.jpg")

if gambar is None:
    print("Gambar tidak ditemukan! Pastikan file sample.jpg ada di folder ini.")
    exit()

print("Ukuran asli gambar  :", gambar.shape)

# Samakan ukuran gambar menjadi 256 x 256 piksel
gambar = cv2.resize(gambar, (256, 256))
print("Ukuran setelah resize:", gambar.shape)

# Ubah warna dari BGR ke HSV
hsv = cv2.cvtColor(gambar, cv2.COLOR_BGR2HSV)

# Hitung histogram warna: 8 bagian H x 8 bagian S x 8 bagian V = 512 fitur
hist = cv2.calcHist(
    [hsv],
    [0, 1, 2],
    None,
    [8, 8, 8],
    [0, 180, 0, 256, 0, 256]
)

# Ratakan histogram menjadi 512 angka, lalu normalisasi agar totalnya 1
fitur = hist.flatten()
fitur = fitur / fitur.sum()

print("Jumlah fitur        :", len(fitur))
print("Total nilai fitur   :", round(float(fitur.sum()), 4))
print("10 fitur pertama    :", np.round(fitur[:10], 4))

# Tampilkan 5 kelompok warna yang paling banyak muncul
lima_terbesar = np.argsort(fitur)[::-1][:5]
print("5 bin warna paling dominan:")
for nomor_bin in lima_terbesar:
    print(f"  bin ke-{nomor_bin}: {fitur[nomor_bin] * 100:.2f}% piksel")