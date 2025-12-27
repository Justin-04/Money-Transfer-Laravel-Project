<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activate Account - MoneyMe</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: #f5f7fa; color: #2d3748; }
        .navbar { background: white; box-shadow: 0 1px 3px rgba(0,0,0,0.05); padding: 1rem 0; margin-bottom: 2rem; }
        .navbar-content { max-width: 800px; margin: 0 auto; padding: 0 1.5rem; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-weight: 700; color: #3b82f6; font-size: 1.3rem; }
        .container-main { max-width: 800px; margin: 0 auto; padding: 0 1.5rem 2rem; }
        .page-title { font-size: 1.8rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
        .page-subtitle { color: #64748b; margin-bottom: 2rem; }
        .card { background: white; border-radius: 12px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
        .card-title { font-size: 1.1rem; font-weight: 600; color: #1e293b; margin-bottom: 1rem; }
        .upload-section { border: 2px dashed #cbd5e1; border-radius: 12px; padding: 2rem; text-align: center; background: #f8fafc; transition: all 0.3s; cursor: pointer; }
        .upload-section:hover { border-color: #3b82f6; background: #eff6ff; }
        .upload-section.has-image { border-color: #10b981; background: #d1fae5; }
        .upload-icon { font-size: 3rem; margin-bottom: 0.5rem; }
        .upload-label { font-weight: 500; color: #475569; margin-bottom: 1rem; }
        input[type="file"] { display: none; }
        .preview-image { max-width: 100%; max-height: 300px; border-radius: 8px; margin-top: 1rem; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 1.25rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
        label { display: block; font-weight: 500; color: #475569; margin-bottom: 0.5rem; font-size: 0.9rem; }
        input, select { width: 100%; padding: 0.75rem 1rem; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 1rem; }
        input:focus, select:focus { outline: none; border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1); }
        .btn { padding: 0.875rem 1.5rem; border-radius: 8px; font-weight: 600; border: none; cursor: pointer; transition: all 0.2s; width: 100%; font-size: 1rem; }
        .btn-primary { background: #3b82f6; color: white; }
        .btn-primary:hover { background: #2563eb; transform: translateY(-1px); }
        .btn-primary:disabled { background: #94a3b8; cursor: not-allowed; transform: none; }
        .btn-success { background: #10b981; color: white; margin-top: 1rem; }
        .btn-success:hover { background: #059669; }
        .divider { text-align: center; margin: 2rem 0; color: #94a3b8; font-size: 0.9rem; position: relative; }
        .divider::before, .divider::after { content: ''; position: absolute; top: 50%; width: 45%; height: 1px; background: #e2e8f0; }
        .divider::before { left: 0; }
        .divider::after { right: 0; }
        .btn-back { background: #e2e8f0; color: #475569; text-decoration: none; padding: 0.6rem 1.2rem; border-radius: 8px; font-weight: 500; }
        .btn-back:hover { background: #cbd5e1; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert-error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    </style>
</head>
<body>
<nav class="navbar">
    <div class="navbar-content">
        <span class="navbar-brand">💰 MoneyMe</span>
        <a href="{{ route('user.user_dashboard') }}" class="btn-back">← Back to Dashboard</a>
    </div>
</nav>

<div class="container-main">
    <h1 class="page-title">Activate Your Account</h1>
    <p class="page-subtitle">Upload your ID card for automatic parsing or fill in the details manually</p>

    <div class="card">
        <h3 class="card-title">📤 Upload ID Card (Optional)</h3>
        <form id="uploadForm" method="POST" action="{{ route('parse-id-card') }}" enctype="multipart/form-data">
            @csrf
            <div class="upload-section" id="uploadBox">
                <label for="image" style="cursor: pointer; display: block;">
                    <div class="upload-icon">📷</div>
                    <p class="upload-label">Click to upload your ID card</p>
                    <p style="font-size: 0.85rem; color: #94a3b8;">Supports JPG, PNG - We'll auto-fill the form</p>
                </label>
                <input type="file" name="image" id="image" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary" id="uploadBtn" style="margin-top: 1rem;">Upload & Parse ID</button>
        </form>
    </div>

    <div class="divider">or fill manually</div>

    <div class="card">
        <h3 class="card-title">📝 Personal Information</h3>
        <form id="manualForm" method="POST" action="{{ route('id.activate.submit') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="id_number">ID Number *</label>
                <input id="id_number" type="text" name="id_number" placeholder="Enter your ID number" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <input id="first_name" type="text" name="first_name" placeholder="John" required>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <input id="last_name" type="text" name="last_name" placeholder="Doe" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="date_of_birth">Date of Birth</label>
                    <input id="date_of_birth" type="date" name="date_of_birth">
                </div>
                <div class="form-group">
                    <label for="expiry_date">ID Expiry Date</label>
                    <input id="expiry_date" type="date" name="expiry_date">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="">Select gender</option>
                        <option value="M">Male</option>
                        <option value="F">Female</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <input id="address" type="text" name="address" placeholder="Your address">
                </div>
            </div>

            <input type="hidden" id="ocrImage" name="ocr_image">
            <button type="submit" class="btn btn-success">Submit for Activation</button>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const uploadForm = document.getElementById('uploadForm');
        const imageInput = document.getElementById('image');
        const manualForm = document.getElementById('manualForm');
        const uploadBox = document.getElementById('uploadBox');
        const uploadBtn = document.getElementById('uploadBtn');
        let uploadedFile = null;

        imageInput.addEventListener('change', (event) => {
            const file = event.target.files[0];
            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Please upload a valid image file.');
                imageInput.value = '';
                return;
            }

            uploadedFile = file;
            uploadBox.classList.add('has-image');

            const reader = new FileReader();
            reader.onload = (e) => {
                const existingPreview = uploadBox.querySelector('img.preview-image');
                if (existingPreview) existingPreview.remove();

                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = "ID Preview";
                img.classList.add('preview-image');
                uploadBox.appendChild(img);
            };
            reader.readAsDataURL(file);
        });

        uploadForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(uploadForm);
            uploadBtn.disabled = true;
            uploadBtn.textContent = "Parsing ID...";

            try {
                const response = await fetch(uploadForm.action, {
                    method: "POST",
                    headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}" },
                    body: formData
                });

                if (!response.ok) throw new Error("Failed to parse ID");

                const data = await response.json();

                document.getElementById('id_number').value = data["data"]["id_number"] ?? '';
                document.getElementById('first_name').value = data["data"]["first_name"] ?? '';
                document.getElementById('last_name').value = data["data"]["last_name"] ?? '';
                document.getElementById('date_of_birth').value = data["data"]["date_of_birth"] ?? '';
                document.getElementById('expiry_date').value = data["data"]["expiry_date"] ?? '';
                document.getElementById('address').value = data["data"]["address"] ?? '';

                if (data.gender && ['M', 'F'].includes(data.gender.toUpperCase())) {
                    document.getElementById('gender').value = data.gender.toUpperCase();
                }

                alert("✅ ID parsed successfully! Form has been auto-filled. Please review and submit.");
                manualForm.scrollIntoView({ behavior: 'smooth' });

            } catch (error) {
                console.error(error);
                alert("❌ Failed to parse ID. Please fill the form manually.");
            } finally {
                uploadBtn.disabled = false;
                uploadBtn.textContent = "Upload & Parse ID";
            }
        });

        manualForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(manualForm);

            if (uploadedFile) {
                formData.append('ocr_image', uploadedFile);
            }

            try {
                const response = await fetch(manualForm.action, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': "{{ csrf_token() }}" },
                    body: formData
                });

                if (response.ok && response.redirected) {
                    alert("✅ Activation request submitted successfully!");
                    window.location.href = response.url;
                    return;
                } else {
                    alert("❌ Submission failed. Please try again.");
                }
            } catch (err) {
                console.error(err);
                alert("❌ Request failed. Please try again.");
            }
        });
    });
</script>
</body>
</html>
