import sys
import json


def predict_risk(heart_rate, oxygen_level, systolic_bp, activity_minutes, age):
    score = 0
    reasons = []

    if heart_rate >= 120 or heart_rate < 50:
        score += 35
        reasons.append("Abnormal heart rate")
    elif heart_rate >= 100:
        score += 20
        reasons.append("High heart rate")
    elif heart_rate >= 90:
        score += 10
        reasons.append("Slightly elevated heart rate")

    if oxygen_level < 92:
        score += 30
        reasons.append("Low oxygen level")
    elif oxygen_level < 95:
        score += 18
        reasons.append("Slightly low oxygen level")

    if systolic_bp >= 160:
        score += 30
        reasons.append("Very high blood pressure")
    elif systolic_bp >= 140:
        score += 20
        reasons.append("High blood pressure")
    elif systolic_bp >= 130:
        score += 10
        reasons.append("Elevated blood pressure")

    if activity_minutes < 15:
        score += 15
        reasons.append("Very low physical activity")
    elif activity_minutes < 30:
        score += 8
        reasons.append("Low physical activity")

    if age >= 60:
        score += 15
        reasons.append("Higher age risk factor")
    elif age >= 45:
        score += 8
        reasons.append("Moderate age risk factor")

    score = min(score, 100)

    if score >= 70:
        risk_level = "High"
        recommendation = "Immediate medical consultation is recommended. The user should monitor heart indicators closely."
    elif score >= 40:
        risk_level = "Medium"
        recommendation = "The user should improve activity, monitor health regularly, and consult a doctor if symptoms appear."
    else:
        risk_level = "Low"
        recommendation = "Current indicators are within an acceptable range. Continue healthy habits."

    return {
        "risk_level": risk_level,
        "score": score,
        "reasons": reasons,
        "recommendation": recommendation
    }


if __name__ == "__main__":
    try:
        heart_rate = int(sys.argv[1])
        oxygen_level = int(sys.argv[2])
        systolic_bp = int(sys.argv[3])
        activity_minutes = int(sys.argv[4])
        age = int(sys.argv[5])

        result = predict_risk(
            heart_rate,
            oxygen_level,
            systolic_bp,
            activity_minutes,
            age
        )

        print(json.dumps(result))

    except Exception as e:
        print(json.dumps({
            "error": str(e),
            "risk_level": "Unknown",
            "score": 0,
            "recommendation": "Prediction failed."
        }))