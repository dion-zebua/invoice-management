# Buat branch kosong
git switch --orphan code

# Hapus file dari tracking Git (tidak menghapus file fisik)
git rm -r --cached .

# Tambahkan hanya isi folder SC
git add "Tugas 10 ~ Konstruksi Dan Implementasi/SC/"

# Commit
git commit -m "Initial source code"

# Push ke GitHub
git push -u origin code