# predict.py
import joblib
import pandas as pd

# Load saved model and encoders
model = joblib.load("mh_model.pkl")
target_encoder = joblib.load("target_encoder.pkl")

# Example input (replace with user input later)
new_data = pd.DataFrame([{
    "Gender": "Male",
    "Country": "Sri Lanka",
    "Occupation": "IT",
    "self_employed": "No",
    "family_history": "Yes",
    "treatment": "No",
    "Days_Indoors": 5,
    "Growing_Stress": "Yes",
    "Changes_Habits": "No",
    "Mental_Health_History": "Yes",
    "Mood_Swings": "Yes",
    "Coping_Struggles": "Yes",
    "Work_Interest": "Low",
    "Social_Weakness": "Yes",
    "care_options": "Yes"
}])

# Encode categorical features (must match training encoding)
categorical_cols = ["Gender","Country","Occupation","self_employed",
                    "family_history","treatment","Growing_Stress",
                    "Changes_Habits","Mental_Health_History","Mood_Swings",
                    "Coping_Struggles","Work_Interest","Social_Weakness","care_options"]

for col in categorical_cols:
    new_data[col] = new_data[col].astype("category").cat.codes

# Make prediction
prediction = model.predict(new_data)[0]
predicted_label = target_encoder.inverse_transform([prediction])[0]

print(f"Predicted Result: {predicted_label}")
