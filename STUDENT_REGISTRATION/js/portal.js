document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('portal-app');
    const logoutLink = document.getElementById('logout-link');
    const sidebarItems = document.querySelectorAll('.sidebar-nav-item');
    let currentStudent = null;

    // ----------------- Fetch Student Info -----------------
    async function getStudent() {
        try {
            const res = await fetch('api/get_student.php', { credentials: 'include' });
            const data = await res.json();
            if (data.success) currentStudent = data.student;
            return data;
        } catch (err) {
            app.innerHTML = "<p>Error fetching student info</p>";
            console.error(err);
        }
    }

    // ----------------- Fetch Courses -----------------
    async function getCourses() {
        try {
            const res = await fetch('api/get_courses.php');
            return await res.json();
        } catch (err) {
            console.error(err);
            return { success: false, data: [] };
        }
    }

    // ----------------- Fetch Registered Courses -----------------
    async function getRegisteredCourses() {
        try {
            const res = await fetch('api/get_registered_courses.php', { credentials: 'include' });
            return await res.json();
        } catch (err) {
            console.error(err);
            return { success: false, data: [] };
        }
    }

    // ----------------- Fetch Financial Info -----------------
    async function getFinancial() {
        try {
            const res = await fetch('api/get_financial.php', { credentials: 'include' });
            return await res.json();
        } catch (err) {
            console.error(err);
            return { success: false, data: [] };
        }
    }

    // ----------------- Register Course -----------------
    async function registerCourse(courseId) {
        try {
            const res = await fetch('api/register_course.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `courseId=${courseId}`
            });
            return await res.json();
        } catch (err) {
            console.error(err);
            return { success: false, message: 'Error registering course' };
        }
    }

    // ----------------- Render Functions -----------------
    function renderDashboard() {
        if (!currentStudent) return;
        app.innerHTML = `
            <div class="dashboard-header">
                <h2>Welcome, ${currentStudent.fullName}!</h2>
                <p><strong>Student ID:</strong> ${currentStudent.studentId}</p>
                <p><strong>Department:</strong> ${currentStudent.department}</p>
                <p><strong>Year:</strong> ${currentStudent.year}</p>
                <p><strong>Semester:</strong> ${currentStudent.semester}</p>
            </div>
        `;
    }

    function renderProfile() {
        if (!currentStudent) return;
        app.innerHTML = `
            <div class="card">
                <h2>Profile Details</h2>
                <p><strong>Full Name:</strong> ${currentStudent.fullName}</p>
                <p><strong>Email:</strong> ${currentStudent.email}</p>
                <p><strong>Age:</strong> ${currentStudent.age}</p>
                <p><strong>Date of Birth:</strong> ${currentStudent.dob}</p>
                <p><strong>Department:</strong> ${currentStudent.department}</p>
                <p><strong>Year:</strong> ${currentStudent.year}</p>
                <p><strong>Semester:</strong> ${currentStudent.semester}</p>
            </div>
        `;
    }

    async function renderCourseRegistration() {
        const coursesRes = await getCourses();
        const regRes = await getRegisteredCourses();
        const registeredIds = regRes.success ? regRes.data.map(c => c.id) : [];

        if (!coursesRes.success || coursesRes.data.length === 0) {
            app.innerHTML = '<p>No courses available at this time.</p>';
            return;
        }

        const html = coursesRes.data.map(course => `
            <div class="course-item">
                <strong>${course.code}</strong> - ${course.title}
                <button class="register-btn" data-id="${course.id}" ${registeredIds.includes(course.id) ? 'disabled' : ''}>
                    ${registeredIds.includes(course.id) ? 'Registered' : 'Register'}
                </button>
            </div>
        `).join('');

        app.innerHTML = `<div class="card"><h2>Available Courses</h2>${html}</div>`;

        document.querySelectorAll('.register-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const res = await registerCourse(btn.dataset.id);
                alert(res.message);
                renderCourseRegistration();
            });
        });
    }

    async function renderRegisteredCourses() {
        const regRes = await getRegisteredCourses();
        let html = '';
        if (regRes.success && regRes.data.length > 0) {
            html = regRes.data.map(c => `<p>${c.code} - ${c.title}</p>`).join('');
        } else {
            html = '<p>No courses registered yet.</p>';
        }
        app.innerHTML = `<div class="card"><h2>Registered Courses</h2>${html}</div>`;
    }

    async function renderFinancial() {
        const finRes = await getFinancial();
        let html = '';
        if (finRes.success && finRes.data.length > 0) {
            html = finRes.data.map(f => `<p><strong>${f.description}</strong> - ${f.amount} ETB - ${f.status}</p>`).join('');
        } else {
            html = '<p>No financial records yet.</p>';
        }
        app.innerHTML = `<div class="card"><h2>Financial Info</h2>${html}</div>`;
    }

    // ----------------- Sidebar Handling -----------------
    function activateSidebar(item) {
        sidebarItems.forEach(i => i.classList.remove('active'));
        item.classList.add('active');
    }

    sidebarItems.forEach(item => {
        item.addEventListener('click', () => {
            activateSidebar(item);
            const page = item.dataset.page;
            switch (page) {
                case 'dashboard': renderDashboard(); break;
                case 'profile': renderProfile(); break;
                case 'courses': renderCourseRegistration(); break;
                case 'registered': renderRegisteredCourses(); break;
                case 'financial': renderFinancial(); break;
            }
        });
    });

    // ----------------- Logout -----------------
    logoutLink.addEventListener('click', async e => {
        e.preventDefault();
        await fetch('api/logout.php', { credentials: 'include' });
        window.location.href = 'index.php';
    });

    // ----------------- Initialize -----------------
    getStudent().then(() => renderDashboard());
});
