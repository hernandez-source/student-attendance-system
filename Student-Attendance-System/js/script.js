var attendanceDraft = {};
var editingIndex = -1;
var selectedSeatIndex = -1;
var rowLetters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";

// Sort students A-Z by last name so seating stays alphabetical
function sortStudents() {
    students.sort(function(a, b) {
        var nameA = a.last_name.toLowerCase();
        var nameB = b.last_name.toLowerCase();

        if (nameA < nameB) return -1;
        if (nameA > nameB) return 1;
        return 0;
    });
}

// Convert array index (0, 1, 2...) into seat code (A1, A2... B1)
function getSeatCode(index) {
    var row = Math.floor(index / 14);
    var col = (index % 14) + 1;
    return rowLetters[row] + col;
}

// Get today's date in YYYY-MM-DD format to match MySQL DATE column
function getToday() {
    var today = new Date();
    var year = today.getFullYear();
    var month = today.getMonth() + 1;
    var day = today.getDate();

    if (month < 10) month = "0" + month;
    if (day < 10) day = "0" + day;

    return year + "-" + month + "-" + day;
}

// Switch between Dashboard, Student Management, and Attendance Monitoring tabs
function showPage(pageId, clickedButton) {
    var sections = document.querySelectorAll("main section");
    for (var i = 0; i < sections.length; i++) {
        sections[i].classList.add("hidden");
    }
    document.getElementById(pageId).classList.remove("hidden");

    var navButtons = document.querySelectorAll(".navLinks button");
    for (var j = 0; j < navButtons.length; j++) {
        navButtons[j].classList.remove("active");
    }
    if (clickedButton) {
        clickedButton.classList.add("active");
    }

    if (pageId === "dashboardPage") {
        updateDashboard();
    } else if (pageId === "studentsPage") {
        displaySeatPlan();
    } else if (pageId === "attendancePage") {
        if (document.getElementById("attendanceDate").value === "") {
            document.getElementById("attendanceDate").value = getToday();
        }
        loadAttendance();
    }
}

// Dashboard totals: counts today's Present, Late, and Absent students
function updateDashboard() {
    var today = getToday();
    var records = attendanceRecords[today] || {};
    var present = 0;
    var late = 0;
    var absent = 0;

    for (var i = 0; i < students.length; i++) {
        var status = records[students[i].id];
        if (status === "present") present++;
        else if (status === "late") late++;
        else if (status === "absent") absent++;
    }

    document.getElementById("totalStudents").textContent = students.length;
    document.getElementById("totalPresent").textContent = present;
    document.getElementById("totalLate").textContent = late;
    document.getElementById("totalAbsent").textContent = absent;
    document.getElementById("dashboardDate").textContent = "Today: " + today;

    // Load all saved attendance history cards below the table
    renderAttendanceHistory();
}

// Draw 4 - 6 - 4 Cinema Seat Plan
function displaySeatPlan() {
    sortStudents();

    var today = getToday();
    var records = attendanceRecords[today] || {};
    var grid = document.getElementById("seatGrid");
    grid.innerHTML = "";

    var totalRows = Math.ceil(students.length / 14);
    if (totalRows < 5) {
        totalRows = 5;
    }

    var groups =[4,6,4];

    for (var r = 0; r < totalRows; r++) {
        var rowDiv = document.createElement("div");
        rowDiv.className = "seatRow";

        var label = document.createElement("div");
        label.className = "rowLabel";
        label.textContent = rowLetters[r];
        rowDiv.appendChild(label);

        var seatOffset = 0;

        for (var g = 0; g < groups.length; g++) {
            var groupDiv = document.createElement("div");
            groupDiv.className = "seatGroup";

            for (var s = 0; s < groups[g]; s++) {
                var index = (r * 14) + seatOffset;
                seatOffset++;

                if (index < students.length) {
                    var student = students[index];
                    var status = records[student.id] || "";

                    var wrap = document.createElement("div");
                    wrap.className = "seatWrap";

                    var btn = document.createElement("button");
                    btn.type = "button";
                    btn.className = "seat seatUnmarked";
                    if (status === "present") btn.className = "seat seatPresent";
                    else if (status === "late") btn.className = "seat seatLate";
                    else if (status === "absent") btn.className = "seat seatAbsent";

                    btn.setAttribute("onclick", "openSeatModal(" + index + ")");

                    var hoverBox = document.createElement("div");
                    hoverBox.className = "seatHover";

                    var line1 = document.createElement("b");
                    line1.textContent = student.name;
                    var line2 = document.createElement("div");
                    line2.textContent = getSeatCode(index) + " | ID: " + student.id;
                    var line3 = document.createElement("div");
                    line3.textContent = student.course_display + " - " + (status || "Not marked");

                    hoverBox.appendChild(line1);
                    hoverBox.appendChild(line2);
                    hoverBox.appendChild(line3);

                    wrap.appendChild(btn);
                    wrap.appendChild(hoverBox);
                    groupDiv.appendChild(wrap);
                } else {
                    var emptyBtn = document.createElement("button");
                    emptyBtn.type = "button";
                    emptyBtn.className = "seat seatEmpty";
                    emptyBtn.disabled = true;
                    groupDiv.appendChild(emptyBtn);
                }
            }

            rowDiv.appendChild(groupDiv);
        }

        grid.appendChild(rowDiv);
    }
}

// Seat modal (opens when clicking a student's chair)
function openSeatModal(index) {
    selectedSeatIndex = index;

    var student = students[index];
    var today = getToday();
    var records = attendanceRecords[today] || {};
    var status = records[student.id] || "";

    document.getElementById("seatModalName").textContent = student.name;
    document.getElementById("seatModalCode").textContent = getSeatCode(index);
    document.getElementById("seatModalId").textContent = student.id;
    document.getElementById("seatModalCourse").textContent = student.course_display;
    document.getElementById("seatModalStatus").textContent = status || "Not marked";

    document.getElementById("deleteStudentId").value = student.id;

    document.getElementById("btnPresent").className = status === "present" ? "statusButton selectedPresent" : "statusButton";
    document.getElementById("btnLate").className = status === "late" ? "statusButton selectedLate" : "statusButton";
    document.getElementById("btnAbsent").className = status === "absent" ? "statusButton selectedAbsent" : "statusButton";

    document.getElementById("seatModalBg").classList.remove("hidden");
}

function closeSeatModal() {
    document.getElementById("seatModalBg").classList.add("hidden");
}

// Prepares hidden inputs right before submitting quick single-seat attendance
function prepQuickSeat(status) {
    var student = students[selectedSeatIndex];
    document.getElementById("seatQuickDate").value = getToday();
    var input = document.getElementById("seatQuickInput");
    input.name = "attendance[" + student.id + "]";
    input.value = status;
}

function editSelectedStudent() {
    closeSeatModal();
    openStudentForm(selectedSeatIndex);
}

// Add / Edit Student modal
function openStudentForm(index) {
    editingIndex = index;

    if (index === -1) {
        document.getElementById("formTitle").textContent = "Add Student";
        document.getElementById("crudAction").value = "add";
        document.getElementById("editStudentId").value = "";
        document.getElementById("firstName").value = "";
        document.getElementById("lastName").value = "";
        document.getElementById("studentCourse").value = "";
        document.getElementById("yearLevel").value = "";
    } else {
        document.getElementById("formTitle").textContent = "Edit Student";
        document.getElementById("crudAction").value = "edit";
        document.getElementById("editStudentId").value = students[index].id;
        document.getElementById("firstName").value = students[index].first_name;
        document.getElementById("lastName").value = students[index].last_name;
        document.getElementById("studentCourse").value = students[index].course;
        document.getElementById("yearLevel").value = students[index].year_level;
    }

    document.getElementById("formModalBg").classList.remove("hidden");
}

function closeFormModal() {
    document.getElementById("formModalBg").classList.add("hidden");
}

// Attendance Monitoring page
function loadAttendance() {
    sortStudents();

    var date = document.getElementById("attendanceDate").value;
    var saved = attendanceRecords[date];
    var note = document.getElementById("attendanceNote");

    attendanceDraft = {};

    if (saved) {
        note.textContent = "Saved attendance for " + date;
        for (var i = 0; i < students.length; i++) {
            attendanceDraft[students[i].id] = saved[students[i].id] || "present";
        }
    } else {
        note.textContent = date ? "Not saved yet for " + date : "Please choose a date.";
        for (var j = 0; j < students.length; j++) {
            attendanceDraft[students[j].id] = "present";
        }
    }

    displayAttendance();
}

function displayAttendance() {
    var table = document.getElementById("attendanceTable");
    table.innerHTML = "";

    if (students.length === 0) {
        table.innerHTML = "<tr><td colspan='3'>No students added yet.</td></tr>";
        return;
    }

    for (var i = 0; i < students.length; i++) {
        var student = students[i];
        var status = attendanceDraft[student.id];

        var row = document.createElement("tr");

        var tdNum = document.createElement("td");
        tdNum.textContent = i + 1;

        var tdInfo = document.createElement("td");
        var nameDiv = document.createElement("div");
        nameDiv.textContent = student.name;
        var subDiv = document.createElement("small");
        subDiv.textContent = "ID: " + student.id + " - Seat " + getSeatCode(i);
        tdInfo.appendChild(nameDiv);
        tdInfo.appendChild(subDiv);

        var tdBtns = document.createElement("td");

        var hiddenInput = document.createElement("input");
        hiddenInput.type = "hidden";
        hiddenInput.name = "attendance[" + student.id + "]";
        hiddenInput.value = status;
        tdBtns.appendChild(hiddenInput);

        var statuses = ["present", "late", "absent"];
        var labels = ["Present", "Late", "Absent"];

        for (var k = 0; k < statuses.length; k++) {
            var btn = document.createElement("button");
            btn.type = "button";
            btn.textContent = labels[k];
            btn.className = "statusButton";

            if (status === statuses[k]) {
                if (status === "present") btn.className += " selectedPresent";
                if (status === "late") btn.className += " selectedLate";
                if (status === "absent") btn.className += " selectedAbsent";
            }

            btn.setAttribute("onclick", "changeStatus(" + i + ", '" + statuses[k] + "')");
            tdBtns.appendChild(btn);
        }

        row.appendChild(tdNum);
        row.appendChild(tdInfo);
        row.appendChild(tdBtns);
        table.appendChild(row);
    }
}

function changeStatus(index, newStatus) {
    attendanceDraft[students[index].id] = newStatus;
    displayAttendance();
}

function useToday() {
    document.getElementById("attendanceDate").value = getToday();
    loadAttendance();
}

// Display every saved date from MySQL with student names arranged in 3 columns
function renderAttendanceHistory() {
    var container = document.getElementById("attendanceHistoryList");
    var html = "";
    var hasRecords = false;

    for (var date in attendanceRecords) {
        hasRecords = true;
        var records = attendanceRecords[date];

        var presentNames = [];
        var lateNames = [];
        var absentNames = [];

        // Group each student's name into Present, Late, or Absent
        for (var i = 0; i < students.length; i++) {
            var student = students[i];
            var status = records[student.id];

            if (status === "present") {
                presentNames.push("<div>" + student.name + "</div>");
            } else if (status === "late") {
                lateNames.push("<div>" + student.name + "</div>");
            } else if (status === "absent") {
                absentNames.push("<div>" + student.name + "</div>");
            }
        }

        // Build the date card with 3-column grids for the names
        html += "<div class='box' style='margin-bottom: 15px;'>";
        html += "<h4>Date: " + date + "</h4>";

        html += "<p><b>Present (" + presentNames.length + "):</b></p>";
        html += "<div style='display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 5px; margin-bottom: 12px;'>";
        html += presentNames.length > 0 ? presentNames.join("") : "<div>None</div>";
        html += "</div>";

        html += "<p><b>Late (" + lateNames.length + "):</b></p>";
        html += "<div style='display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 5px; margin-bottom: 12px;'>";
        html += lateNames.length > 0 ? lateNames.join("") : "<div>None</div>";
        html += "</div>";

        html += "<p><b>Absent (" + absentNames.length + "):</b></p>";
        html += "<div style='display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 5px;'>";
        html += absentNames.length > 0 ? absentNames.join("") : "<div>None</div>";
        html += "</div>";

        html += "</div>";
    }

    if (hasRecords === false) {
        container.innerHTML = "<div class='box'><p>No attendance records saved yet.</p></div>";
    } else {
        container.innerHTML = html;
    }
}





updateDashboard();
