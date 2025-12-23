from flask import Flask, request, jsonify
import joblib

app = Flask(__name__)

# Load model & vectorizer
clf = joblib.load("intent_model.pkl")
vectorizer = joblib.load("vectorizer.pkl")

@app.route("/nlp", methods=["POST"])
def classify_intent():
    data = request.json
    text = data.get("text", "")
    
    X_test = vectorizer.transform([text])
    intent = clf.predict(X_test)[0]

    return jsonify({"intent": intent})

if __name__ == "__main__":
    app.run(port=5000)
