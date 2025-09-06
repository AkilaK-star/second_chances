import joblib
import pandas as pd
from flask import Flask, request, jsonify
import mysql.connector

# Load model and encoders
model = joblib.load('mh_model.pkl')
target_encoder = joblib.load('target_encoder.pkl')
feature_encoders = joblib.load('feature_encoders.pkl')  # new
feature_columns = joblib.load('feature_columns.pkl')

# DB config
db_config = {
    'host': 'localhost',
    'user': 'root',
    'password': 'harrystyles2003',
    'database': 'second_chances'
}

def save_response(user_id, responses, prediction):
    conn = mysql.connector.connect(**db_config)
    cursor = conn.cursor()
    for question, answer in responses.items():
        cursor.execute(
            "INSERT INTO mh_responses (user_id, question_id, answer) VALUES (%s, %s, %s)",
            (user_id, 0, answer)
        )
    cursor.execute(
        "INSERT INTO mh_results (user_id, prediction, confidence) VALUES (%s, %s, %s)",
        (user_id, prediction, 1.0)
    )
    conn.commit()
    cursor.close()
    conn.close()

app = Flask(__name__)

@app.route('/predict', methods=['POST'])
def predict():
    data = request.json
    df = pd.DataFrame([data], columns=feature_columns)

    # Encode categorical columns using saved encoders
    for col, le in feature_encoders.items():
        if col in df.columns:
            # unseen values -> assign -1
            df[col] = df[col].map(lambda x: le.transform([x])[0] if x in le.classes_ else -1)

    prediction_encoded = model.predict(df)[0]
    prediction_label = target_encoder.inverse_transform([prediction_encoded])[0]

    user_id = data.get('user_id')
    if user_id:
        save_response(user_id, data, prediction_label)

    return jsonify({'prediction': prediction_label})

if __name__ == '__main__':
    app.run(debug=True)
