# 🏫Hostel Management Portal

An interactive, responsive, and secure web application designed to streamline student hostel operations. Developed for **SVREC Nandyal** (Santhiram Engineering College), this platform bridges the communication gap between hostel students and the administrative management (wardens and staff).

---

## 🚀 Key Features

### 👨‍🎓 Student Features

- **Secure Authentication:** Easy sign-up and login with credentials validation.
- **Outing Permission Requests:** Submit digital request forms for outing permissions with reasons and phone verification.
- **Online Complaint Box:** File complaints directly to the management from the student dashboard.
- **Fee Payment Verification:** Make payments and upload screenshots of payment receipts for warden approval.
- **Staff Directory Access:** Access contact numbers and details of hostel staff for emergencies.

### 👮 Administrator Features

- **Centralized Admin Control Panel:** Manage complaints, outing requests, fee uploads, and staff members from a single dashboard.
- **Fee Verification Portal:** Review students' submitted payment receipts and screenshots.
- **Outing Request Manager:** Track outing requests with students' names, IDs, phone numbers, and reasons.
- **Complaints Resolver:** List and search through active student complaints.
- **Staff Directory Control:** Add new staff members (roles, subjects, courses, and contact numbers) and delete records when needed.

---

## 🛠️ Technology Stack

| Component         | Technology / Library             | Description                                                           |
| :---------------- | :------------------------------- | :-------------------------------------------------------------------- |
| **Backend**       | PHP 7.4+                         | Core business logic, form handling, and session redirection           |
| **Database**      | MySQL                            | Persistent data storage using MySQLi with Prepared Statements         |
| **Frontend**      | HTML5, CSS3, JS                  | Structural layout and user-interaction scripts                        |
| **CSS Framework** | Bootstrap 5 & Tailwind CSS       | Responsive grids, utility classes, and custom admin dashboard styling |
| **Typography**    | Poppins & Raleway (Google Fonts) | Modern, clean typography aesthetics                                   |
| **Icons**         | FontAwesome 6                    | High-quality vector icons for buttons and navigations                 |

---

## 📊 Database Architecture

The database is built on **MySQL** and named `hostel_management` (locally) or `ezyro_42107687_Hotel_management` (when deployed live). Below is the Entity-Relationship structure:

```mermaid
erDiagram
    LOGIN {
        varchar Email PK
        varchar password
        varchar Phone
    }
    ONLINECOMPLAINT {
        int id_auto PK
        varchar Name
        varchar ID
        varchar Branch
        varchar group
        text Complaint
    }
    ONLINE_FEE {
        int id_auto PK
        varchar Id
        varchar Name
        varchar Branch
        varchar amount
        varchar screenshot_path
    }
    OUTINGPERMISSION {
        int id_auto PK
        varchar Id
        varchar Name
        varchar Branch
        varchar Phonenumber
        text Reason
    }
    STAFFDATAENTRY {
        int id_auto PK
        varchar Name
        varchar Phone
        varchar branch
        varchar cource
        varchar subject
    }
```

### Table Definitions

#### 1. `login`

Stores user credentials for portal login access.

- **`Email`** `VARCHAR(255)` (Primary Key)
- **`password`** `VARCHAR(255)`
- **`Phone`** `VARCHAR(20)`

#### 2. `onlinecomplaint`

Filed student complaints.

- **`id_auto`** `INT` (Auto Increment, Primary Key)
- **`Name`** `VARCHAR(255)`
- **`ID`** `VARCHAR(50)` (Student Registration Number)
- **`Branch`** `VARCHAR(100)`
- **`group`** `VARCHAR(100)`
- **`Complaint`** `TEXT`

#### 3. `online_fee`

Fee payment entries with verification screenshot records.

- **`id_auto`** `INT` (Auto Increment, Primary Key)
- **`Id`** `VARCHAR(50)` (Student Registration Number)
- **`Name`** `VARCHAR(255)`
- **`Branch`** `VARCHAR(100)`
- **`amount`** `VARCHAR(50)`
- **`screenshot_path`** `VARCHAR(255)` (Path to the uploaded screenshot file)

#### 4. `outingpermission`

Requests for hostel outings.

- **`id_auto`** `INT` (Auto Increment, Primary Key)
- **`Id`** `VARCHAR(50)`
- **`Name`** `VARCHAR(255)`
- **`Branch`** `VARCHAR(100)`
- **`Phonenumber`** `VARCHAR(20)`
- **`Reason`** `TEXT`

#### 5. `staffdataentry`

Hostel crew and staff records.

- **`id_auto`** `INT` (Auto Increment, Primary Key)
- **`Name`** `VARCHAR(255)`
- **`Phone`** `VARCHAR(20)`
- **`branch`** `VARCHAR(100)`
- **`cource`** `VARCHAR(100)`
- **`subject`** `VARCHAR(100)`

---

## 🔒 Security Implementation Details

- **SQL Injection Prevention:** Every query executing dynamic user input is bound using PHP MySQLi prepared statements (`$conn->prepare()`, `bind_param()`, and `$stmt->execute()`).
- **File Upload Filter:** The online fee page permits uploading images with specific extensions only (`jpg`, `jpeg`, `png`, `webp`, `gif`). The script assigns unique hash-based filenames (`md5(time().name)`) and moves them securely to `./uploads/` to prevent file execution vulnerabilities.
- **Host Detection:** Automatically adapts to local environment (XAMPP root credentials) or production environment (configured server credentials) inside `connection.php`.
- **Automated Alerts:** Handled by a responsive glassmorphic script `response_template.php` which renders success/failure actions along with developer-only logs during failures.

---

## 📦 Directory Structure

```text
📁 hostel-management/
│
├── 📁 css/                         # Custom and Framework CSS styles
├── 📁 fonts/                       # Custom project typography
├── 📁 images/                      # Project static images
├── 📁 js/                          # Vendor & custom javascript files
├── 📁 uploads/                     # (Generated) Target folder for paid fee screenshots
│
├── 📝 Dashboard.html               # Main Student Portal Home page
├── 📝 Registration.html            # New user account sign-up form
├── 📝 Online_fee.html              # Students payment and upload form
├── 📝 Online_complain.html         # Students complaint registration form
├── 📝 Outing_permission.html       # Students outing request form
├── 📝 staff_data_management.html   # Students viewable staff directory page
│
├── 📝 admin.html                   # Admin dashboard hub
├── 📝 admin_fee.php                # View fee records and screenshots (Admin)
├── 📝 admin_complaints.php         # Resolve student complaints (Admin)
├── 📝 admin_outing.php             # Review outing requests (Admin)
├── 📝 staffdetails.php             # Directory of registered staff (Admin)
├── 📝 staffentry.html              # Add new staff member form (Admin)
│
├── ⚙️ setup_database.php            # Automated local database initialization script
├── ⚙️ connection.php                # Environment-aware database connection script
├── ⚙️ Login_validation.php          # Verify credentials
├── ⚙️ registration.php              # Insert new user credentials
├── ⚙️ onlinefee.php                 # Handle fee upload validation
├── ⚙️ onlinecomplaint.php           # Insert student complaint
├── ⚙️ Outingpermission.php          # Insert outing request
├── ⚙️ staffentry.php                # Insert new staff member details
└── 📝 README.md                    # Project documentation file (This file)
```

---

## ⚙️ Installation & Setup Instructions

### Prerequisites

- **Local Web Server:** [XAMPP](https://www.apachefriends.org/) or [WAMP](https://www.wampserver.com/en/) (packaged with PHP 7.4+ and MySQL Server).
- **Web Browser:** Chrome, Edge, Firefox, or Safari.

### Local Setup Steps

1. **Move files to Server Directory:**
   Copy the project directory to your local server document root:
   - For XAMPP: `C:\xampp\htdocs\hostel-management\`
   - For WAMP: `C:\wamp64\www\hostel-management\`

2. **Start Servers:**
   Launch the **XAMPP Control Panel** and start both **Apache** and **MySQL** services.

3. **Initialize the Database:**
   Open your browser and navigate to:

   ```text
   http://localhost/hostel-management/setup_database.php
   ```

   _Note: This script will automatically create the `hostel_management` database, initialize all 5 tables, and register the default administrator login credentials._

4. **Run the Application:**
   Open the home page of the application:
   ```text
   http://localhost/hostel-management/index.html
   ```

### Default Credentials

To access the admin features, use the default credentials seeded by the setup script:

- **Admin Email:** `admin@gmail.com`
- **Admin Password:** `admin123`

---
## Live Link of Project:
To acess the live project 
    Link == > `https://hostelmanagement9652.liveblog365.com/`

## 👥 Authors & SVREC Team

This portal was developed by **Deepak** (Full Stack Engineer) and student peers at **SVREC Nandyal**.

- **College:** Svr Engineering College (SVREC), Nandyal, Andhra Pradesh, India
- **Contact Email:** 21438cm011@mail.com
- **Phone:** +91 9652462235
