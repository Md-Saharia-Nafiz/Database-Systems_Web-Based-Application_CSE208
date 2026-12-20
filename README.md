
# 🩸 BloodLink – Smart Blood Donor & Emergency Blood Management System

**BloodLink** is a smart, database-driven blood donation and emergency blood management system developed exclusively for Dhaka City. It connects blood donors with patients in need through blood group-based and area-based donor searching facilities. The platform allows users to register as blood donors, submit emergency blood requests, and access relevant donor information. It maintains organized records of donor details, blood donation history, and emergency requests. Additionally, it provides administrative monitoring, monthly reports, and blood group-wise statistics to ensure efficient and reliable blood management. 


## 📝 Project Description :

BloodLink is a smart, database-driven Blood Donor and Emergency Blood Management System designed to simplify blood donor discovery and emergency blood coordination across Dhaka City, Bangladesh. It provides a centralized platform where individuals can register as blood donors, search for suitable donors by blood group and location, and connect with available donors during critical situations.
The system focuses on efficient donor management and emergency blood request handling. Users can submit blood requests by providing patient details, required blood group, blood units, preferred hospital, location, contact information, required date, and urgency level. It also supports blood group compatibility to help identify suitable donors and makes the donor-search process more effective.
BloodLink offers comprehensive donor profile management, allowing registered donors to update their personal information, manage availability status, and maintain their previous donation records. Additionally, its Summary and Analytics section provides valuable insights into donor statistics, blood group distribution, donation history, availability records, and monthly performance to support better blood management.
The system also includes an Admin Dashboard that enables administrators to manage donor information, verify records, monitor emergency blood requests, update request statuses, and analyze overall system performance. By combining relational database management, donor coordination, emergency request processing, and analytical reporting, BloodLink aims to establish a more organized, accessible, and reliable blood donation network throughout Dhaka City.


## 🧩 Key Concepts Used :

1. **Relational Database Management System (RDBMS) :** Structured storage and management of donor, blood request, and donation information using MySQL.

2. **Database Normalization :** Organizing information into separate related tables to reduce unnecessary data duplication.

3. **Primary Key & Foreign Key :** Establishing relationships between donors, blood groups, areas, and donation records.

4. **SQL Joins :** Combining information from multiple tables to retrieve meaningful donor and blood request information.

5. **SQL Views :** Using database views to simplify donor status retrieval and reporting.

6. **SQL Aggregate Functions :** Applying COUNT(), SUM(), COALESCE(), and other functions for statistical analysis.

7. **Database Triggers :** Automatically updating the donor's last donation date and resetting verification when important donor information changes.

8. **Database Constraints :** Maintaining data integrity using NOT NULL, UNIQUE, CHECK, ENUM, and foreign key constraints.

9. **Database Indexing :** Improving search efficiency through indexes on frequently searched donor and request fields.

10. **Database Transactions :** Maintaining consistent database operations through transaction-based synchronization.


## ✨ Project Features :

**🩸 Donor Management System**

- Complete donor registration and profile management system.

- Register donors with full name, blood group, phone number, and Dhaka area.

- Support for all 8 blood groups (A+, A-, B+, B-, O+, O-, AB+, AB-).

- Prevent duplicate donor registration using unique phone number validation.

- View and manage registered donor information.

- Update donor personal information and contact details.

- Manage donor availability status (Available / Unavailable).

- Admin-based donor verification system.

- Track donor registration and verification information.

- Maintain individual donor profiles.

- Record and manage previous blood donation information.

- Automatically update the last donation date after a donation record is added.

- Display donor information based on blood group and location.

- Delete donor records when necessary.

**🔎 Advanced Blood Donor Search**

- Search donors by required blood group.

- Filter donors by specific Dhaka area.

- Search for currently available donors.

- Find donors from all 8 blood groups.

- Support blood group compatibility-based donor searching.

- Identify compatible donors for specific blood requirements.

- Display matching donor information.

- View donor contact details.

- Display donor availability status.

- Show donor last donation date.

- Find suitable donors from different areas of Dhaka.

- Retrieve relevant donor information using database queries.

**🏥 Hospital-Based Blood Request System**

- Hospital-based blood request submission.

- Select hospitals from predefined hospital suggestions.

- Includes 36 hospital names in the database.

- Select the required blood group.

- Specify the number of required blood units.

- Select the hospital location and Dhaka area.

- Provide patient information and contact details.

- Specify the required blood date.

- Select request urgency level.

- Maintain hospital-related blood request information.

- View hospital details associated with blood requests.

**🚨 Emergency Blood Request Management**

- Submit emergency blood requests through an organized form.

- Select the required blood group.

- Specify the required number of blood units.

- Provide patient name and contact information.

- Select the preferred hospital.

- Specify the patient's location in Dhaka.

- Set the required blood date.

- Select different urgency levels.

- Manage urgent and regular blood requests.

- Display available blood request information.

- Identify matching donors for open requests.

- Show the number of matching donors.

- Maintain emergency request records.

- Track blood request verification and status.

**📋 Blood Request Records Management**

- View complete blood request records.

- Display request information with patient details.

- Filter and organize blood requests.

- View requested blood groups.

- Monitor the number of requested blood units.

- Track fulfilled blood units.

- Display open, fulfilled, and closed requests.

- Monitor individual request status.

- View hospital and location information.

- Analyze blood demand based on request records.

- Maintain organized emergency blood request information.

**📊 Donor Records & Statistical Analysis**

- Display complete registered donor records.

- View total registered donor statistics.

- Analyze donors based on all 8 blood groups.

- Display blood group-wise donor distribution.

- Monitor available and unavailable donors.

- Track verified and unverified donor records.

- Analyze donor registration information.

- Monitor total blood donation records.

- Display donation history information.

- Perform monthly donor registration analysis.

- Perform monthly blood donation analysis.

- Compare donor availability across different blood groups.

- Generate statistical summaries using database queries.

- Analyze donor participation and donation activities.

**👤 My Donor Profile Management**

-  personal donor profiles using registered phone numbers.

- View complete personal donor information.

- Update donor name and personal details.

- Update registered phone number.

- Change blood group information.

- Update Dhaka area and location.

- Manage personal donor availability status.

- Mark donor status as Available or Unavailable.

- Add new blood donation records.

- View previous donation history.

- Track the last blood donation date.

- Maintain individual donation information.

- Automatically update the last donation date through database triggers.

- Delete personal donor profiles when necessary.

**🔐 Admin Dashboard &**

- Secure admin login using PIN-based authentication.

- Access centralized administrative dashboard.

- View total registered donors.

- Monitor verified and unverified donors.

- Monitor available donor statistics.

- View complete donor information.

- Verify and unverify donor records.

- Update donor information when necessary.

- Delete donor records.

- View all submitted blood requests.

- Verify and unverify blood requests.

- Update blood request status.

- Manage open, fulfilled, and closed requests.

- Monitor overall blood donation activities.

- Manage donor and emergency request information.

**📈 Admin Analytics & Reports**

- Display overall donor statistics.

- Show total registered donors.

- Analyze verified donor information.

- Monitor currently available donors.

- Display total blood request statistics.

- Analyze open and fulfilled blood requests.

- Calculate blood group-wise donor distribution.

- Perform blood group-wise supply and demand analysis.

- Compare available donors with requested blood units.

- Identify blood groups with higher blood demand.

- Display monthly donor registration statistics.

- Analyze monthly blood donation activities.

- Generate database-driven statistical reports.

- Present analytical information using charts and progress bars.

- Provide an overview of overall system performance.

**🗄️ Database Management & Automation**

- Relational database design using MySQL.

- Organized database tables for donors, blood groups, areas, hospitals, donation history, and blood requests.

- Implementation of primary keys and foreign keys.

- Establish relationships between multiple database tables.

- Apply database normalization techniques.

- Use SQL JOIN operations to retrieve related information.

- mplement SQL views for simplified data retrieval.

- Use database triggers for automatic data updates.

- Automatically update donor last donation dates.

- Reset donor verification when important donor information changes.

- Apply UNIQUE, NOT NULL, CHECK, and ENUM constraints.

- Maintain data integrity using foreign key constraints.

- Implement database indexes for optimized searching.

- Use aggregate functions for statistical analysis.

- Apply SQL transactions for database consistency.

- Maintain structured database records and relationships.

**🎨 User Interface & User Experience**

- Clean and organized web application interface.

- Responsive layout for different screen sizes.

- Interactive navigation system.

- User-friendly donor registration forms.

- Organized blood donor search interface.

- Easy-to-use emergency blood request forms.

- Interactive hospital selection suggestions.

- Organized donor and blood request records.

- Personal donor profile interface.

- Admin dashboard with statistical information.

- Visual representation of analytical data.

- Interactive notifications and status messages.

- Date selection and input validation.

- Light and dark theme support.

- Convenient donor contact shortcuts.

- Consistent design across different application sections.


## 🎯 Purpose of the Project :

The main objective of BloodLink is to develop a centralized blood donor management platform exclusively for Dhaka City. It aims to make finding suitable blood donors easier through blood group and location-based searching. The system encourages individuals to register as voluntary blood donors and simplifies emergency blood request submission and management. It maintains organized donor information, availability status, and complete donation history records. Additionally, BloodLink provides statistical reports to analyze donor availability, registration activities, and blood demand patterns. It helps improve emergency blood coordination between patients, donors, and hospitals. The project also aims to create a more organized and accessible blood donation network throughout Dhaka City. Finally, it demonstrates the practical application of database management concepts in addressing real-world healthcare coordination challenges.


## 🧠 Concepts Practiced :

1. Database Design & ER Modeling : Designing structured relational tables and establishing meaningful relationships between entities.

2. SQL Query Development : Writing SELECT, INSERT, UPDATE, and DELETE queries to perform database operations.

3. Advanced SQL Operations : Practicing JOIN, GROUP BY, ORDER BY, HAVING, aggregate functions, and subqueries.

4. Database Automation : Implementing triggers to automate important database operations and business rules.

5. Data Integrity & Validation : Applying primary keys, foreign keys, unique constraints, check constraints, and data validation.

6. Database Optimization : Using indexes and views to organize and improve database query operations.

7. Real-World Database Application Development : Integrating MySQL with PHP APIs and JavaScript to build a functional database-driven web application.

8. Stored Procedures & Functions : Implementing reusable database procedures and user-defined functions to simplify complex operations.

9. Transaction Management : Applying COMMIT, ROLLBACK, and transaction control to maintain reliable and consistent database operations.

10. User Authentication & Access Control : Managing user registration, login, and role-based access for secure system operations.

11. Data Reporting & Analytics : Generating meaningful reports using aggregate queries, statistical summaries, and monthly performance analysis.

12. Database Security & Reliability : Ensuring data protection, consistency, and controlled access through proper database management techniques.


##  ▶️ How to Run : 

**Follow these steps to run the BloodLink project on your local machine.**

**Step - 01 :** Install Required Software

Install the following software:

XAMPP (Apache and MySQL)

PHP

MySQL

A modern web browser

Visual Studio Code (Recommended)

**Step - 02 : Start XAMPP**

Open the XAMPP Control Panel.

Start the Apache server.

Start the MySQL server.

**Step - 03 : Extract the Project**

Download or clone the project repository.

Extract the ZIP file if necessary.

Locate the BloodLink-inside_Dhaka-mySQL project folder.

**Step - 04 : Move the Project Folder**

Copy the project folder into the XAMPP htdocs directory.

Example : C:\xampp\htdocs\BloodLink-inside_Dhaka-mySQL

**Step - 05 : Open phpMyAdmin**

Open your browser and visit : http://localhost/phpmyadmin

**Step - 06 : Import the Database**

Open the Import option in phpMyAdmin.

Select the database/bloodlink.sql file.

Import the SQL file.

The database named bloodlink will be created automatically.

**Step - 07 : Configure Database Connection**

Open config.php and check the database settings.

Default XAMPP configuration:

Host: 127.0.0.1

Port: 3306

Database: bloodlink

Username: root

Password: Empty by default.

Change these settings if your MySQL configuration is different.

**Step - 08 : Run the Application**

Open your web browser and visit : http://localhost/BloodLink-inside_Dhaka-mySQL/

**Step - 09 : Explore the Features**

Explore the available sections :

*Summary ; All Donors ; Donors Record ; Find Donors ; Become a Donor ; Blood Request ; Request Record ; My Profile ; Admin Dashboard*

**Step - 10 : Explore Database Queries**

Open the database/queries.sql file.

Select the bloodlink database.

Execute the queries to explore donor information, blood compatibility, donation records, emergency requests, and administrative reports.

**Note :** The project includes sample database records for demonstration. Importing bloodlink.sql recreates the database, so existing data in a database with the same name will be replaced.


## 🖼️ Output Short Video :

🎬 **Watch the short demonstration of BloodLink** to explore its major features, database operations, and smart blood donor management system. See how it connects donors with people in need and simplifies emergency blood coordination across Dhaka City.

https://github.com/user-attachments/assets/07a4631a-74e7-4eaa-ad94-8c6aaac99526


## 📚 What I Learned from This Project :

(i) Through developing this project, I gained practical experience in designing and implementing a relational database management system using MySQL.

(ii) I learned how to organize complex information into multiple related tables and establish relationships using primary keys and foreign keys. I also gained a deeper understanding of SQL queries, including JOIN operations, subqueries, aggregate functions, database views, and advanced data retrieval techniques.

(iii) This project helped me understand how database triggers can automate business rules and how constraints maintain data integrity. I also practiced database indexing, transaction management, and structured database synchronization.

(iv) Furthermore, I learned how to connect a MySQL database with a web application using PHP and JavaScript. Developing the donor registration, blood search, emergency request, profile management, and admin dashboard features improved my understanding of practical database application development.

(v) Most importantly, this project taught me how database management concepts can be applied to develop a meaningful real-world solution that addresses an important social need.


## 👨‍💻 Developed By

**Project :** BloodLink – Inside Dhaka Blood Donation Management System  
**Course :** CSE 208 – Database System  
**Database :** MySQL  
**Project Type :** Database Management System (DBMS) / Web-Based Application

<img width="477" height="125" alt="image" src="https://github.com/user-attachments/assets/6c95a631-d56d-47cb-9cbe-b3e0c9625167" />
