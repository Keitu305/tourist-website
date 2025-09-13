<?php
// session_start(); 
include '../include/database.php';
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT *
        FROM trips 
        ORDER BY created_at DESC";

$result = $conn->query($sql);

$trips = [];
if ($result && $result->num_rows > 0) {
    $trips = $result->fetch_all(MYSQLI_ASSOC);
}

$conn->close();

$loggedInUserName = $_SESSION['username'] ?? 'User';
$loggedInUserEmail = $_SESSION['user_email'] ?? '';
$loggedInUserPic = $_SESSION['user_profile_pic'] ?? '';
$userInitials = strtoupper(substr($loggedInUserName, 0, 1));
?>

<style>
.profile-page {
    background: #f8fafc;
    min-height: 100vh;
    padding: 2rem 0;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 1rem;
}

/* Refined Header */
.profile-header {
    text-align: center;
    margin-bottom: 2.5rem;
    background: white;
    padding: 2rem;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.profile-header h1 {
    font-size: 1.8rem;
    font-weight: 600;
    color: #2d3748;
    margin: 0 0 0.5rem 0;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
}

.profile-header p {
    color: #718096;
    font-size: 1rem;
    margin: 0;
}

/* Features Grid */
.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.feature-card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.feature-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.12);
}

.feature-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #e2e8f0;
}

.feature-icon {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.1rem;
}

.feature-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
}

.feature-content p {
    color: #4a5568;
    margin-bottom: 1rem;
    font-size: 0.95rem;
}

/* Profile Section */
.profile-picture-container {
    position: relative;
    display: inline-block;
    margin-bottom: 1rem;
}

.edit-icon {
    position: absolute;
    bottom: 0;
    right: 0;
    background: #667eea;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    color: white;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    transition: background 0.2s ease;
}

.edit-icon:hover {
    background: #5a67d8;
}

.profile-pic-upload {
    display: none;
}

.name-container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    margin-bottom: 0.5rem;
}

.name-container h3 {
    margin: 0;
    color: #2d3748;
    font-size: 1.1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.edit-form {
    display: none;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.edit-input {
    padding: 0.5rem;
    border: 1px solid #cbd5e0;
    border-radius: 6px;
    font-size: 0.9rem;
    width: 180px;
}

.btn-save, .btn-cancel {
    padding: 0.4rem 0.8rem;
    border: none;
    border-radius: 6px;
    font-size: 0.8rem;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-save {
    background: #48bb78;
    color: white;
}

.btn-save:hover {
    background: #38a169;
}

.btn-cancel {
    background: #cbd5e0;
    color: #4a5568;
}

.btn-cancel:hover {
    background: #a0aec0;
}

/* Stats */
.stats-grid {
    display: flex;
    gap: 1rem;
    justify-content: center;
    margin-top: 1rem;
}

.stat-item {
    text-align: center;
    padding: 0.75rem;
    background: #f7fafc;
    border-radius: 8px;
    flex: 1;
    max-width: 120px;
}

.stat-number {
    font-size: 1rem;
    font-weight: 600;
    color: #2d3748;
    margin-bottom: 0.25rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.4rem;
}

.stat-label {
    font-size: 0.8rem;
    color: #718096;
}

/* Photo Upload */
.photo-upload {
    border: 2px dashed #cbd5e0;
    border-radius: 8px;
    padding: 2rem;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.2s ease;
    margin-bottom: 1rem;
}

.photo-upload:hover {
    border-color: #667eea;
}

.photo-upload input {
    display: none;
}

.photo-upload div {
    color: #4a5568;
    font-size: 1rem;
    margin-bottom: 0.5rem;
}

.photo-upload small {
    color: #718096;
    font-size: 0.8rem;
}

.photo-preview {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
    gap: 0.75rem;
}

.photo-item {
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    transition: transform 0.2s ease;
}

.photo-item:hover {
    transform: scale(1.05);
}

.photo-item img {
    width: 100%;
    height: 100px;
    object-fit: cover;
}

/* Trips Section */
.trips-section {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.trips-header {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #e2e8f0;
}

.trips-header .feature-icon {
    width: 40px;
    height: 40px;
}

.trips-header h2 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: #2d3748;
}

.trip-list {
    list-style: none;
    margin: 0;
    padding: 0;
}

.trip-item {
    margin-bottom: 1.2rem;
    padding: 1rem;
    background: #f7fafc;
    border-radius: 8px;
    border-left: 4px solid #667eea;
}

.trip-item:last-child {
    margin-bottom: 0;
}

.trip-item h5 {
    margin: 0 0 0.5rem 0;
    color: #2d3748;
    font-weight: 600;
    font-size: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.trip-item p {
    margin: 0 0 0.5rem 0;
    color: #4a5568;
    font-size: 0.9rem;
    line-height: 1.4;
}

.trip-item small {
    color: #718096;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 0.4rem;
}

.no-trips {
    text-align: center;
    color: #718096;
    font-style: italic;
    padding: 2rem;
}

/* Modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
}

.modal-content {
    margin: auto;
    display: block;
    width: 80%;
    max-width: 700px;
    max-height: 80%;
    object-fit: contain;
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}

.modal-close {
    position: absolute;
    top: 20px;
    right: 35px;
    color: #f1f1f1;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
}

.delete-btn {
    position: absolute;
    top: 20px;
    left: 35px;
    background: #e53e3e;
    color: white;
    border: none;
    padding: 0.5rem 1rem;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.9rem;
}

.delete-btn:hover {
    background: #c53030;
}

.loading {
    opacity: 0.7;
    pointer-events: none;
}

/* Responsive */
@media (max-width: 768px) {
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .stats-grid {
        flex-direction: column;
    }
    
    .stat-item {
        max-width: none;
    }
}
</style>

<div class="profile-page">
    <div class="container">
        <!-- Refined Header -->
        <header class="profile-header">
            <h1><i class="fas fa-user-circle"></i> Profile Dashboard</h1>
            <p>Manage your travel profile and explore your journey</p>
        </header>

        <!-- Features Grid -->
        <div class="features-grid">
            <!-- User Profile Card -->
            <div class="feature-card">
                <div class="feature-header">
                    <div class="feature-icon"><i class="fas fa-user"></i></div>
                    <div class="feature-title">My Profile</div>
                </div>
                <div class="feature-content">
                    <p>Manage your personal information and travel statistics.</p>
                    
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <!-- Profile Picture -->
                        <div class="profile-picture-container">
                            <?php if (!empty($loggedInUserPic)) : ?>
                                <img id="profile-image" src="<?php echo htmlspecialchars($loggedInUserPic); ?>" alt="Avatar" style="width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display:block; margin:0 auto 10px; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                            <?php else: ?>
                                <div id="profile-avatar" style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; margin: 0 auto 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 2em; font-weight:700;">
                                    <?php echo htmlspecialchars($userInitials); ?>
                                </div>
                            <?php endif; ?>
                            <button class="edit-icon" onclick="editProfilePicture()" title="Edit Profile Picture">
                                <i class="fas fa-edit"></i>
                            </button>
                            <input type="file" id="profile-pic-input" class="profile-pic-upload" accept="image/*" onchange="handleProfilePictureUpload(event)">
                        </div>

                        <!-- Name -->
                        <div class="name-container">
                            <h3 id="user-name-display"><i class="fas fa-user"></i> <?php echo htmlspecialchars($loggedInUserName); ?></h3>
                            <button class="edit-icon" onclick="editUserName()" title="Edit Name">
                                <i class="fas fa-edit"></i>
                            </button>
                        </div>

                        <!-- Name Edit Form -->
                        <div id="name-edit-form" class="edit-form">
                            <input type="text" id="name-input" class="edit-input" value="<?php echo htmlspecialchars($loggedInUserName); ?>">
                            <button class="btn-save" onclick="saveUserName()">Save</button>
                            <button class="btn-cancel" onclick="cancelNameEdit()">Cancel</button>
                        </div>

                        <?php if (!empty($loggedInUserEmail)) : ?>
                            <p style="color:#718096; margin: 0.5rem 0 0; font-size: 0.9rem;"><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($loggedInUserEmail); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="stats-grid">
                        <div class="stat-item">
                            <div class="stat-number" id="photos-count"><i class="fas fa-camera"></i> 0</div>
                            <div class="stat-label">Photos</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number" id="trips-count"><i class="fas fa-map-marked-alt"></i> <?php echo count($trips); ?></div>
                            <div class="stat-label">Trips</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Photo Gallery Card -->
            <div class="feature-card">
                <div class="feature-header">
                    <div class="feature-icon"><i class="fas fa-images"></i></div>
                    <div class="feature-title">Photo Gallery</div>
                </div>
                <div class="feature-content">
                    <p>Share your travel memories with beautiful photos.</p>
                    
                    <div class="photo-upload" onclick="document.getElementById('photo-input').click()">
                        <input type="file" id="photo-input" accept="image/*" multiple onchange="handlePhotoUpload(event)">
                        <div><i class="fas fa-cloud-upload-alt"></i> Upload Photos</div>
                        <small><i class="fas fa-info-circle"></i> Select multiple images</small>
                    </div>
                    <div class="photo-preview" id="photo-preview"></div>
                </div>
            </div>
        </div>

        <!-- Trips Section -->
        <div class="trips-section">
            <div class="trips-header">
                <div class="feature-icon"><i class="fas fa-route"></i></div>
                <h2>My Trip Plans</h2>
            </div>
            
            <?php if (empty($trips)): ?>
                <div class="no-trips">
                    <i class="fas fa-map-marked-alt" style="font-size: 2rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                    <p>No trips planned yet. Start planning your next adventure!</p>
                </div>
            <?php else: ?>
                <ul class="trip-list">
                    <?php foreach ($trips as $trip): ?>
                        <li class="trip-item">
                            <h5><i class="fas fa-map-pin"></i> <?= htmlspecialchars($trip['name']) ?></h5>
                            <p><?= htmlspecialchars($trip['description']) ?></p>
                            <small><i class="fas fa-calendar-alt"></i> <?= htmlspecialchars(date('F j, Y', strtotime($trip['created_at']))) ?></small>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal for photo viewing -->
<div id="photo-modal" class="modal">
    <span class="modal-close" onclick="closeModal()"><i class="fas fa-times"></i></span>
    <button class="delete-btn" onclick="deletePhoto()"><i class="fas fa-trash-alt"></i> Delete</button>
    <img class="modal-content" id="modal-image">
</div>

<script>
    let currentPhotoUrl = '';

    // Profile Picture Functions
    function editProfilePicture() {
        document.getElementById('profile-pic-input').click();
    }

    async function handleProfilePictureUpload(event) {
        const file = event.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Please select a valid image file.');
            return;
        }

        const formData = new FormData();
        formData.append('action', 'profile:update_picture');
        formData.append('profile_picture', file);

        const container = document.querySelector('.profile-picture-container');
        container.classList.add('loading');

        try {
            const res = await fetch('pages/profile_api.php', { 
                method: 'POST', 
                body: formData 
            });
            const json = await res.json();

            if (json.success) {
                const newImageUrl = json.url;

                const profileImage = document.getElementById('profile-image');
                const profileAvatar = document.getElementById('profile-avatar');
                
                if (profileImage) {
                    profileImage.src = newImageUrl;
                } else {
                    const container = document.querySelector('.profile-picture-container');
                    const newImg = document.createElement('img');
                    newImg.id = 'profile-image';
                    newImg.src = newImageUrl;
                    newImg.alt = 'Avatar';
                    newImg.style = 'width: 80px; height: 80px; border-radius: 50%; object-fit: cover; display:block; margin:0 auto 10px; box-shadow:0 4px 12px rgba(0,0,0,0.15);';
                    
                    if (profileAvatar) {
                        profileAvatar.remove();
                    }
                    container.insertBefore(newImg, container.firstChild);
                }
                
                const headerAvatarImg = document.getElementById('header-avatar-img');
                const headerAvatarInitials = document.getElementById('header-avatar-initials');

                if (headerAvatarImg) {
                    headerAvatarImg.src = newImageUrl;
                } else if (headerAvatarInitials) {
                    const newHeaderImg = document.createElement('img');
                    newHeaderImg.id = 'header-avatar-img';
                    newHeaderImg.src = newImageUrl;
                    newHeaderImg.alt = 'Avatar';
                    newHeaderImg.className = 'avatar-img';
                    
                    headerAvatarInitials.parentNode.replaceChild(newHeaderImg, headerAvatarInitials);
                }
                
                alert('Profile picture updated successfully!');
            } else {
                alert('Error updating profile picture: ' + json.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while updating the profile picture.');
        } finally {
            container.classList.remove('loading');
        }
    }

    // Name Edit Functions
    function editUserName() {
        document.getElementById('user-name-display').style.display = 'none';
        document.getElementById('name-edit-form').style.display = 'flex';
        document.getElementById('name-input').focus();
    }

    function cancelNameEdit() {
        document.getElementById('user-name-display').style.display = 'block';
        document.getElementById('name-edit-form').style.display = 'none';
        document.getElementById('name-input').value = document.getElementById('user-name-display').textContent.replace('👤 ', '').trim();
    }

   async function saveUserName() {
        const newName = document.getElementById('name-input').value.trim();
        
        if (!newName) {
            alert('Name cannot be empty.');
            return;
        }

        const formData = new FormData();
        formData.append('action', 'profile:update_name');
        formData.append('name', newName);

        try {
            const res = await fetch('pages/profile_api.php', { 
                method: 'POST', 
                body: formData 
            });
            const json = await res.json();

            if (json.success) {
                document.getElementById('user-name-display').innerHTML = '<i class="fas fa-user"></i> ' + newName;
                document.getElementById('user-name-display').style.display = 'block';
                document.getElementById('name-edit-form').style.display = 'none';
                
                const profileAvatar = document.getElementById('profile-avatar');
                if (profileAvatar) {
                    profileAvatar.textContent = newName.substr(0, 2).toUpperCase();
                }

                const headerUserName = document.querySelector('.header .user-name');
                if(headerUserName) {
                    headerUserName.textContent = newName;
                }
                const headerAvatarInitials = document.getElementById('header-avatar-initials');
                if (headerAvatarInitials) {
                    headerAvatarInitials.textContent = newName.substr(0, 2).toUpperCase();
                }
                
                alert('Name updated successfully!');
            } else {
                alert('Error updating name: ' + json.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred while updating the name.');
        }
    }

    // Photo upload functions
    async function handlePhotoUpload(event) {
        const files = event.target.files;
        const preview = document.getElementById('photo-preview');
        for (let file of files) {
            if (!file.type.startsWith('image/')) continue;
            const formData = new FormData();
            formData.append('action', 'photos:upload');
            formData.append('photo', file);
            const res = await fetch('pages/profile_api.php', { method: 'POST', body: formData });
            const json = await res.json();
            if (json.success) {
                const photoItem = document.createElement('div');
                photoItem.className = 'photo-item';
                photoItem.setAttribute('data-url', json.url);
                photoItem.innerHTML = '<img src="' + json.url + '" alt="Photo">';
                photoItem.addEventListener('click', () => openModal(json.url));
                preview.prepend(photoItem);
                const count = document.getElementById('photos-count');
                const currentCount = parseInt(count.textContent.replace(/[^\d]/g, '') || '0', 10);
                count.innerHTML = '<i class="fas fa-camera"></i> ' + (currentCount + 1).toString();
            }
        }
    }

    // Modal functions
    function openModal(url) {
        const modal = document.getElementById('photo-modal');
        const modalImg = document.getElementById('modal-image');
        modal.style.display = 'block';
        modalImg.src = url;
        currentPhotoUrl = url;
    }

    function closeModal() {
        document.getElementById('photo-modal').style.display = 'none';
        currentPhotoUrl = '';
    }
    
    async function deletePhoto() {
        if (!currentPhotoUrl) return;

        const confirmDelete = confirm('Are you sure you want to delete this photo?');
        if (!confirmDelete) return;
        
        const formData = new FormData();
        formData.append('action', 'photos:delete');
        formData.append('url', currentPhotoUrl);

        try {
            const res = await fetch('pages/profile_api.php', { 
                method: 'POST', 
                body: formData 
            });
            const json = await res.json();

            if (json.success) {
                const allPhotos = document.querySelectorAll('.photo-item');
                allPhotos.forEach(item => {
                    if (item.getAttribute('data-url') === currentPhotoUrl) {
                        item.remove();
                    }
                });

                const count = document.getElementById('photos-count');
                const currentCount = parseInt(count.textContent.replace(/[^\d]/g, ''), 10);
                count.innerHTML = '<i class="fas fa-camera"></i> ' + (currentCount - 1).toString();
                
                console.log("Photo deleted successfully!");
            } else {
                alert("Error deleting photo: " + json.message);
                console.error("Delete failed:", json.message);
            }
        } catch (e) {
            alert("An error occurred during deletion.");
            console.error("Deletion error:", e);
        }
        
        closeModal();
    }

    // Load profile data
    async function loadProfileData() {
        try {
            const photosRes = await fetch('pages/profile_api.php?action=photos:list');
            const photos = await photosRes.json();

            if (photos.success) {
                const preview = document.getElementById('photo-preview');
                preview.innerHTML = '';
                photos.photos.forEach(p => {
                    const el = document.createElement('div');
                    el.className = 'photo-item';
                    el.setAttribute('data-url', p.url);
                    el.innerHTML = '<img src="' + p.url + '" alt="Photo">';
                    el.addEventListener('click', () => openModal(p.url));
                    preview.appendChild(el);
                });
                document.getElementById('photos-count').innerHTML = '<i class="fas fa-camera"></i> ' + photos.photos.length;
            }
            
        } catch (e) { 
            console.error("Failed to load profile data:", e);
        }
    }

    document.addEventListener('DOMContentLoaded', loadProfileData);
</script>