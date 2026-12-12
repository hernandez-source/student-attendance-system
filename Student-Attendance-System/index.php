<?php
// 1. Connect to database and start session
require_once 'config/db.php';

// 2. Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);

// 3. Load students and attendance from MySQL if logged in
$students_list = [];
$attendance_map = [];

if ($isLoggedIn) {
    $stuQuery = $conn->query("SELECT student_id, first_name, last_name, course, year_level FROM students ORDER BY last_name ASC");
    while ($row = $stuQuery->fetch_assoc()) {
        $students_list[] = [
            'id' => (string)$row['student_id'],
            'first_name' => $row['first_name'],
            'last_name' => $row['last_name'],
            'name' => $row['first_name'] . ' ' . $row['last_name'],
            'course' => $row['course'],
            'year_level' => (string)$row['year_level'],
            'course_display' => $row['course'] . ' ' . $row['year_level']
        ];
    }

    $attQuery = $conn->query("SELECT student_id, date, status FROM attendance");
    while ($row = $attQuery->fetch_assoc()) {
        $d = $row['date'];
        $sid = (string)$row['student_id'];
        $attendance_map[$d][$sid] = strtolower($row['status']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Attendance System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Success or Error Feedback Banner -->
    <?php if (isset($_SESSION['msg'])): ?>
        <div style="background:#d4edda; color:#155724; padding:12px; text-align:center; font-weight:bold;">
            <?php echo htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="background:#f8d7da; color:#721c24; padding:12px; text-align:center; font-weight:bold;">
            <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <!-- Login page -->
    <div id="loginPage" class="<?php echo $isLoggedIn ? 'hidden' : ''; ?>">
        <div class="box loginBox">
            <h1>Student Attendance</h1>
            <p>Sign in to manage your class.</p>

            <form id="loginForm" method="POST" action="actions/login.php">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <p class="error" id="loginError">
                    <?php
                    if (isset($_SESSION['login_error'])) {
                        echo htmlspecialchars($_SESSION['login_error']);
                        unset($_SESSION['login_error']);
                    }
                    ?>
                </p>
                <button type="submit" class="primaryBtn">Log in</button>
            </form>

            <p class="note">For instructor use only.</p>
        </div>
    </div>

    <!-- Main system -->
    <div id="mainPage" class="<?php echo $isLoggedIn ? '' : 'hidden'; ?>">

        <nav class="topnav">
            <div class="navLeft">
                <b>Attendance System</b>
                <div class="navLinks">
                    <button id="dashBtn" class="active" onclick="showPage('dashboardPage', this)">Dashboard</button>
                    <button onclick="showPage('studentsPage', this)">Student Management</button>
                    <button onclick="showPage('attendancePage', this)">Attendance Monitoring</button>
                </div>
            </div>
            <div>
                <span style="margin-right:10px;">Hi, <b><?php echo htmlspecialchars($_SESSION['user_name'] ?? ''); ?></b></span>
                <a href="actions/logout.php"><button type="button">Log out</button></a>
            </div>
        </nav>

        <main>

            <!-- Dashboard -->
            <section id="dashboardPage">
                <h2>Dashboard</h2>
                <p id="dashboardDate"></p>

                <table class="dashTable">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Total Students</td>
                            <td id="totalStudents">0</td>
                        </tr>
                        <tr>
                            <td>Present</td>
                            <td id="totalPresent">0</td>
                        </tr>
                        <tr>
                            <td>Late</td>
                            <td id="totalLate">0</td>
                        </tr>
                        <tr>
                            <td>Absent</td>
                            <td id="totalAbsent">0</td>
                        </tr>
                    </tbody>
                </table>

                             <!-- Saved Attendance History List -->
                <div style="margin-top: 25px;">
                    <h3>Saved Attendance History</h3>

                    <form method="POST" action="actions/clear_history.php" style="margin-bottom: 12px;">
                        <button type="submit">Clear History</button>
                    </form>

                    <div id="attendanceHistoryList"></div>
                </div>


            </section>

            <!-- Student management (seat plan) -->
            <section id="studentsPage" class="hidden">
                <div class="pageHeader">
                    <h2>Student Management</h2>
                    <button type="button" class="primaryBtn" onclick="openStudentForm(-1)">Add Student</button>
                </div>

                <div class="seatLegend">
                    <span><i class="dot dotPresent"></i> Present</span>
                    <span><i class="dot dotLate"></i> Late</span>
                    <span><i class="dot dotAbsent"></i> Absent</span>
                    <span><i class="dot dotUnmarked"></i> Not marked</span>
                    <span><i class="dot dotEmpty"></i> Empty</span>
                </div>

                <div class="seatMapBox">
                    <div class="seatMapScroll">
                        <div class="frontBanner">Whiteboard</div>
                        <div id="seatGrid"></div>
                    </div>
                </div>
            </section>

                        <!-- Attendance monitoring -->
            <section id="attendancePage" class="hidden">
                <div class="pageHeader">
                    <h2>Attendance Monitoring</h2>
                </div>

                <form method="POST" action="actions/save_attendance.php" class="box">
                    <div class="dateArea">
                        <div>
                            <label for="attendanceDate">Date</label>
                            <input type="date" id="attendanceDate" name="date" onchange="loadAttendance()" required>
                        </div>
                        <button type="button" onclick="useToday()">Use Today</button>
                    </div>

                    <p id="attendanceNote"></p>

                    <div class="tableBox">
                        <table>
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Student</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody id="attendanceTable"></tbody>
                        </table>
                    </div>

                    <div class="saveArea">
                        <button type="submit" class="primaryBtn">Save Attendance</button>
                    </div>
                </form>
            </section>

        </main>
    </div>

    <!-- Modal pag pinindot yung upuan -->
    <div id="seatModalBg" class="modalBg hidden">
        <div class="box modalBox">
            <h2 id="seatModalName">Student Info</h2>
            <p><b>Seat:</b> <span id="seatModalCode"></span></p>
            <p><b>Student ID:</b> <span id="seatModalId"></span></p>
            <p><b>Course:</b> <span id="seatModalCourse"></span></p>
            <p><b>Status today:</b> <span id="seatModalStatus"></span></p>

            <form method="POST" action="actions/save_attendance.php" class="seatActionArea">
                <input type="hidden" name="date" id="seatQuickDate">
                <input type="hidden" name="attendance[0]" id="seatQuickInput">
                <button type="submit" id="btnPresent" class="statusButton" onclick="prepQuickSeat('present')">Present</button>
                <button type="submit" id="btnLate" class="statusButton" onclick="prepQuickSeat('late')">Late</button>
                <button type="submit" id="btnAbsent" class="statusButton" onclick="prepQuickSeat('absent')">Absent</button>
            </form>

            <div class="modalFooterRow">
                <div style="display:flex; gap:6px;">
                    <button type="button" class="smallButton" onclick="editSelectedStudent()">Edit</button>
                    <form method="POST" action="actions/student_crud.php" onsubmit="return confirm('Delete this student?');">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="student_id" id="deleteStudentId">
                        <button type="submit" class="smallButton">Delete</button>
                    </form>
                </div>
                <button type="button" onclick="closeSeatModal()">Close</button>
            </div>
        </div>
    </div>

    <!-- Modal para sa Add / Edit Student -->
    <div id="formModalBg" class="modalBg hidden">
        <div class="box modalBox">
            <h2 id="formTitle">Add Student</h2>

            <form id="studentForm" method="POST" action="actions/student_crud.php">
                <input type="hidden" name="action" id="crudAction" value="add">
                <input type="hidden" name="student_id" id="editStudentId" value="">

                <label for="firstName">First Name</label>
                <input type="text" id="firstName" name="first_name" required>

                <label for="lastName">Last Name</label>
                <input type="text" id="lastName" name="last_name" required>

                <label for="studentCourse">Course (e.g. BSIT)</label>
                <input type="text" id="studentCourse" name="course" required>

                <label for="yearLevel">Year Level (e.g. 2)</label>
                <input type="number" id="yearLevel" name="year_level" min="1" max="5" required>

                <div class="modalButtons">
                    <button type="button" onclick="closeFormModal()">Cancel</button>
                    <button type="submit" class="primaryBtn">Save Student</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Pass MySQL data to JavaScript -->
    <script>
        var students = <?php echo json_encode($students_list); ?>;
        var attendanceRecords = <?php echo json_encode($attendance_map); ?>;
    </script>
    <script src="js/script.js"></script>
</body>
</html>
