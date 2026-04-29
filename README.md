# F-Moji (Facial Emotion to Emoji Recognition)

F-Moji is a web-based application designed to recognize facial expressions and map them to corresponding emojis. It provides multiple methods for Facial Emotion Recognition (FER) to accommodate different image qualities and processing requirements. The project consists of a Python Flask backend for emotion detection using various deep learning and computer vision models, and a PHP frontend for the user interface.

## 👥 Project Team

**Minor Project 19AITMC1 - 6th Semester, Chandigarh University**
- **Developed By:**
  - Shubham Kumar Bansal (19BCS4318)
  - Avicahl Salaria (19BCS4328)
  - Sai Sandeep (19BCS4327)
  - Nishant Sharma (19BCS4309)
- **Subject Teacher:** Chandra Bhan Singh

## 🌟 Features

- **Web Cam & Image URL Support:** Capture expressions live via webcam or provide a direct URL to an image.
- **Multiple Recognition Methods:**
  - **FER 2013:** Highest accuracy, handles low-quality images well. Detects 7 emotions (happy, sad, angry, surprise, neutral, fear, disgust).
  - **DeepFace:** Average accuracy, good for minimum understandable quality images. Detects 7 emotions.
  - **Haarcascade (Custom Trained):** Lowest accuracy, works best with high-quality images. Detects 5 emotions (happy, sad, angry, surprise, neutral).
- **Result & History Management:** View past recognition results, an Emoji table mapping, and documentation.

## 🛠 Tech Stack

- **Backend:** Python (Flask)
- **Computer Vision & ML:** OpenCV, DeepFace, FER, LBPHFaceRecognizer
- **Frontend:** PHP, HTML, CSS
- **Database:** MySQL

## 🚀 Setup & Installation

### Prerequisites
- Python 3.x installed
- PHP and a Web Server (e.g., XAMPP, WAMP, or standalone PHP server)
- MySQL Server

### 1. Database Setup
1. Open your MySQL client (like phpMyAdmin or MySQL CLI).
2. Create a new database named `fmoji`.
3. *(If a schema file is provided in the project, import it. Otherwise, the PHP scripts may initialize tables automatically).*
4. The default database configuration expects:
   - Host: `localhost`
   - User: `Shubham`
   - Password: `Shubham`
   *(You can change these in `php/config.php` if your local setup differs).*

### 2. Python Backend Setup
1. Navigate to the `python/fmoji` directory:
   ```bash
   cd "python/fmoji"
   ```
2. Install the required Python dependencies:
   ```bash
   pip install flask requests opencv-python opencv-contrib-python deepface fer numpy pillow
   ```
3. Run the Flask application:
   ```bash
   python app.py
   ```
   *The Flask backend will typically start on `http://127.0.0.1:5000`.*

### 3. PHP Frontend Setup
1. Move the `php` directory to your web server's root directory (e.g., `htdocs` for XAMPP).
2. Alternatively, navigate to the `php` folder and start a built-in PHP server:
   ```bash
   cd php
   php -S localhost:8000
   ```
3. Open your browser and go to `http://localhost:8000` (or your appropriate local server URL).

## 📄 Usage Info

1. On the home page, select your preferred input method: Web Cam or Image URL.
2. Select the processing algorithm based on your image quality (FER 2013, DeepFace, or Haarcascade).
3. The system will detect faces, classify the emotion, and return an annotated image alongside the predicted emotion/emoji data.
4. You can download or delete processed images, view history (`All Results`), or manage emojis from the navigation menu.

## 📁 Project Structure

- `docs/`: Contains project documentation (Presentation, PDF Report, Research Paper).
- `php/`: The frontend application, UI views, and MySQL database connection logic.
- `python/fmoji/`: The Flask backend, including:
  - `app.py`: Flask API endpoints serving the different models.
  - `run.py`: Script to process images and train the custom `LBPHFaceRecognizer`.
  - `facial_expressions/`: Custom model dataset, Haar cascades, and saved trainer (`trainer.yml`).
