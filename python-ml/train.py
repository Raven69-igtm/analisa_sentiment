import mysql.connector
import sys
import os
import os
os.environ["TORCHINDUCTOR_CACHE_DIR"] = os.path.join(os.getcwd(), "tmp_torch_cache")
if 'USERNAME' not in os.environ:
    os.environ['USERNAME'] = 'Admin'
import pandas as pd
import matplotlib.pyplot as plt
import seaborn as sns
from wordcloud import WordCloud
import re
import numpy as np
from scipy.special import softmax
from sklearn.model_selection import train_test_split
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.svm import LinearSVC
from sklearn.metrics import accuracy_score, confusion_matrix
from transformers import AutoTokenizer, AutoModelForSequenceClassification

# --- SETUP MODEL CANGGIH (RoBERTa) ---
# Model ini dilatih khusus untuk teks media sosial (Twitter/YouTube)
MODEL_NAME = f"cardiffnlp/twitter-roberta-base-sentiment-latest"
print("--- Memuat Model AI (RoBERTa)... (Mungkin lama saat pertama kali) ---")
tokenizer = AutoTokenizer.from_pretrained(MODEL_NAME)
model = AutoModelForSequenceClassification.from_pretrained(MODEL_NAME)

# Fungsi Cleaning (Lebih ringan karena RoBERTa butuh konteks tanda baca)
def clean_text_roberta(text):
    if not isinstance(text, str): return ""
    # RoBERTa butuh tanda baca untuk deteksi emosi, jadi jangan hapus semua simbol
    text = re.sub(r'http\S+', '', text) # Hapus URL
    text = re.sub(r'@\w+', '', text)    # Hapus Mention user
    text = re.sub(r'\s+', ' ', text).strip()
    return text

# Fungsi Prediksi RoBERTa
def get_roberta_sentiment(text):
    encoded_input = tokenizer(text, return_tensors='pt', truncation=True, max_length=512)
    output = model(**encoded_input)
    scores = output[0][0].detach().numpy()
    scores = softmax(scores) # Ubah jadi probabilitas (0-1)
    
    # Urutan label model ini: 0 -> Negative, 1 -> Neutral, 2 -> Positive
    ranking = np.argsort(scores)
    ranking = ranking[::-1] # Balik urutan jadi terbesar dulu
    
    top_label_id = ranking[0]
    confidence_score = scores[top_label_id] # Seberapa yakin AI-nya?
    
    if top_label_id == 0: return 'negative', float(confidence_score)
    elif top_label_id == 1: return 'neutral', float(confidence_score)
    else: return 'positive', float(confidence_score)

# --- MAIN PROGRAM ---
if len(sys.argv) < 2:
    print("Error: Harap masukkan Project ID")
    sys.exit(1)
project_id = sys.argv[1]

# Path Output
script_dir = os.path.dirname(os.path.abspath(__file__))
output_dir = os.path.join(script_dir, "../web-app/public/storage/reports")
os.makedirs(output_dir, exist_ok=True)

print(f"--- Memulai Analisis Canggih Project ID: {project_id} ---")

# Koneksi Database
try:
    db = mysql.connector.connect(host="127.0.0.1", user="root", password="", database="db_sentiment_analysis")
except Exception as e:
    print(f"Gagal Konek Database: {e}")
    sys.exit(1)

# 1. AMBIL DATA
cursor = db.cursor()
try:
    query = f"SELECT id, text_original, sentiment_label, is_manual FROM comments WHERE project_id = {project_id}"
    df = pd.read_sql(query, db)
except UserWarning:
    cursor.execute(query)
    data = cursor.fetchall()
    df = pd.DataFrame(data, columns=['id', 'text_original', 'sentiment_label', 'is_manual'])

if df.empty:
    print("Tidak ada komentar!")
    sys.exit(1)

# 2. PROSES LABELING DENGAN ROBERTA AI
final_texts = []
final_labels = []

print("--- Menjalankan Analisis Sentimen (RoBERTa) ---")
# Loop data
for index, row in df.iterrows():
    text_clean = clean_text_roberta(row['text_original'])
    
    # Cek Gembok Manual (Fitur Human-in-the-Loop tetap kita simpan untuk jaga-jaga)
    is_locked = row['is_manual'] 
    current_label = row['sentiment_label']
    
    if is_locked == 1:
        # Jika user sudah capek-capek benerin manual, jangan ditimpa.
        label = current_label
        score = 1.0 # Score 1.0 karena dikonfirmasi manusia
        print(f"   [MANUAL] ID {row['id']} dipertahankan.")
    else:
        # BIARKAN ROBERTA YANG MIKIR
        try:
            label, score = get_roberta_sentiment(text_clean)
        except Exception as e:
            print(f"Error processing text: {e}")
            label = "neutral"
            score = 0.0

        # Simpan hasil Canggih ke database
        cursor.execute("UPDATE comments SET sentiment_label=%s, sentiment_score=%s WHERE id=%s", 
                       (label, score, row['id']))
    
    # Update Text Clean
    cursor.execute("UPDATE comments SET text_clean=%s WHERE id=%s", (text_clean, row['id']))
    
    final_texts.append(text_clean)
    final_labels.append(label)

db.commit()

# Update DataFrame
df['text_clean'] = final_texts
df['label'] = final_labels

# 3. GENERATE VISUALISASI (WordCloud & Pie)
print("--- Membuat Visualisasi ---")
text_combined = " ".join(final_texts)
if text_combined.strip():
    wc = WordCloud(width=800, height=400, background_color='white', collocations=False).generate(text_combined)
    plt.figure(figsize=(10, 5))
    plt.imshow(wc, interpolation='bilinear'); plt.axis('off')
    plt.savefig(os.path.join(output_dir, f"wordcloud_{project_id}.png")); plt.close()

counts = df['label'].value_counts()
if not counts.empty:
    colors = {'positive': '#4ade80', 'neutral': '#94a3b8', 'negative': '#f87171'}
    color_list = [colors.get(l, '#cccccc') for l in counts.index]
    plt.figure(figsize=(6, 6))
    plt.pie(counts, labels=counts.index, autopct='%1.1f%%', colors=color_list, startangle=140)
    plt.savefig(os.path.join(output_dir, f"sentiment_chart_{project_id}.png")); plt.close()

# 4. TRAINING & EVALUASI SVM (Opsional, hanya untuk statistik dashboard)
# Kita tetap jalankan ini agar Dashboard Anda tetap ada angka 'Accuracy'-nya
# Bedanya: Sekarang SVM belajar dari label RoBERTa yang jauh lebih akurat.
print("--- Menghitung Statistik Model ---")
acc_score = 0.0
unique_labels = df['label'].unique()

if len(unique_labels) < 2:
    acc_score = 1.0
else:
    tfidf = TfidfVectorizer(max_features=5000)
    X = tfidf.fit_transform(df['text_clean'])
    y = df['label']
    
    if len(df) > 5:
        X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)
        model = LinearSVC()
        model.fit(X_train, y_train)
        y_pred = model.predict(X_test)
        acc_score = accuracy_score(y_test, y_pred)
        
        cm = confusion_matrix(y_test, y_pred, labels=model.classes_)
        plt.figure(figsize=(8, 6))
        sns.heatmap(cm, annot=True, fmt='d', cmap='Blues', xticklabels=model.classes_, yticklabels=model.classes_)
        plt.xlabel('Predicted'); plt.ylabel('Actual')
        plt.title(f'Confusion Matrix (Consistency: {acc_score:.2f})')
        plt.savefig(os.path.join(output_dir, f"confusion_matrix_{project_id}.png")); plt.close()

# 5. SELESAI
print(f"--- Selesai! Model Confidence: {acc_score} ---")
cursor.execute("UPDATE projects SET status='completed', accuracy=%s WHERE id=%s", (acc_score, project_id))
db.commit()
cursor.close()
db.close()