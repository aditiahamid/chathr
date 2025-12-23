import json
import joblib
import re
import nltk
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.tree import DecisionTreeClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import classification_report, accuracy_score

# Unduh stopwords indonesia dari nltk
nltk.download('stopwords')
from nltk.corpus import stopwords

# === STEP 1: Load Data JSON ===
with open("intent_data.json", "r", encoding="utf-8") as f:
    data = json.load(f)

texts_raw = [item["text"] for item in data]
labels = [item["intent"] for item in data]

# === STEP 2: Preprocessing Manual ===
stopwords_indonesia = set(stopwords.words('indonesian'))

def clean_text(text):
    text = text.lower()
    text = re.sub(r'[^a-z\s]', '', text)  # hapus angka dan simbol
    tokens = text.split()
    tokens = [word for word in tokens if word not in stopwords_indonesia]
    return ' '.join(tokens)

texts = [clean_text(t) for t in texts_raw]

# === STEP 3: Vectorizer TF-IDF ===
vectorizer = TfidfVectorizer(ngram_range=(1,2))
X = vectorizer.fit_transform(texts)
y = labels

# === STEP 4: Split Data 80% Train - 20% Test ===
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# === STEP 5: Train Model Decision Tree ===
clf = DecisionTreeClassifier()
clf.fit(X_train, y_train)

# === STEP 6: Evaluate on Test Set ===
y_pred = clf.predict(X_test)

print("📊 === Evaluation Report ===")
print("Accuracy:", accuracy_score(y_test, y_pred))
print(classification_report(y_test, y_pred))

# === STEP 7: (Optional) Train on Full Data ===
clf_final = DecisionTreeClassifier()
clf_final.fit(X, y)

# === STEP 8: Save Model & Vectorizer ===
joblib.dump(clf_final, "intent_model.pkl")
joblib.dump(vectorizer, "vectorizer.pkl")
print("✅ Model dan vectorizer berhasil disimpan.")
