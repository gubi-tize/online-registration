document.addEventListener('DOMContentLoaded', () => {

    const authArea = document.getElementById('auth-area');
    const goLogin = document.getElementById('go-login');
    const goRegister = document.getElementById('go-register');

    goLogin.onclick = renderLogin;
    goRegister.onclick = renderRegister;

    /* ================= LOGIN ================= */
    function renderLogin() {
        authArea.classList.remove('hidden');
        authArea.innerHTML = `
        <div class="card auth-container">
            <h2>🎓 Student Login</h2>

            <form id="loginForm">
                <div class="form-group">
                    <label>Username</label>
                    <input name="username" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>

                <div class="form-actions">
                    <button class="btn">Login</button>
                    <button type="button" class="btn-outline" id="toRegister">
                        New Student? Register
                    </button>
                </div>
            </form>
        </div>`;

        document.getElementById('toRegister').onclick = renderRegister;

        document.getElementById('loginForm').onsubmit = e => {
            e.preventDefault();

            fetch('api/login.php', {
                method: 'POST',
                body: new FormData(e.target)
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    window.location.href = 'portal.php';
                } else {
                    alert(d.message || "Invalid login");
                }
            })
            .catch(() => alert("❌ Server error during login"));
        };
    }

    /* ================= REGISTER ================= */
    function renderRegister() {
        authArea.classList.remove('hidden');
        authArea.innerHTML = `
        <div class="card auth-container">
            <h2>📝 Student Registration</h2>

            <form id="regForm">

                <h3>👤 Personal Information</h3>
                <input name="fullName" placeholder="Full Name" required>
                <input type="number" name="age" placeholder="Age" required>
                <input type="date" name="dob" required>

                <select name="gender" required>
                    <option value="">Gender</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>

                <input name="nationality" placeholder="Nationality" required>

                <h3>📞 Contact</h3>
                <input type="email" name="email" placeholder="Email" required>
                <input name="phone" placeholder="Phone" required>

                <h3>👪 Family</h3>
                <input name="fatherName" placeholder="Father Name" required>
                <input name="motherName" placeholder="Mother Name" required>

                <h3>🎓 Academic</h3>
                <select name="department" required>
                    <option value="">Department</option>
                    <option value="IT">IT</option>
                    <option value="CS">Computer Science</option>
                    <option value="SE">Software Engineering</option>
                </select>

                <select name="year" required>
                    <option value="">Year</option>
                    <option value="1">1st</option>
                    <option value="2">2nd</option>
                    <option value="3">3rd</option>
                    <option value="4">4th</option>
                </select>

                <select name="semester" required>
                    <option value="">Semester</option>
                    <option value="1">I</option>
                    <option value="2">II</option>
                </select>

                <h3>🔐 Account</h3>
                <input name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="password" name="confirmPassword" placeholder="Confirm Password" required>

                <div class="form-actions">
                    <button class="btn">Register</button>
                    <button type="button" class="btn-outline" id="cancel">Cancel</button>
                </div>
            </form>
        </div>`;

        document.getElementById('cancel').onclick = renderLogin;

        document.getElementById('regForm').onsubmit = e => {
            e.preventDefault();

            const fd = new FormData(e.target);

            if (fd.get('password') !== fd.get('confirmPassword')) {
                alert("Passwords do not match");
                return;
            }

            fd.delete('confirmPassword');

            fetch('api/register.php', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    alert("✅ Registration successful. Please login.");
                    renderLogin();
                } else {
                    alert(d.message || "Registration failed");
                }
            })
            .catch(() => alert("❌ Server error during registration"));
        };
    }

    // Default view
    renderLogin();
});
