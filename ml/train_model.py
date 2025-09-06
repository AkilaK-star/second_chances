import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.preprocessing import LabelEncoder
from sklearn.metrics import accuracy_score
import joblib

# Load dataset
data = pd.read_csv('Mental Health Dataset.csv')

if 'Timestamp' in data.columns:
    data.drop('Timestamp', axis=1, inplace=True)

target_col = 'treatment'
y = data[target_col]
X = data.drop(target_col, axis=1)

# Encode categorical columns and save LabelEncoders
encoders = {}
for col in X.select_dtypes(include=['object']).columns:
    le = LabelEncoder()
    X[col] = le.fit_transform(X[col].astype(str))
    encoders[col] = le  # Save encoder

# Encode target
le_target = LabelEncoder()
y = le_target.fit_transform(y.astype(str))

# Split
X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42)

# Train
model = RandomForestClassifier(n_estimators=50, max_depth=10, random_state=42, n_jobs=-1)
model.fit(X_train, y_train)

# Accuracy
y_pred = model.predict(X_test)
print("Accuracy:", accuracy_score(y_test, y_pred))

# Save model and encoders
joblib.dump(model, 'mh_model.pkl', compress=3)
joblib.dump(le_target, 'target_encoder.pkl', compress=3)
joblib.dump(encoders, 'feature_encoders.pkl', compress=3)  # save all encoders
joblib.dump(list(X.columns), 'feature_columns.pkl', compress=3)

print("Model and encoders saved successfully!")
