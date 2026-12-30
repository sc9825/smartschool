import datetime
import os
import random

# Seed for deterministic, high quality data
random.seed(101)

output_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), "school_data_sep_to_dec.sql")

def esc(val):
    if val is None:
        return "NULL"
    if isinstance(val, (int, float)):
        return str(val)
    s = str(val).replace("'", "''")
    return f"'{s}'"

lines = []
lines.append("-- =====================================================")
lines.append("-- Smart School Management System - Large Dataset")
lines.append("-- 350 Students, 225 Parents (1 or 2 children each)")
lines.append("-- Classes 1 to 10 (Sections A & B), 24 Teachers, Core Subjects")
lines.append("-- Attendance: Sep 1, 2026 to Dec 2, 2026")
lines.append("-- Passwords: admin@123 (Admin), teacher@123 (Teacher), parent@123 (Parent)")
lines.append("-- =====================================================\n")

lines.append("CREATE DATABASE IF NOT EXISTS smart_school;")
lines.append("USE smart_school;\n")

# DDL: Create tables if they do not exist
lines.append("""-- =========================
-- TABLE DEFINITIONS (DDL)
-- =========================

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS teacher (
    id INT AUTO_INCREMENT PRIMARY KEY,
    teacherid VARCHAR(30) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    subject VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS parent (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parentid VARCHAR(30) UNIQUE NOT NULL,
    pass VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name VARCHAR(50) NOT NULL,
    section VARCHAR(20) NOT NULL,
    class_teacher INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(30),
    class_id INT DEFAULT NULL,
    teacher_id INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(30) UNIQUE NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    gender VARCHAR(20),
    dob DATE,
    email VARCHAR(100),
    phone VARCHAR(20),
    address TEXT,
    class_id INT,
    parent_id INT,
    password VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    created_by INT DEFAULT NULL,
    created_by_role ENUM('admin','teacher') NOT NULL DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS notices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    notice_type VARCHAR(50) DEFAULT 'General',
    notice_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    status ENUM('Present','Absent','Late') NOT NULL,
    remark VARCHAR(255),
    marked_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(student_id, attendance_date)
);

CREATE TABLE IF NOT EXISTS attendance_correction (
    id INT AUTO_INCREMENT PRIMARY KEY,
    attendance_id INT NOT NULL,
    requested_status VARCHAR(20),
    reason TEXT,
    status ENUM('Pending','Approved','Rejected') DEFAULT 'Pending',
    approved_by INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

DROP TABLE IF EXISTS teacher_announcements;
""")

# Clean reload
lines.append("SET FOREIGN_KEY_CHECKS = 0;")
lines.append("TRUNCATE TABLE attendance_correction;")
lines.append("TRUNCATE TABLE attendance;")
lines.append("TRUNCATE TABLE announcements;")
lines.append("TRUNCATE TABLE notices;")
lines.append("TRUNCATE TABLE students;")
lines.append("TRUNCATE TABLE subjects;")
lines.append("TRUNCATE TABLE classes;")
lines.append("TRUNCATE TABLE parent;")
lines.append("TRUNCATE TABLE teacher;")
lines.append("TRUNCATE TABLE admin;")
lines.append("SET FOREIGN_KEY_CHECKS = 1;\n")

# 1. ADMINS (All with password admin@123)
lines.append("-- =========================")
lines.append("-- 1. ADMINS")
lines.append("-- =========================")
lines.append("""INSERT INTO admin (id, username, pass, fullname, email) VALUES
(1, 'admin1', SHA1('admin@123'), 'Rajesh Sharma', 'admin@smartschool.edu.in'),
(2, 'admin2', SHA1('admin@123'), 'Priya Patel', 'priya.patel@smartschool.edu.in'),
(3, 'admin3', SHA1('admin@123'), 'Sunil Saxena', 'sunil.saxena@smartschool.edu.in');
""")

# 2. TEACHERS (24 Teachers, all with password teacher@123)
lines.append("-- =========================")
lines.append("-- 2. TEACHERS (All password: teacher@123)")
lines.append("-- =========================")
teacher_names = [
    ("Amit Kumar Verma", "Mathematics", "9876543201"),
    ("Sunita Sharma", "Science", "9876543202"),
    ("Vikram Singh", "English", "9876543203"),
    ("Ananya Iyer", "Computer Science", "9876543204"),
    ("Manoj Deshmukh", "Social Science", "9876543205"),
    ("Kavita Joshi", "Hindi", "9876543206"),
    ("Rajesh Kulkarni", "Mathematics", "9876543207"),
    ("Meenakshi Sundaram", "Science", "9876543208"),
    ("Deepa Menon", "English", "9876543209"),
    ("Harish Chandra", "Hindi", "9876543210"),
    ("Arvind Swaminathan", "Social Science", "9876543211"),
    ("Rahul Bhatnagar", "Computer Science", "9876543212"),
    ("Geeta Pillai", "Environmental Studies (EVS)", "9876543213"),
    ("Suresh Joshi", "Mathematics", "9876543214"),
    ("Alok Pandey", "Science", "9876543215"),
    ("Shweta Tiwari", "English", "9876543216"),
    ("Rekha Saxena", "Hindi", "9876543217"),
    ("Vandana Rao", "Social Science", "9876543218"),
    ("Pooja Mishra", "Computer Science", "9876543219"),
    ("Neha Agnihotri", "Environmental Studies (EVS)", "9876543220"),
    ("Acharya Devendra Shastri", "Sanskrit", "9876543221"),
    ("Radhika Sharma", "Sanskrit", "9876543222"),
    ("Sandeep Rathore", "Physical Education", "9876543223"),
    ("Manpreet Kaur", "Art & Craft", "9876543224")
]

teachers = []
for i, (name, subj, phone) in enumerate(teacher_names, start=1):
    tid = f"T{i:03d}"
    email = name.lower().replace(" ", ".").replace("&", "and") + "@smartschool.edu.in"
    teachers.append((i, tid, name, email, phone, subj))

lines.append("INSERT INTO teacher (id, teacherid, pass, fullname, email, phone, subject) VALUES")
t_vals = [f"({t[0]}, {esc(t[1])}, SHA1('teacher@123'), {esc(t[2])}, {esc(t[3])}, {esc(t[4])}, {esc(t[5])})" for t in teachers]
lines.append(",\n".join(t_vals) + ";\n")

# 3. CLASSES (Classes 1 to 10, Sections A and B = 20 Classes)
lines.append("-- =========================")
lines.append("-- 3. CLASSES (Class 1 to 10, Sections A & B)")
lines.append("-- =========================")
classes = []
cid = 1
for grade in range(1, 11):
    for sec in ['A', 'B']:
        class_teacher_id = ((cid - 1) % len(teachers)) + 1
        classes.append((cid, f"Class {grade}", sec, class_teacher_id))
        cid += 1

lines.append("INSERT INTO classes (id, class_name, section, class_teacher) VALUES")
c_vals = [f"({c[0]}, {esc(c[1])}, {esc(c[2])}, {c[3]})" for c in classes]
lines.append(",\n".join(c_vals) + ";\n")

# 4. SUBJECTS (Comprehensive curriculum for Class 1 to 10)
lines.append("-- =========================")
lines.append("-- 4. SUBJECTS")
lines.append("-- =========================")
# Primary classes (1 to 5): English, Hindi, Mathematics, EVS, Computer, Art
# Middle/Secondary classes (6 to 10): English, Hindi, Mathematics, Science, Social Science, Computer, Sanskrit
subjects = []
sub_id = 1
for c in classes:
    class_id = c[0]
    grade_num = int(c[1].replace("Class ", ""))
    if grade_num <= 5:
        curriculum = [
            ("English", f"ENG-{grade_num:02d}", 3),
            ("Hindi", f"HIN-{grade_num:02d}", 6),
            ("Mathematics", f"MATH-{grade_num:02d}", 1),
            ("Environmental Studies (EVS)", f"EVS-{grade_num:02d}", 13),
            ("Computer Science", f"CS-{grade_num:02d}", 4),
            ("Art & Craft", f"ART-{grade_num:02d}", 24)
        ]
    else:
        curriculum = [
            ("English", f"ENG-{grade_num:02d}", 9),
            ("Hindi", f"HIN-{grade_num:02d}", 10),
            ("Mathematics", f"MATH-{grade_num:02d}", 7),
            ("Science", f"SCI-{grade_num:02d}", 2),
            ("Social Science", f"SST-{grade_num:02d}", 5),
            ("Computer Applications", f"CA-{grade_num:02d}", 12),
            ("Sanskrit", f"SAN-{grade_num:02d}", 21)
        ]
    for sname, scode, tid in curriculum:
        subjects.append((sub_id, sname, scode, class_id, tid))
        sub_id += 1

lines.append("INSERT INTO subjects (id, subject_name, subject_code, class_id, teacher_id) VALUES")
s_vals = [f"({s[0]}, {esc(s[1])}, {esc(s[2])}, {s[3]}, {s[4]})" for s in subjects]
lines.append(",\n".join(s_vals) + ";\n")

# 5. PARENTS & STUDENTS
# Target: 350 Students
# Rule: Each parent has 1 or 2 children
# 125 parents with 2 children = 250 students
# 100 parents with 1 child = 100 students
# Total: 225 Parents, 350 Students!
lines.append("-- =========================")
lines.append("-- 5. PARENTS (225 Parents, all password: parent@123)")
lines.append("-- =========================")

indian_first_names_male = [
    "Ramesh", "Suresh", "Dinesh", "Rajesh", "Sanjay", "Vijay", "Sunil", "Anil", "Manoj", "Rakesh",
    "Ajay", "Amit", "Alok", "Deepak", "Pradeep", "Sandeep", "Arvind", "Pankaj", "Vikas", "Nitin",
    "Gaurav", "Ashish", "Sachin", "Rohit", "Rahul", "Mayank", "Abhishek", "Varun", "Kunal", "Manish",
    "Vivek", "Harish", "Vinod", "Ashok", "Satish", "Mahesh", "Mukesh", "Naresh", "Girish", "Hemant",
    "Bharat", "Chetan", "Tarun", "Tushar", "Piyush", "Mohit", "Sumit", "Ankit", "Vishal", "Saurabh"
]

indian_first_names_female = [
    "Sunita", "Meena", "Kavita", "Pooja", "Geeta", "Anita", "Rekha", "Sangeeta", "Vandana", "Manju",
    "Usha", "Sarita", "Shashi", "Pushpa", "Nirmala", "Asha", "Radha", "Seema", "Ritu", "Priya",
    "Neha", "Swati", "Shweta", "Divya", "Ananya", "Diya", "Ishita", "Sneha", "Tanvi", "Khushi",
    "Riya", "Avani", "Saumya", "Anika", "Ira", "Pari", "Navya", "Myra", "Aditi", "Trisha"
]

student_boys = [
    "Aarav", "Vivaan", "Aditya", "Vihaan", "Arjun", "Reyansh", "Aayush", "Krishna", "Ishaan", "Shaurya",
    "Atharv", "Advait", "Pranav", "Dhruv", "Kabir", "Ritvik", "Ayush", "Dev", "Shivansh", "Vedant",
    "Samarth", "Rohan", "Ansh", "Yash", "Kush", "Harsh", "Lakshya", "Tejas", "Rudransh", "Darsh",
    "Tanmay", "Agastya", "Kian", "Madhav", "Manan", "Nirvaan", "Ojas", "Parth", "Rishaan", "Siddharth",
    "Yug", "Ayan", "Bhavesh", "Chirag", "Daksh", "Eklavya", "Hridyansh", "Jaiveer", "Kavya", "Naksh"
]

student_girls = [
    "Ananya", "Diya", "Ishita", "Sneha", "Tanvi", "Khushi", "Riya", "Avani", "Saumya", "Anika",
    "Ira", "Pari", "Navya", "Myra", "Aditi", "Trisha", "Yashvi", "Aadhya", "Prisha", "Kiara",
    "Siya", "Vanya", "Manya", "Aarohi", "Ahana", "Akshara", "Anvi", "Avishi", "Chahat", "Drishti",
    "Gauri", "Ishani", "Jiya", "Kavya", "Lavanya", "Mahika", "Nandini", "Pakhi", "Riddhi", "Saanvi",
    "Samaira", "Shanaya", "Tara", "Udita", "Vaidehi", "Vanshika", "Vrinda", "Zara", "Aashi", "Charvi"
]

surnames = [
    "Gupta", "Sharma", "Verma", "Patel", "Deshmukh", "Joshi", "Nair", "Iyer", "Agarwal", "Rao",
    "Patil", "Kulkarni", "Singh", "Chauhan", "Mishra", "Pandey", "Saxena", "Tiwari", "Reddy", "Bhat",
    "Chatterjee", "Sen", "Mukherjee", "Das", "Banerjee", "Yadav", "Mehta", "Shah", "Bhattacharya", "Kapoor",
    "Malhotra", "Khanna", "Gill", "Choudhury", "Pillai", "Menon", "Bhatt", "Mahajan", "Nambiar", "Dewan"
]

cities = [
    ("Pune", "Maharashtra", ["MG Road", "Kothrud", "Deccan Gymkhana", "Viman Nagar", "Baner"]),
    ("Jaipur", "Rajasthan", ["Civil Lines", "Malviya Nagar", "C-Scheme", "Vaishali Nagar"]),
    ("Lucknow", "Uttar Pradesh", ["Gomti Nagar", "Aliganj", "Indira Nagar", "Hazratganj"]),
    ("Delhi", "Delhi", ["Mayur Vihar", "Rohini", "Dwarka Sector 7", "Saket", "Pitampura"]),
    ("Nagpur", "Maharashtra", ["Shivaji Nagar", "Dharampeth", "Ramdaspeth", "Civil Lines"]),
    ("Ahmedabad", "Gujarat", ["Drive-in Road", "Satellite", "Bodakdev", "Navrangpura"]),
    ("Bengaluru", "Karnataka", ["Indiranagar", "Koramangala", "Jayanagar", "Whitefield"]),
    ("Chennai", "Tamil Nadu", ["Anna Nagar West", "T Nagar", "Adyar", "Mylapore"]),
    ("Indore", "Madhya Pradesh", ["Vijay Nagar", "Palasia", "Saket Nagar", "Annapurna Road"]),
    ("Kolkata", "West Bengal", ["Salt Lake Sector 2", "Ballygunge", "New Town", "Alipore"])
]

# Generate 225 parents
# First 125 have 2 children, next 100 have 1 child
parents = []
num_parents = 225

for pid in range(1, num_parents + 1):
    pid_str = f"P{pid:03d}"
    surn = surnames[(pid - 1) % len(surnames)]
    if pid % 4 == 0:
        first = indian_first_names_female[(pid * 7) % len(indian_first_names_female)]
        fullname = f"{first} {surn}"
    else:
        first = indian_first_names_male[(pid * 5) % len(indian_first_names_male)]
        middle = random.choice(["Kumar", "Chandra", "Prasad", "Singh", "Nath", ""])
        fullname = f"{first} {middle} {surn}".replace("  ", " ").strip()
    
    email = f"{first.lower()}.{surn.lower()}{pid}@gmail.com"
    phone = f"98{random.randint(10000000, 99999999)}"
    
    city_info = cities[(pid - 1) % len(cities)]
    c_name, c_state, c_areas = city_info
    area = c_areas[pid % len(c_areas)]
    address = f"Flat {random.randint(101, 905)}, {area}, {c_name}, {c_state}"
    
    parents.append((pid, pid_str, fullname, email, phone, address, surn))

lines.append("INSERT INTO parent (id, parentid, pass, fullname, email, phone) VALUES")
p_vals = [f"({p[0]}, {esc(p[1])}, SHA1('parent@123'), {esc(p[2])}, {esc(p[3])}, {esc(p[4])})" for p in parents]
lines.append(",\n".join(p_vals) + ";\n")

# Generate 350 students distributed across Classes 1 to 20
lines.append("-- =========================")
lines.append("-- 6. STUDENTS (350 Students distributed across Class 1 to 10)")
lines.append("-- =========================")

students = []
stu_id_counter = 1

# First 125 parents get 2 children
# Remaining 100 parents get 1 child
student_plan = []
for p in parents:
    pid = p[0]
    if pid <= 125:
        student_plan.append((pid, 2, p[6], p[4], p[5]))
    else:
        student_plan.append((pid, 1, p[6], p[4], p[5]))

# Grade distribution (Class 1 to 10): 350 / 20 classes = ~17-18 per class
class_bucket_index = 0

for pid, num_kids, surn, phone, addr in student_plan:
    for k in range(num_kids):
        sid_str = f"STU2026{stu_id_counter:03d}"
        
        # Gender
        is_boy = ((stu_id_counter + pid + k) % 2 == 0)
        gender = "Male" if is_boy else "Female"
        
        if is_boy:
            first = student_boys[(stu_id_counter * 3 + pid) % len(student_boys)]
        else:
            first = student_girls[(stu_id_counter * 5 + pid) % len(student_girls)]
        
        fullname = f"{first} {surn}"
        email = f"{first.lower()}.{surn.lower()}{stu_id_counter}@student.smartschool.in"
        
        # Class assignment: cycle through 1 to 20 classes
        # For 2 kids of the same parent, ensure different classes (e.g. kid 1 in grade X, kid 2 in grade Y)
        if k == 0:
            assigned_class = (class_bucket_index % 20) + 1
            class_bucket_index += 1
        else:
            # Different class for 2nd sibling (at least 4 classes away)
            assigned_class = ((class_bucket_index + 5) % 20) + 1
            class_bucket_index += 1
        
        # Calculate realistic DOB based on class grade
        # Classes: 1-2: 2020-2021; 3-4: 2018-2019; 5-6: 2016-2017; 7-8: 2014-2015; 9-10: 2011-2012
        grade_num = ((assigned_class - 1) // 2) + 1
        birth_year = 2026 - (grade_num + 5)
        birth_month = random.randint(1, 12)
        birth_day = random.randint(1, 28)
        dob = f"{birth_year}-{birth_month:02d}-{birth_day:02d}"
        
        students.append((stu_id_counter, sid_str, fullname, gender, dob, email, phone, addr, assigned_class, pid))
        stu_id_counter += 1

lines.append("INSERT INTO students (id, student_id, fullname, gender, dob, email, phone, address, class_id, parent_id, password) VALUES")
stu_vals = [f"({st[0]}, {esc(st[1])}, {esc(st[2])}, {esc(st[3])}, {esc(st[4])}, {esc(st[5])}, {esc(st[6])}, {esc(st[7])}, {st[8]}, {st[9]}, SHA1('student@123'))" for st in students]
lines.append(",\n".join(stu_vals) + ";\n")

# 7. ANNOUNCEMENTS (Unified for Admin & Teachers)
lines.append("-- =========================")
lines.append("-- 7. ANNOUNCEMENTS (ADMIN & TEACHERS)")
lines.append("-- =========================")
admin_announcements = [
    (1, "Academic Term 2 Orientation and Commencement", "Welcome back students and teachers! The second academic term officially commences from 1st September 2026 across Classes 1 to 10. Students must carry prescribed term textbooks and maintain complete school uniform.", 1, "admin", "2026-09-01 08:30:00"),
    (2, "CBSE Registration & Student Record Verification", "Registration verification for CBSE Examination databases for secondary grades (Classes 8, 9 and 10) is currently underway. Parents are requested to cross-verify student spellings, Aadhaar linkages, and DOB in the office by 25th September.", 1, "admin", "2026-09-12 10:15:00"),
    (3, "Annual Inter-School Cultural & Arts Fest - Kalakriti 2026", "Auditions for 'Kalakriti 2026' commence next Monday. Categories open for Junior (Classes 1-5) and Senior (Classes 6-10) in classical music, folk dance, debate, and clay modelling.", 1, "admin", "2026-10-10 11:00:00"),
    (4, "Diwali Break & Safety Advisory", "The school will observe Diwali break from 6th November to 12th November 2026. Complete all holiday assignments before reopening on 13th November. Wishing all families a prosperous and eco-friendly Diwali.", 1, "admin", "2026-10-25 09:45:00"),
    (5, "Comprehensive Annual Student Health & Eye Checkup Camp", "A team of paediatricians and optometrists will conduct physical, dental, and eye screenings for all students from Class 1 to 10 in the school auditorium from 20th November to 22nd November 2026.", 1, "admin", "2026-11-15 11:30:00"),
    (6, "Winter Timings & Uniform Guidelines Effective 2nd December", "Please note that winter reporting hours (8:30 AM to 2:45 PM) come into effect from Wednesday, 2nd December 2026. Prescribed navy-blue sweaters and blazers are mandatory.", 1, "admin", "2026-11-29 09:00:00"),
    (7, "Primary Wing Storytelling & Recitation Festival", "An exciting storytelling and rhyme recitation competition for Classes 1 to 4 will be held on Children''s Day, 14th November. Parents are warmly invited.", 2, "admin", "2026-11-05 10:00:00"),
    (8, "National Science Day & Robotics Project Display", "Selected projects from middle and high school students will be exhibited in the central courtyard during the upcoming STEM exhibition.", 3, "admin", "2026-11-20 14:00:00")
]

teacher_announcements = [
    (9, "Class 10-A: Quadratic Equations Assignment 3 Due", "Please complete Exercises 4.1 to 4.3 from your NCERT textbook in the homework register. Submission deadline is Monday morning.", 1, "teacher", "2026-09-04 10:00:00"),
    (10, "Class 10-A: Science Practical File Submission", "Kindly complete the laboratory record for Ray Optics (reflection and refraction through prism) with neat ray diagrams by Friday.", 2, "teacher", "2026-09-08 11:30:00"),
    (11, "Class 10-A: Python Programming Lab Worksheets", "Complete the practice worksheet on while loops and conditional structures. Practical exam will be conducted next Wednesday.", 4, "teacher", "2026-09-10 14:00:00"),
    (12, "Class 9-A: Formal Letter & Analytical Paragraph Writing", "Draft an analytical paragraph based on the graph given on Page 45 of your English workbook. Practice letters to the editor.", 3, "teacher", "2026-09-14 09:30:00"),
    (13, "Class 8-A: Linear Equations Chapter Test", "Chapter test on Linear Equations in One Variable will be held this Thursday. Revise word problems thoroughly.", 7, "teacher", "2026-09-22 13:15:00"),
    (14, "Class 5-A: Hindi Vyakaran Muhavare Worksheet", "Complete the worksheet on 20 common idioms with their sentence usages in your Hindi grammar notebook.", 6, "teacher", "2026-10-08 12:00:00"),
    (15, "Class 10-B: Map Work Practice in Social Science", "Locate major iron and steel plants, thermal power stations, and major ports on the political map of India as part of internal assessment.", 5, "teacher", "2026-10-15 10:30:00"),
    (16, "Class 7-B: English Poetry Recitation Competition", "Recitation round for poems by Rabindranath Tagore and Sarojini Naidu scheduled for Friday morning.", 9, "teacher", "2026-10-28 11:00:00"),
    (17, "Class 3-A: EVS Plant Life Chart Paper Project", "Paste leaves of different trees (Neem, Peepal, Mango, Rose) on an A3 chart paper with their scientific uses.", 13, "teacher", "2026-11-03 10:00:00"),
    (18, "Class 6-A: Fractions & Decimals Group Activity", "Bring graph sheets and colored markers for visual representation of fractions in tomorrow''s math lab activity.", 14, "teacher", "2026-11-17 09:15:00"),
    (19, "Class 8-B: Sanskrit Shloka Chanting Competition", "Prepare recitation of 5 shlokas from Bhagavad Gita with accurate pronunciation and meaning.", 21, "teacher", "2026-11-20 11:00:00"),
    (20, "Class 10-A: Pre-Board Maths Formula Flashcards", "All students must bring their handmade formula flashcards for Circles, Surface Areas and Coordinate Geometry on Wednesday, 2nd December.", 1, "teacher", "2026-12-01 11:30:00")
]

all_announcements = admin_announcements + teacher_announcements
lines.append("INSERT INTO announcements (id, title, description, created_by, created_by_role, created_at) VALUES")
ann_vals = [f"({a[0]}, {esc(a[1])}, {esc(a[2])}, {a[3]}, {esc(a[4])}, {esc(a[5])})" for a in all_announcements]
lines.append(",\n".join(ann_vals) + ";\n")

# 8. NOTICES
lines.append("-- =========================")
lines.append("-- 8. NOTICES")
lines.append("-- =========================")
notices = [
    (1, "Teachers' Day Celebrations & Student Council Assembly", "A special felicitation assembly will be held in the auditorium on Friday, 5th September 2026 to celebrate Teachers' Day. Senior students from Class 10 will manage morning classes.", "Event", "2026-09-02", "2026-09-02 09:00:00"),
    (2, "Mid-Term Examination Date Sheet - Classes 1 to 10", "Mid-term examinations will commence from 28th September 2026. The comprehensive exam schedule, syllabus breakdown, and seating arrangements have been shared with class teachers.", "Exam", "2026-09-16", "2026-09-16 10:00:00"),
    (3, "Holiday Notice - Mahatma Gandhi Jayanti", "The school shall remain closed on Friday, 2nd October 2026 in observance of Gandhi Jayanti. Regular class schedule resumes on Saturday, 3rd October.", "Holiday", "2026-10-01", "2026-10-01 08:30:00"),
    (4, "Parent-Teacher Meeting (PTM) for Term 1 Evaluation", "Parent-Teacher Meeting is scheduled for Saturday, 17th October 2026 from 8:30 AM to 1:00 PM for all grades (Class 1 to 10). Parents can review mid-term answer sheets.", "Academic", "2026-10-14", "2026-10-14 11:00:00"),
    (5, "Dussehra and Vijayadashami Break Notice", "The school will remain closed on 22nd and 23rd October 2026 on the festive occasion of Dussehra & Vijayadashami.", "Holiday", "2026-10-20", "2026-10-20 09:15:00"),
    (6, "Diwali Vacation Schedule & Homework Submission Notice", "School closes for Diwali festivities from 6th November to 12th November 2026. All holiday homework must be submitted upon reopening on 13th November.", "Holiday", "2026-11-04", "2026-11-04 10:00:00"),
    (7, "Annual Science Exhibition & Robotics Fair", "Students of Classes 6 to 10 are invited to display working models on Green Energy, Smart Cities, and Artificial Intelligence on Friday, 27th November 2026.", "Event", "2026-11-19", "2026-11-19 10:30:00"),
    (8, "Annual Sports Day Athletics Trials & Team Selection", "Selection trials for Track Events (100m, 200m, relay) and Field Events (Shot Put, Long Jump) for Classes 4 to 10 will take place from 28th to 30th November 2026.", "Event", "2026-11-25", "2026-11-25 12:00:00"),
    (9, "Winter Revision Timetable & Pre-Board Preparation", "Special revision modules and weekly model test papers for Class 10 Board aspirants commence from Wednesday, 2nd December 2026.", "Academic", "2026-12-01", "2026-12-01 08:45:00")
]
lines.append("INSERT INTO notices (id, title, description, notice_type, notice_date, created_at) VALUES")
not_vals = [f"({n[0]}, {esc(n[1])}, {esc(n[2])}, {esc(n[3])}, {esc(n[4])}, {esc(n[5])})" for n in notices]
lines.append(",\n".join(not_vals) + ";\n")

# 10. ATTENDANCE (Sep 1, 2026 to Dec 2, 2026 for 350 Students)
lines.append("-- =========================")
lines.append("-- 10. ATTENDANCE (SEP 1 TO DEC 2, 2026)")
lines.append("-- =========================")

start_date = datetime.date(2026, 9, 1)
end_date = datetime.date(2026, 12, 2)

holidays = {
    datetime.date(2026, 10, 2): "Mahatma Gandhi Jayanti",
    datetime.date(2026, 10, 22): "Dussehra",
    datetime.date(2026, 10, 23): "Vijayadashami",
    datetime.date(2026, 11, 6): "Diwali Break",
    datetime.date(2026, 11, 7): "Diwali Break",
    datetime.date(2026, 11, 8): "Diwali Break",
    datetime.date(2026, 11, 9): "Diwali Break",
    datetime.date(2026, 11, 10): "Diwali Break",
    datetime.date(2026, 11, 11): "Diwali Break",
    datetime.date(2026, 11, 12): "Diwali Break"
}

absent_reasons = [
    "Viral fever and doctor consultation",
    "Severe cold, cough and throat infection",
    "Attending elder sister's wedding in Lucknow",
    "Out of station for family emergency",
    "Scheduled dental extraction appointment",
    "Stomach flu and dehydration",
    "Severe headache and fever",
    "Eye infection (conjunctivitis)",
    "Sprained ankle during sports practice",
    "Under weather - medical prescription provided"
]

late_reasons = [
    "School bus flat tyre on Ring Road",
    "Heavy monsoon traffic congestion",
    "Morning dental checkup",
    "Waterlogging near residential colony",
    "Missed scheduled society carpool",
    "Heavy rain delay in morning"
]

# Map each student to their class teacher
# classes list has (cid, cname, sec, class_teacher_id)
class_teacher_map = {c[0]: c[3] for c in classes}

attendance_records = []
att_id = 1
curr = start_date

# Track specific candidates for correction requests
correction_candidates = {}

while curr <= end_date:
    if curr.weekday() != 6 and curr not in holidays:
        date_str = curr.strftime("%Y-%m-%d")
        for stu in students:
            stu_id = stu[0]
            cls_id = stu[8]
            t_id = class_teacher_map.get(cls_id, 1)

            # High attendance baseline (~92% present)
            r = random.random()
            if r < 0.92:
                status = 'Present'
                remark = 'Regular attendance'
            elif r < 0.97:
                status = 'Absent'
                remark = random.choice(absent_reasons)
            else:
                status = 'Late'
                remark = random.choice(late_reasons)

            # Specific candidates for correction records
            if curr == datetime.date(2026, 9, 18) and stu_id == 1:
                status = 'Absent'
                remark = 'Absent in morning roll call'
                correction_candidates['stu1_sep18'] = att_id
            elif curr == datetime.date(2026, 10, 14) and stu_id == 3:
                status = 'Absent'
                remark = 'Absent in 1st period'
                correction_candidates['stu3_oct14'] = att_id
            elif curr == datetime.date(2026, 11, 3) and stu_id == 4:
                status = 'Absent'
                remark = 'Late arrival recorded as absent'
                correction_candidates['stu4_nov3'] = att_id
            elif curr == datetime.date(2026, 11, 20) and stu_id == 5:
                status = 'Absent'
                remark = 'Uninformed leave'
                correction_candidates['stu5_nov20'] = att_id
            elif curr == datetime.date(2026, 11, 28) and stu_id == 1:
                status = 'Absent'
                remark = 'Student absent without application'
                correction_candidates['stu1_nov28'] = att_id
            elif curr == datetime.date(2026, 12, 1) and stu_id == 7:
                status = 'Late'
                remark = 'Reported at 8:50 AM'
                correction_candidates['stu7_dec1'] = att_id

            attendance_records.append((att_id, stu_id, date_str, status, remark, t_id))
            att_id += 1
    curr += datetime.timedelta(days=1)

lines.append(f"-- Total attendance entries generated: {len(attendance_records)}")
batch_size = 500
for i in range(0, len(attendance_records), batch_size):
    batch = attendance_records[i:i+batch_size]
    lines.append("INSERT INTO attendance (id, student_id, attendance_date, status, remark, marked_by) VALUES")
    vals = [f"({b[0]}, {b[1]}, {esc(b[2])}, {esc(b[3])}, {esc(b[4])}, {b[5]})" for b in batch]
    lines.append(",\n".join(vals) + ";\n")

# 11. ATTENDANCE CORRECTIONS
lines.append("-- =========================")
lines.append("-- 11. ATTENDANCE CORRECTIONS")
lines.append("-- =========================")
corrections = [
    (1, correction_candidates.get('stu1_sep18', 1), 'Present', 'Student was present in school participating in Inter-School Science Debate on behalf of the institution.', 'Approved', 1, '2026-09-18 14:30:00'),
    (2, correction_candidates.get('stu3_oct14', 2), 'Present', 'Student was in the Science laboratory performing practical experiment during morning roll call. Verified by teacher.', 'Approved', 2, '2026-10-14 13:00:00'),
    (3, correction_candidates.get('stu4_nov3', 3), 'Late', 'Student arrived at 8:25 AM due to a snag on the metro corridor. Parent submitted metro slip. Updated to Late.', 'Approved', 3, '2026-11-03 15:00:00'),
    (4, correction_candidates.get('stu5_nov20', 4), 'Present', 'Parent requested conversion of absent to present without submitting any medical certificate or prior notice.', 'Rejected', 4, '2026-11-21 11:00:00'),
    (5, correction_candidates.get('stu1_nov28', 5), 'Present', 'Student was consulting the head librarian for reference books for project during period 1. Awaiting teacher verification.', 'Pending', None, '2026-11-28 12:15:00'),
    (6, correction_candidates.get('stu7_dec1', 6), 'Present', 'Student reached exactly at 8:30 AM winter timing changeover. Gate register shows entry at 8:30:15 AM.', 'Pending', None, '2026-12-01 16:00:00')
]
lines.append("INSERT INTO attendance_correction (id, attendance_id, requested_status, reason, status, approved_by, created_at) VALUES")
corr_vals = []
for c in corrections:
    app_by = str(c[5]) if c[5] is not None else "NULL"
    corr_vals.append(f"({c[0]}, {c[1]}, {esc(c[2])}, {esc(c[3])}, {esc(c[4])}, {app_by}, {esc(c[6])})")
lines.append(",\n".join(corr_vals) + ";\n")

sql_content = "\n".join(lines)

with open(output_path, "w", encoding="utf-8") as f:
    f.write(sql_content)

print(f"Generated {output_path} successfully!")
print(f"Total students: {len(students)}")
print(f"Total parents: {len(parents)}")
print(f"Total classes: {len(classes)} (Classes 1 to 10)")
print(f"Total teachers: {len(teachers)}")
print(f"Total subjects: {len(subjects)}")
print(f"Total attendance records: {len(attendance_records)}")
