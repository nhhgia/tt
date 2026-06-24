
let devices = [
    {
        id: 1,
        code: "PC-001",
        name: "Dell OptiPlex 7090",
        status: "good",
        issue: null,
        lastMaintenance: "2026-05-20",
        specs: "i7-11700 | 16GB RAM | 512GB SSD | Windows 11"
    },
    {
        id: 2,
        code: "PC-002",
        name: "HP EliteDesk 800 G8",
        status: "maintenance",
        issue: "Màn hình bị sọc ngang",
        lastMaintenance: "2026-06-18",
        specs: "i5-12500 | 8GB RAM | 256GB SSD"
    }
];

let currentEditId = null;

// ==================== HÀM CHUNG ====================
function getStatusBadge(status) {
    if (status === "good") {
        return `<span class="badge bg-success">Hoạt động tốt</span>`;
    } else {
        return `<span class="badge bg-warning">Đang bảo trì</span>`;
    }
}

// ==================== TRANG CHI NHÁNH ====================
function renderBranches() {
    const html = `
       
    `;
    document.getElementById('branchesList').innerHTML = html;
}

function goToFacilities() {
    window.location.href = "facilities.html";
}

// ==================== TRANG CƠ SỞ ====================
function renderFacilities() {
    const html = `
   
    `;
    document.getElementById('facilitiesList').innerHTML = html;
}

function goToDevices() {
    window.location.href = "devices.html";
}

// ==================== TRANG THIẾT BỊ ====================
function renderDevices() {
    let html = '';
    devices.forEach(device => {
        html += `
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100" onclick="showDeviceDetail(${device.id})">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h6>${device.code}</h6>
                            ${getStatusBadge(device.status)}
                        </div>
                        <p class="card-text fw-bold">${device.name}</p>
                        <p class="text-muted small">${device.specs}</p>
                        <small class="text-muted">
                            Bảo trì: ${device.lastMaintenance}
                        </small>
                    </div>
                </div>
            </div>`;
    });
    document.getElementById('devicesList').innerHTML = html;
}

// Hiển thị chi tiết thiết bị (Popup)
function showDeviceDetail(id) {
    const device = devices.find(d => d.id === id);
    if (!device) return;

    currentEditId = id;

    let issueHTML = device.issue 
        ? `<p><strong class="text-danger">Hư hỏng:</strong> ${device.issue}</p>` 
        : `<p><strong class="text-success">Hư hỏng:</strong> Không có</p>`;

    const html = `
        <div class="row">
            <div class="col-12">
                <h5>${device.code} - ${device.name}</h5>
                <p><strong>Tình trạng:</strong> ${getStatusBadge(device.status)}</p>
                ${issueHTML}
                <p><strong>Thông số:</strong> ${device.specs}</p>
                <p><strong>Bảo trì gần nhất:</strong> ${device.lastMaintenance}</p>
            </div>
        </div>
    `;

    document.getElementById('modalBody').innerHTML = html;
    document.getElementById('modalTitle').textContent = `${device.code} - ${device.name}`;

    const modal = new bootstrap.Modal(document.getElementById('deviceModal'));
    modal.show();
}

// Mở form Thêm thiết bị
function showAddDeviceModal() {
    currentEditId = null;
    document.getElementById('addEditTitle').textContent = "Thêm thiết bị mới";
    document.getElementById('deviceForm').reset();
    document.getElementById('editId').value = "";

    const modal = new bootstrap.Modal(document.getElementById('addEditModal'));
    modal.show();
}

// Mở form Chỉnh sửa
function editCurrentDevice() {
    const device = devices.find(d => d.id === currentEditId);
    if (!device) return;

    document.getElementById('addEditTitle').textContent = "Chỉnh sửa thiết bị";
    document.getElementById('editId').value = device.id;
    document.getElementById('code').value = device.code;
    document.getElementById('name').value = device.name;
    document.getElementById('status').value = device.status;
    document.getElementById('issue').value = device.issue || "";
    document.getElementById('specs').value = device.specs;

    // Đóng modal chi tiết và mở modal chỉnh sửa
    bootstrap.Modal.getInstance(document.getElementById('deviceModal')).hide();

    const modal = new bootstrap.Modal(document.getElementById('addEditModal'));
    modal.show();
}

// Lưu thiết bị (Thêm hoặc Sửa)
function saveDevice() {
    const code = document.getElementById('code').value.trim();
    const name = document.getElementById('name').value.trim();
    const status = document.getElementById('status').value;
    const issue = document.getElementById('issue').value.trim();
    const specs = document.getElementById('specs').value.trim();

    if (!code || !name) {
        alert("Vui lòng nhập mã và tên thiết bị!");
        return;
    }

    if (currentEditId) {
        // Sửa
        const device = devices.find(d => d.id === currentEditId);
        if (device) {
            device.code = code;
            device.name = name;
            device.status = status;
            device.issue = issue || null;
            device.specs = specs;
        }
    } else {
        // Thêm mới
        const newDevice = {
            id: Date.now(),
            code: code,
            name: name,
            status: status,
            issue: issue || null,
            lastMaintenance: "2026-06-21",
            specs: specs || "Chưa cập nhật"
        };
        devices.push(newDevice);
    }

    // Cập nhật lại danh sách
    renderDevices();

    // Đóng modal
    bootstrap.Modal.getInstance(document.getElementById('addEditModal')).hide();
    alert(currentEditId ? "Cập nhật thành công!" : "Thêm thiết bị thành công!");
}

// Khởi tạo khi load trang
window.onload = function() {
    if (document.getElementById('branchesList')) renderBranches();
    if (document.getElementById('facilitiesList')) renderFacilities();
    if (document.getElementById('devicesList')) renderDevices();
};