<?php
// Simple check to ensure this is the dashboard
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Construction Dept</title>
<link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --bg: #0b0c10;
  --surface: #1f2833;
  --surface-hover: #293441;
  --primary: #45a29e;
  --primary-hover: #66fcf1;
  --text: #c5c6c7;
  --text-bright: #ffffff;
  --danger: #ff5252;
  --warning: #ffb142;
  --success: #33d9b2;
  --border: rgba(102, 252, 241, 0.2);
  --shadow: 0 8px 30px rgba(0,0,0,0.5);
}

* { box-sizing: border-box; margin: 0; padding: 0; }
body {
  font-family: 'Sarabun', 'Inter', sans-serif;
  background-color: var(--bg);
  color: var(--text);
  display: flex;
  height: 100vh;
  overflow: hidden;
}

/* Sidebar */
.sidebar {
  width: 260px;
  background: rgba(31, 40, 51, 0.6);
  backdrop-filter: blur(20px);
  border-right: 1px solid var(--border);
  display: flex;
  flex-direction: column;
}
.brand {
  padding: 24px;
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--primary-hover);
  display: flex;
  align-items: center;
  gap: 12px;
  border-bottom: 1px solid var(--border);
}
.nav-menu {
  padding: 20px 0;
  flex: 1;
}
.nav-item {
  display: flex;
  align-items: center;
  padding: 12px 24px;
  color: var(--text);
  text-decoration: none;
  font-size: 1rem;
  transition: all 0.3s;
  border-left: 3px solid transparent;
}
.nav-item:hover, .nav-item.active {
  background: rgba(102, 252, 241, 0.05);
  color: var(--primary-hover);
  border-left-color: var(--primary-hover);
}

/* Main Content */
.main {
  flex: 1;
  display: flex;
  flex-direction: column;
  overflow-y: auto;
}
.header {
  padding: 24px 40px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(255,255,255,0.05);
  background: rgba(11, 12, 16, 0.8);
  backdrop-filter: blur(10px);
  position: sticky;
  top: 0;
  z-index: 10;
}
.header h1 {
  font-size: 1.5rem;
  color: var(--text-bright);
}

/* Content Area */
.content {
  padding: 40px;
}
.stats-row {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}
.stat-card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 24px;
  display: flex;
  flex-direction: column;
}
.stat-card .label { font-size: 0.9rem; color: var(--text); margin-bottom: 8px; }
.stat-card .value { font-size: 2rem; font-weight: 700; color: var(--primary-hover); }

/* Table/List */
.data-card {
  background: var(--surface);
  border-radius: 12px;
  border: 1px solid var(--border);
  overflow: hidden;
}
.data-header {
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  border-bottom: 1px solid rgba(255,255,255,0.05);
}
.table {
  width: 100%;
  border-collapse: collapse;
}
.table th, .table td {
  padding: 16px 20px;
  text-align: left;
  border-bottom: 1px solid rgba(255,255,255,0.05);
}
.table th {
  font-weight: 600;
  color: var(--text-bright);
  font-size: 0.9rem;
  background: rgba(0,0,0,0.2);
}
.table tr:hover td {
  background: rgba(255,255,255,0.02);
}
.table td { font-size: 0.95rem; }

/* Badges */
.badge {
  padding: 4px 10px;
  border-radius: 20px;
  font-size: 0.75rem;
  font-weight: 600;
  text-transform: uppercase;
}
.badge.upcoming { background: rgba(102, 252, 241, 0.1); color: var(--primary-hover); border: 1px solid var(--primary-hover); }
.badge.ongoing { background: rgba(255, 177, 66, 0.1); color: var(--warning); border: 1px solid var(--warning); }
.badge.completed { background: rgba(51, 217, 178, 0.1); color: var(--success); border: 1px solid var(--success); }
.badge.cancelled { background: rgba(255, 82, 82, 0.1); color: var(--danger); border: 1px solid var(--danger); }

/* Buttons */
.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  font-family: inherit;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.btn-primary {
  background: var(--primary);
  color: #000;
}
.btn-primary:hover {
  background: var(--primary-hover);
  box-shadow: 0 0 15px rgba(102, 252, 241, 0.4);
}
.btn-sm {
  padding: 6px 12px;
  font-size: 0.85rem;
}
.btn-outline {
  background: transparent;
  border: 1px solid var(--text);
  color: var(--text);
}
.btn-outline:hover { background: rgba(255,255,255,0.1); }
.btn-danger-outline {
  background: transparent;
  border: 1px solid var(--danger);
  color: var(--danger);
}
.btn-danger-outline:hover {
  background: rgba(255, 82, 82, 0.1);
}

/* Modal */
.modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.8);
  backdrop-filter: blur(5px);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 1000;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.3s;
}
.modal-overlay.active {
  opacity: 1;
  pointer-events: auto;
}
.modal {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: 16px;
  width: 100%;
  max-width: 500px;
  padding: 30px;
  transform: translateY(20px);
  transition: transform 0.3s;
  box-shadow: var(--shadow);
}
.modal-overlay.active .modal {
  transform: translateY(0);
}
.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 24px;
}
.modal-header h2 { font-size: 1.25rem; color: var(--text-bright); }
.close-btn { background: none; border: none; color: var(--text); font-size: 1.5rem; cursor: pointer; }
.close-btn:hover { color: var(--text-bright); }

/* Form */
.form-group { margin-bottom: 16px; }
.form-group label {
  display: block;
  font-size: 0.85rem;
  color: var(--text);
  margin-bottom: 6px;
}
.form-control {
  width: 100%;
  padding: 12px;
  background: rgba(0,0,0,0.2);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 8px;
  color: var(--text-bright);
  font-family: inherit;
  font-size: 0.95rem;
  transition: border-color 0.2s;
}
.form-control:focus {
  outline: none;
  border-color: var(--primary-hover);
}
textarea.form-control { resize: vertical; }

.modal-footer {
  display: flex;
  justify-content: flex-end;
  gap: 12px;
  margin-top: 24px;
}

/* Scrollbar */
::-webkit-scrollbar { width: 8px; height: 8px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
</style>
</head>
<body>

  <aside class="sidebar">
    <div class="brand">
      <span>🏗️</span> Admin Panel
    </div>
    <div class="nav-menu">
      <a href="#" class="nav-item active">📅 จัดการกิจกรรม (Activities)</a>
      <a href="/" class="nav-item" target="_blank">🌐 ไปยังเว็บไซต์หลัก</a>
    </div>
  </aside>

  <main class="main">
    <header class="header">
      <h1>กิจกรรมทั้งหมด</h1>
      <button class="btn btn-primary" onclick="openModal()">➕ เพิ่มกิจกรรมใหม่</button>
    </header>

    <div class="content">
      <div class="stats-row">
        <div class="stat-card">
          <div class="label">กิจกรรมทั้งหมด</div>
          <div class="value" id="statTotal">0</div>
        </div>
        <div class="stat-card">
          <div class="label">กำลังจะมา (Upcoming)</div>
          <div class="value" id="statUpcoming" style="color: var(--primary-hover);">0</div>
        </div>
        <div class="stat-card">
          <div class="label">เสร็จสิ้นแล้ว (Completed)</div>
          <div class="value" id="statCompleted" style="color: var(--success);">0</div>
        </div>
      </div>

      <div class="data-card">
        <div class="data-header">
          <h3 style="color: var(--text-bright);">รายการกิจกรรม</h3>
        </div>
        <div style="overflow-x: auto;">
          <table class="table" id="activitiesTable">
            <thead>
              <tr>
                <th>วันที่</th>
                <th>ชื่อกิจกรรม</th>
                <th>สถานที่</th>
                <th>สถานะ</th>
                <th style="text-align: right;">จัดการ</th>
              </tr>
            </thead>
            <tbody>
              <tr><td colspan="5" style="text-align:center;">⏳ กำลังโหลด...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <!-- Activity Modal -->
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal">
      <div class="modal-header">
        <h2 id="modalTitle">เพิ่มกิจกรรมใหม่</h2>
        <button class="close-btn" onclick="closeModal()">×</button>
      </div>
      <form id="activityForm">
        <input type="hidden" id="actId">
        <div class="form-group">
          <label>ชื่อกิจกรรม *</label>
          <input type="text" id="actTitle" class="form-control" required>
        </div>
        <div class="form-group">
          <label>รายละเอียด</label>
          <textarea id="actDesc" class="form-control" rows="3"></textarea>
        </div>
        <div class="form-group">
          <label>วันที่ *</label>
          <input type="date" id="actDate" class="form-control" required>
        </div>
        <div class="form-group">
          <label>สถานที่</label>
          <input type="text" id="actLocation" class="form-control">
        </div>
        <div class="form-group">
          <label>สถานะ</label>
          <select id="actStatus" class="form-control">
            <option value="upcoming">กำลังจะมา (Upcoming)</option>
            <option value="ongoing">กำลังดำเนิน (Ongoing)</option>
            <option value="completed">เสร็จสิ้น (Completed)</option>
            <option value="cancelled">ยกเลิก (Cancelled)</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-outline" onclick="closeModal()">ยกเลิก</button>
          <button type="submit" class="btn btn-primary" id="saveBtn">บันทึกข้อมูล</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let activitiesData = [];

    // Fetch and render activities
    async function fetchActivities() {
      try {
        const res = await fetch('/activities');
        const json = await res.json();
        if (json.status === 'success') {
          activitiesData = json.data;
          renderTable();
          updateStats();
        }
      } catch (err) {
        console.error(err);
        document.querySelector('#activitiesTable tbody').innerHTML = `<tr><td colspan="5" style="text-align:center; color:var(--danger);">❌ ไม่สามารถโหลดข้อมูลได้</td></tr>`;
      }
    }

    function renderTable() {
      const tbody = document.querySelector('#activitiesTable tbody');
      if (activitiesData.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" style="text-align:center;">ไม่มีข้อมูลกิจกรรม</td></tr>`;
        return;
      }

      const statusLabels = {
        'upcoming': 'กำลังจะมา', 'ongoing': 'กำลังดำเนิน', 
        'completed': 'เสร็จสิ้น', 'cancelled': 'ยกเลิก'
      };

      tbody.innerHTML = activitiesData.map(act => {
        const date = new Date(act.date).toLocaleDateString('th-TH', { year: 'numeric', month: 'short', day: 'numeric' });
        return `
          <tr>
            <td>${date}</td>
            <td style="font-weight: 500; color: var(--text-bright);">${escapeHTML(act.title)}</td>
            <td>${escapeHTML(act.location || '-')}</td>
            <td><span class="badge ${act.status}">${statusLabels[act.status] || act.status}</span></td>
            <td style="text-align: right;">
              <button class="btn btn-sm btn-outline" onclick="editActivity(${act.id})">✏️</button>
              <button class="btn btn-sm btn-danger-outline" onclick="deleteActivity(${act.id})">🗑️</button>
            </td>
          </tr>
        `;
      }).join('');
    }

    function updateStats() {
      document.getElementById('statTotal').innerText = activitiesData.length;
      document.getElementById('statUpcoming').innerText = activitiesData.filter(a => a.status === 'upcoming').length;
      document.getElementById('statCompleted').innerText = activitiesData.filter(a => a.status === 'completed').length;
    }

    function escapeHTML(str) {
      if(!str) return '';
      return str.replace(/[&<>'"]/g, tag => ({
          '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;'
      }[tag] || tag));
    }

    // Modal Logic
    const modalOverlay = document.getElementById('modalOverlay');
    const form = document.getElementById('activityForm');

    function openModal() {
      form.reset();
      document.getElementById('actId').value = '';
      document.getElementById('modalTitle').innerText = 'เพิ่มกิจกรรมใหม่';
      modalOverlay.classList.add('active');
    }

    function closeModal() {
      modalOverlay.classList.remove('active');
    }

    function editActivity(id) {
      const act = activitiesData.find(a => a.id === id);
      if(!act) return;
      
      document.getElementById('actId').value = act.id;
      document.getElementById('actTitle').value = act.title;
      document.getElementById('actDesc').value = act.description || '';
      document.getElementById('actDate').value = act.date;
      document.getElementById('actLocation').value = act.location || '';
      document.getElementById('actStatus').value = act.status;
      
      document.getElementById('modalTitle').innerText = 'แก้ไขกิจกรรม';
      modalOverlay.classList.add('active');
    }

    // Save (Add or Update)
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const id = document.getElementById('actId').value;
      const data = {
        title: document.getElementById('actTitle').value,
        description: document.getElementById('actDesc').value,
        date: document.getElementById('actDate').value,
        location: document.getElementById('actLocation').value,
        status: document.getElementById('actStatus').value
      };

      const url = id ? `/activities/${id}` : '/activities';
      const method = id ? 'PUT' : 'POST';

      try {
        const res = await fetch(url, {
          method: method,
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data)
        });
        const result = await res.json();
        
        if (result.status === 'success') {
          closeModal();
          fetchActivities(); // Refresh table
        } else {
          alert('Error: ' + result.message);
        }
      } catch (err) {
        console.error(err);
        alert('เกิดข้อผิดพลาดในการบันทึกข้อมูล');
      }
    });

    // Delete
    async function deleteActivity(id) {
      if(!confirm('คุณแน่ใจหรือไม่ว่าต้องการลบกิจกรรมนี้?')) return;
      
      try {
        const res = await fetch(`/activities/${id}`, { method: 'DELETE' });
        const result = await res.json();
        if(result.status === 'success') {
          fetchActivities(); // Refresh
        } else {
          alert('Error: ' + result.message);
        }
      } catch (err) {
        console.error(err);
        alert('เกิดข้อผิดพลาดในการลบข้อมูล');
      }
    }

    // Initialize
    fetchActivities();
  </script>
</body>
</html>
