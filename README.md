# Heart Health Pro

AI-Based Heart Health Prediction System for monitoring heart indicators, storing wearable-style health readings, generating risk predictions, and managing alerts.

## Requirements

- XAMPP with Apache and MySQL
- PHP with MySQLi enabled
- Browser access to `http://localhost`

## Setup

1. Start Apache and MySQL from XAMPP.
2. Place the project folder at `C:\xampp\htdocs\Heart_Health_Pro`.
3. Open phpMyAdmin.
4. Import `database/schema.sql`.
5. Open:
   `http://localhost/Heart_Health_Pro/`

## Demo Accounts

Admin:
- Email: `admin@heart.com`
- Password: `admin123`

User:
- Email: `user@heart.com`
- Password: `user123`

## Main Features

- Responsive professional dashboard
- User registration and login
- Manual health data entry
- Smart bracelet API endpoint
- Heart rate trend charts
- AI-style risk score and Low/Medium/High classification
- Automatic alerts for Medium and High risk
- Admin dashboard, reports, and consolidated user profile view

## Project Structure

- `assets/`: CSS and JavaScript files
- `config/`: database connection
- `database/`: schema and demo data
- `includes/`: shared authentication, helpers, header, and footer
- `modules/health/`: health readings
- `modules/prediction/`: prediction flow and results
- `modules/alerts/`: user alerts
- `modules/admin/`: admin dashboard, reports, and user management
- `api/`: bracelet sync API
- `ai_model/`: prediction helpers and model scripts

## Bracelet API Example

POST `/Heart_Health_Pro/api/bracelet_api.php`

```json
{
  "user_id": 2,
  "heart_rate": 95,
  "oxygen_level": 96,
  "systolic_bp": 130,
  "activity_minutes": 25,
  "steps": 3000,
  "activity": "Bracelet Sync"
}
```
